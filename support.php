<?php
require_once __DIR__ . '/includes/auth.php';
$user = require_login();

$pageTitle = 'Help & Support';
$activeNav = 'support';
include __DIR__ . '/includes/header.php';
?>
<main class="container py-4" style="max-width:800px">
    <h1 class="h3 fw-bold mb-3">Help &amp; Counselling Support Information</h1>
    <div class="card shadow-sm mb-3"><div class="card-body">
        <h2 class="h5">About Ryzop Care</h2>
        <p class="mb-0">Ryzop Care offers private, supportive conversations about HIV-related concerns, such as testing, treatment, stigma and emotional wellbeing.</p>
    </div></div>
    <div class="card shadow-sm mb-3"><div class="card-body">
        <h2 class="h5">Need more than an online conversation?</h2>
        <p class="mb-0">Please speak to a qualified counsellor or visit your nearest health facility. In an emergency, contact local emergency services right away. A list of local services and a knowledge hub will be added later.</p>
        <P>You can also call on the UGANDA HIV helpline: 0800205555 / 0800305555</P>
    </div></div>
    <?php include __DIR__ . '/includes/privacy_notice.php'; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
