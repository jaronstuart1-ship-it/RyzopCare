<?php
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/knowledge.php';
$user=require_role(['counsellor','admin']);
$migrated = kh_has_column('is_outdated') && kh_has_column('keywords');

function valid_source_url(string $url): bool { if ($url==='') return true; $parts=parse_url($url); return filter_var($url,FILTER_VALIDATE_URL)!==false && in_array(strtolower((string)($parts['scheme']??'')),['http','https'],true); }
function valid_date_or_empty(string $d): bool { return $d==='' || (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/',$d); }
function post_str(string $k): string { return trim((string)($_POST[$k]??'')); }

if ($_SERVER['REQUEST_METHOD']==='POST' && $migrated) {
 if (!csrf_valid()) { flash('danger','Session expired. Please try again.'); redirect('knowledge-review.php'); }
 $action=(string)($_POST['action']??'');
 $fields=['title'=>post_str('title'),'category'=>post_str('category'),'summary'=>post_str('summary'),'body'=>post_str('body'),'keywords'=>post_str('keywords'),
   'source_name'=>post_str('source_name'),'source_organisation'=>post_str('source_organisation'),'source_url'=>post_str('source_url'),'source_reference'=>post_str('source_reference'),
   'publication_date'=>post_str('publication_date'),'retrieved_at'=>post_str('retrieved_at')];
 $fieldsValid = $fields['title']!=='' && $fields['category']!=='' && $fields['summary']!=='' && $fields['body']!=='' && $fields['source_name']!==''
   && valid_source_url($fields['source_url']) && valid_date_or_empty($fields['publication_date']) && valid_date_or_empty($fields['retrieved_at'])
   && mb_strlen($fields['summary'])<=255 && mb_strlen($fields['title'])<=150 && mb_strlen($fields['category'])<=50 && mb_strlen($fields['keywords'])<=500;
 $vals=fn()=>[$fields['title'],$fields['category'],$fields['summary'],$fields['body'],$fields['keywords']?:null,$fields['source_name'],$fields['source_organisation']?:null,$fields['source_url']?:null,$fields['source_reference']?:null,$fields['publication_date']?:null,$fields['retrieved_at']?:null];

 if ($action==='update_article') {
   $id=(int)($_POST['article_id']??0);
   if (!$fieldsValid) { flash('danger','Check the article fields, dates (YYYY-MM-DD), lengths and source URL.'); redirect('knowledge-review.php'); }
   // Any edit returns the article to pending: edited content must be re-approved.
   db()->prepare("UPDATE knowledge_articles SET title=?,category=?,summary=?,body=?,keywords=?,source_name=?,source_organisation=?,source_url=?,source_reference=?,publication_date=?,retrieved_at=?,approval_status='pending',is_active=0,reviewed_by=NULL,reviewed_at=NULL WHERE id=?")->execute([...$vals(),$id]);
   flash('success','Article updated and returned to pending review.');redirect('knowledge-review.php');
 }
 if ($action==='submit_article') {
   $slug=strtolower(post_str('slug'));
   if (!preg_match('/^[a-z0-9-]{3,80}$/',$slug)||!$fieldsValid) { flash('danger','Complete all required fields, use a valid lowercase slug, valid dates and a valid source URL.'); redirect('knowledge-review.php'); }
   try { db()->prepare("INSERT INTO knowledge_articles(slug,title,category,summary,body,keywords,source_name,source_organisation,source_url,source_reference,publication_date,retrieved_at,approval_status,is_active,submitted_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,'pending',0,?)")->execute([$slug,...$vals(),$user['id']]); flash('success','Article submitted as pending. It is not available to users or AI until approved.'); }
   catch(Throwable $e) { flash('danger','The article could not be saved. Check that its slug is unique.'); }
   redirect('knowledge-review.php');
 }
 $id=(int)($_POST['article_id']??0);$notes=post_str('review_notes');$due=post_str('review_due_at');
 if (!in_array($action,['approve','reject','pending','flag_outdated','clear_outdated'],true)) { flash('danger','Invalid review action.');redirect('knowledge-review.php'); }
 if (!valid_date_or_empty($due)) { flash('danger','Review due date must be YYYY-MM-DD.'); redirect('knowledge-review.php'); }
 $check=db()->prepare('SELECT submitted_by,source_url,source_reference FROM knowledge_articles WHERE id=?');$check->execute([$id]);$articleCheck=$check->fetch();
 if (!$articleCheck) { flash('danger','Article not found.'); redirect('knowledge-review.php'); }
 if ($action==='flag_outdated' || $action==='clear_outdated') {
   // Flagging outdated immediately removes the article from users and AI. Clearing does NOT re-activate it.
   $flag=$action==='flag_outdated'?1:0;
   db()->prepare('UPDATE knowledge_articles SET is_outdated=?, is_active=CASE WHEN ?=1 THEN 0 ELSE is_active END, approval_status=CASE WHEN ?=1 AND approval_status=\'approved\' THEN \'pending\' ELSE approval_status END, review_notes=CONCAT(COALESCE(review_notes,\'\'),?) WHERE id=?')
     ->execute([$flag,$flag,$flag,"\n[".date('Y-m-d').' '.$user['username'].'] '.($flag?'Flagged as outdated':'Outdated flag cleared').($notes!==''?': '.$notes:''),$id]);
   flash('success',$flag?'Article flagged as outdated and withdrawn pending review.':'Outdated flag cleared. Approve the article again to re-activate it.'); redirect('knowledge-review.php');
 }
 if ($action==='approve' && ($user['role']!=='counsellor' || (int)($articleCheck['submitted_by']??0)===(int)$user['id'])) { flash('danger','Only a separate authorised counsellor reviewer may approve an article.'); redirect('knowledge-review.php'); }
 if ($action==='approve' && empty($articleCheck['source_url']) && empty($articleCheck['source_reference'])) { flash('danger','A verifiable source is required before approval.'); redirect('knowledge-review.php'); }
 $status=$action==='approve'?'approved':($action==='reject'?'rejected':'pending');$active=$status==='approved'?1:0;
 // Approved content gets a review date (default 12 months) so it cannot silently go stale.
 $dueDate=$status==='approved'?($due!==''?$due:date('Y-m-d',strtotime('+12 months'))):($due!==''?$due:null);
 db()->prepare('UPDATE knowledge_articles SET approval_status=?,is_active=?,is_outdated=CASE WHEN ?=\'approved\' THEN 0 ELSE is_outdated END,reviewed_by=?,reviewed_at=CURRENT_TIMESTAMP,review_notes=?,review_due_at=? WHERE id=?')
   ->execute([$status,$active,$status,$user['id'],$notes,$dueDate,$id]);
 flash('success','Knowledge article review saved.');redirect('knowledge-review.php');
}

$referrals=db()->query("SELECT r.id,r.risk_level,r.reason,r.status,r.created_at,m.content,u.username FROM referrals r JOIN messages m ON m.id=r.user_message_id JOIN conversations c ON c.id=r.conversation_id JOIN users u ON u.id=c.user_id ORDER BY r.created_at DESC LIMIT 100")->fetchAll();
$rows=db()->query("SELECT k.*,u.username AS reviewer FROM knowledge_articles k LEFT JOIN users u ON u.id=k.reviewed_by ORDER BY CASE k.approval_status WHEN 'pending' THEN 1 WHEN 'approved' THEN 2 WHEN 'rejected' THEN 3 ELSE 4 END,k.updated_at DESC")->fetchAll();
$sources=[]; try { $sources=db()->query("SELECT * FROM knowledge_sources ORDER BY CASE status WHEN 'unavailable' THEN 1 WHEN 'requires_review' THEN 2 WHEN 'summarised' THEN 3 ELSE 4 END, organisation")->fetchAll(); } catch(Throwable $ignore) {}
$pageTitle='Knowledge review';$activeNav='review';include __DIR__.'/includes/header.php';

function article_form_fields(array $a = []): string {
  $v=fn($k)=>e((string)($a[$k]??''));
  return '<div class="col-md-6"><label class="form-label">Title</label><input class="form-control" name="title" maxlength="150" value="'.$v('title').'" required></div>'
   .'<div class="col-md-6"><label class="form-label">Category</label><input class="form-control" name="category" maxlength="50" value="'.$v('category').'" required></div>'
   .'<div class="col-12"><label class="form-label">Summary (max 255)</label><input class="form-control" name="summary" maxlength="255" value="'.$v('summary').'" required></div>'
   .'<div class="col-12"><label class="form-label">Article body</label><textarea class="form-control" name="body" rows="6" required>'.$v('body').'</textarea></div>'
   .'<div class="col-12"><label class="form-label">Retrieval keywords (comma separated)</label><input class="form-control" name="keywords" maxlength="500" value="'.$v('keywords').'"></div>'
   .'<div class="col-md-6"><label class="form-label">Source title</label><input class="form-control" name="source_name" value="'.$v('source_name').'" required></div>'
   .'<div class="col-md-6"><label class="form-label">Source organisation</label><input class="form-control" name="source_organisation" value="'.$v('source_organisation').'"></div>'
   .'<div class="col-md-6"><label class="form-label">Source URL</label><input class="form-control" type="url" name="source_url" value="'.$v('source_url').'"></div>'
   .'<div class="col-md-6"><label class="form-label">Source reference / sections</label><input class="form-control" name="source_reference" value="'.$v('source_reference').'"></div>'
   .'<div class="col-md-6"><label class="form-label">Publication date</label><input class="form-control" type="date" name="publication_date" value="'.$v('publication_date').'"></div>'
   .'<div class="col-md-6"><label class="form-label">Retrieved on</label><input class="form-control" type="date" name="retrieved_at" value="'.$v('retrieved_at').'"></div>';
}
?>
<main class="container py-4" style="max-width:1000px"><h1 class="h3 fw-bold">Knowledge Hub review</h1>
<p class="text-muted">Only approved, active, not-outdated articles within their review date can be retrieved by the AI. Verify the content against the original source before approving. Imported drafts were prepared with AI assistance and are <strong>not</strong> professionally validated until you approve them.</p>
<?php if (!$migrated): ?><div class="alert alert-warning">Run <code>database/migrate_2026_11_ai_knowledge.sql</code> and then <code>database/knowledge_seed_2026_11.sql</code> to enable the updated review tools.</div></main><?php include __DIR__.'/includes/footer.php'; exit; endif; ?>

<details class="card shadow-sm mb-4"><summary class="card-header fw-semibold">Submit a knowledge article for review</summary><div class="card-body"><form method="post" class="row g-3"><?=csrf_field()?><input type="hidden" name="action" value="submit_article"><div class="col-md-6"><label class="form-label">Slug</label><input class="form-control" name="slug" placeholder="hiv-support-basics" required></div><div class="col-md-6"></div><?=article_form_fields()?><div class="col-12"><button class="btn btn-rc">Submit as pending</button></div></form></div></details>

<h2 class="h5 fw-bold mt-4">Referral records</h2><p class="small text-muted">These records are visible to authorised counsellor/admin accounts. They do not mean an emergency alert has been sent.</p>
<?php if (!$referrals): ?><p class="text-muted">No referral records.</p><?php else: ?><div class="table-responsive mb-4"><table class="table table-sm align-middle"><thead><tr><th>Date</th><th>User</th><th>Risk</th><th>Reason</th><th>Concern text</th><th>Status</th></tr></thead><tbody><?php foreach($referrals as $r): ?><tr><td><?=e($r['created_at'])?></td><td><?=e($r['username'])?></td><td><?=e($r['risk_level'])?></td><td><?=e($r['reason'])?></td><td><?=e($r['content'])?></td><td><?=e($r['status'])?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>

<?php if ($sources): ?><details class="card shadow-sm mb-4"><summary class="card-header fw-semibold">Research source register (<?=count($sources)?>)</summary><div class="card-body table-responsive"><table class="table table-sm align-middle"><thead><tr><th>Status</th><th>Organisation</th><th>Title</th><th>Published</th><th>Retrieved</th><th>Notes</th></tr></thead><tbody><?php foreach($sources as $s): ?><tr><td><span class="badge text-bg-<?= $s['status']==='summarised'?'success':($s['status']==='unavailable'?'danger':'warning') ?>"><?=e($s['status'])?></span></td><td><?=e($s['organisation'])?></td><td><?php if($s['url']): ?><a href="<?=e($s['url'])?>" target="_blank" rel="noopener noreferrer"><?=e($s['title'])?></a><?php else: ?><?=e($s['title'])?><?php endif; ?></td><td><?=e($s['publication_date'])?></td><td><?=e($s['retrieved_at'])?></td><td class="small"><?=e($s['notes'])?></td></tr><?php endforeach; ?></tbody></table></div></details><?php endif; ?>

<h2 class="h5 fw-bold mt-4">Articles</h2>
<?php foreach($rows as $a):
  $pubOld = !empty($a['publication_date']) && strtotime($a['publication_date']) < strtotime('-3 years');
  $dueSoon = !empty($a['review_due_at']) && strtotime($a['review_due_at']) < time();
?><section class="card shadow-sm mb-3"><div class="card-body"><div class="d-flex justify-content-between gap-2"><h3 class="h5 fw-bold"><?=e($a['title'])?></h3><div><span class="badge text-bg-<?= $a['approval_status']==='approved'?'success':($a['approval_status']==='rejected'?'danger':'warning') ?>"><?=e($a['approval_status'])?></span><?php if((int)$a['is_outdated']===1): ?> <span class="badge text-bg-dark">outdated</span><?php endif; ?></div></div>
<p class="small text-muted mb-2"><?=e($a['category'])?> · <?=e(trim(($a['source_organisation']??'').' - '.$a['source_name'],' -'))?><?php if($a['publication_date']): ?> · published <?=e($a['publication_date'])?><?php endif; ?><?php if($a['retrieved_at']): ?> · retrieved <?=e($a['retrieved_at'])?><?php endif; ?><?php if($a['review_due_at']): ?> · review due <?=e($a['review_due_at'])?><?php endif; ?></p>
<?php if($pubOld): ?><div class="alert alert-warning py-1 small mb-2">Source is more than 3 years old. Confirm that no newer guideline exists before approving.</div><?php endif; ?>
<?php if($dueSoon): ?><div class="alert alert-danger py-1 small mb-2">Review date has passed. This article is hidden from users and the AI until it is re-reviewed.</div><?php endif; ?>
<?php if($a['source_url']):?><p class="mb-1"><a href="<?=e($a['source_url'])?>" target="_blank" rel="noopener noreferrer">Verify source</a><?php if($a['source_reference']): ?> <span class="small text-muted">(<?=e($a['source_reference'])?>)</span><?php endif; ?></p><?php endif; ?>
<details class="mb-2"><summary class="small">Read article</summary><div class="border rounded p-2 mt-1 small" style="white-space:pre-wrap"><?=e($a['body'])?></div></details>
<details class="mb-3"><summary class="small">Edit article and source details</summary><form method="post" class="row g-2 mt-2"><?=csrf_field()?><input type="hidden" name="action" value="update_article"><input type="hidden" name="article_id" value="<?=$a['id']?>"><?=article_form_fields($a)?><div class="col-12"><button class="btn btn-outline-primary btn-sm">Save and return to pending</button></div></form></details>
<form method="post" class="border-top pt-3 row g-2"><?=csrf_field()?><input type="hidden" name="article_id" value="<?=$a['id']?>"><div class="col-md-8"><label class="form-label">Review notes</label><textarea class="form-control" name="review_notes" rows="3"><?=e($a['review_notes']??'')?></textarea></div><div class="col-md-4"><label class="form-label">Next review date</label><input class="form-control" type="date" name="review_due_at" value="<?=e($a['review_due_at']??'')?>"><div class="form-text">Defaults to 12 months after approval.</div></div>
<div class="col-12"><button class="btn btn-success btn-sm" name="action" value="approve">Approve & activate</button> <button class="btn btn-outline-danger btn-sm" name="action" value="reject">Reject</button> <button class="btn btn-outline-secondary btn-sm" name="action" value="pending">Return to pending</button> <?php if((int)$a['is_outdated']===1): ?><button class="btn btn-outline-dark btn-sm" name="action" value="clear_outdated">Clear outdated flag</button><?php else: ?><button class="btn btn-outline-dark btn-sm" name="action" value="flag_outdated">Flag as outdated</button><?php endif; ?></div></form></div></section><?php endforeach; ?>
</main><?php include __DIR__.'/includes/footer.php'; ?>
