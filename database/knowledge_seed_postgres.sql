-- Neon / PostgreSQL seed. Run after schema.postgres.sql.
-- Ryzop Care Knowledge Hub seed, prepared 2026-11-27.
-- Run after schema.postgres.sql. Articles remain pending and inactive until reviewed.
--
-- IMPORTANT
-- * Every article below is PENDING and INACTIVE. The AI and users cannot see any of it until a
--   separate authorised counsellor approves it in knowledge-review.php.
-- * The summaries were drafted with AI assistance from the source documents listed against each
--   article. They have NOT been professionally validated. Reviewers must check each article against
--   the original source before approval.
-- * ON CONFLICT on the unique slug means existing articles are never overwritten.

INSERT INTO knowledge_articles
(slug, category, title, summary, body, keywords, source_name, source_organisation, source_url, source_reference, publication_date, retrieved_at, approval_status, is_active, is_outdated, review_notes) VALUES

('living-long-healthy-life-hiv', 'Living with HIV',
 'Can a person living with HIV live a long, healthy life?',
 'With treatment, HIV is a manageable long-term condition, and people can live full and healthy lives.',
 'There is no cure for HIV yet, but it can be treated. The World Health Organization (WHO) describes HIV as a manageable chronic health condition when people have effective prevention, diagnosis, treatment and care.

Antiretroviral therapy (ART) does not cure HIV. It lowers the amount of virus in the body, which lets the immune system get stronger, stops symptoms and allows people to live full and healthy lives (WHO). The US Centers for Disease Control and Prevention (CDC) also states that people with HIV who get treatment can live long, healthy lives and protect others.

In Uganda, the Ministry of Health guidelines (2022) recommend starting ART as early as possible for everyone with confirmed HIV, whatever their clinical stage or CD4 count, because early treatment reduces illness, death and HIV transmission.

What helps most: taking treatment as prescribed, keeping clinic appointments, having viral load tests when they are due, and looking after emotional wellbeing. Questions about an individual''s own health or treatment should go to their clinic or health worker.',
 'long life, live long, life expectancy, healthy life, future, hope, treatment, art, chronic condition, living with hiv, normal life',
 'HIV and AIDS - fact sheet', 'World Health Organization', 'https://www.who.int/news-room/fact-sheets/detail/hiv-aids',
 'Also: CDC "Living with HIV" (updated 28 Oct 2024), https://www.cdc.gov/hiv/living-with/index.html; Uganda MoH Consolidated HIV Guidelines Nov 2022, section 6.3 (When to start ART).',
 '2026-07-27', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27) from the WHO fact sheet, CDC Living with HIV page and Uganda 2022 guidelines s6.3. Verify wording against the sources before approval.'),

('understanding-hiv-and-aids', 'Understanding HIV',
 'Understanding HIV and AIDS',
 'What HIV does in the body, how it differs from AIDS, and why treatment matters.',
 'HIV (human immunodeficiency virus) is a virus that attacks the body''s immune system. It targets white blood cells and weakens the body''s defences, which makes illnesses such as tuberculosis (TB), other infections and some cancers more likely (WHO).

AIDS is the most advanced stage of HIV infection. Without treatment, HIV can progress to AIDS, often after many years. WHO defines advanced HIV disease in adults and adolescents as a CD4 count below 200 cells/mm3 or a WHO stage 3 or 4 illness. All children under 5 years living with HIV are considered to have advanced disease.

Some people have no symptoms early on, or a flu-like illness with fever, headache, rash or sore throat. Later signs can include swollen lymph nodes, weight loss, fever, diarrhoea and cough.

There is no cure, but antiretroviral therapy (ART) keeps the virus under control and lets the immune system get stronger. Only a health worker can diagnose HIV or explain what an individual''s results mean.',
 'what is hiv, aids, immune system, virus, cd4, advanced hiv disease, symptoms, difference between hiv and aids',
 'HIV and AIDS - fact sheet', 'World Health Organization', 'https://www.who.int/news-room/fact-sheets/detail/hiv-aids',
 'WHO fact sheet sections: overview, signs and symptoms, advanced HIV disease.',
 '2026-07-27', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). Clinical definitions included for education only; confirm against the WHO fact sheet.'),

('how-hiv-is-and-is-not-passed-on', 'Understanding HIV',
 'How HIV is passed on, and how it is not',
 'HIV passes through certain body fluids. It is not passed on through everyday contact such as hugging or sharing food.',
 'HIV is passed on through certain body fluids: blood, breast milk, semen and vaginal fluids. It can also pass from a mother to her baby during pregnancy and delivery (WHO).

HIV is NOT passed on through ordinary day-to-day contact such as kissing, hugging, shaking hands, or sharing personal objects, food or water (WHO).

Things that increase the risk of HIV include sex without a condom, having another sexually transmitted infection, harmful alcohol or drug use in sexual situations, sharing injecting equipment, unsafe injections, blood transfusions or tissue transplants, unsterile cutting or piercing, and needle-stick injuries (WHO).

Why this matters for wellbeing: fear about everyday contact is a common cause of stigma. The Uganda AIDS Commission lists misconceptions about how HIV is transmitted among the causes of HIV stigma. Accurate information can help families and communities feel safer and treat people living with HIV with respect.',
 'transmission, how is hiv spread, passed on, hugging, sharing food, kissing, everyday contact, catch hiv, infect family, myths',
 'HIV and AIDS - fact sheet', 'World Health Organization', 'https://www.who.int/news-room/fact-sheets/detail/hiv-aids',
 'Also: Uganda AIDS Commission, National Policy Guidelines on Ending HIV Stigma and Discrimination, s1.3.2 (causes of stigma).',
 '2026-07-27', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). Verify the transmission and risk-factor lists against the WHO fact sheet.'),

('undetectable-viral-load-and-transmission', 'Treatment adherence support',
 'Viral load, being undetectable and protecting partners',
 'Keeping an undetectable viral load on treatment keeps people healthy and prevents sexual transmission of HIV.',
 'Viral load is the amount of HIV in the blood. Antiretroviral therapy (ART) aims to bring it down to undetectable levels (Uganda MoH 2022 guidelines, s6.1).

WHO states that people living with HIV who are on ART and have an undetectable viral load will not transmit HIV to their sexual partners. The CDC says that getting and keeping an undetectable viral load is the best thing people with HIV can do to stay healthy, and that it prevents HIV transmission during sex.

The CDC also notes that a small number of people cannot reach an undetectable viral load even when they take their medicine as prescribed. It advises extra protection, such as condoms or PrEP for a partner, if someone is unsure of their viral load, has a viral load of 200 copies/mL or more, has trouble taking medicine regularly, has missed doses since their last test, or has stopped or may stop treatment.

In Uganda, the guidelines recommend a viral load test 6 months after starting ART and every year after that. When viral load is not suppressed, intensive adherence counselling is offered before a repeat test. Only a health worker can explain what an individual''s viral load result means.',
 'undetectable, viral load, u=u, suppressed, transmit, partner, protect partner, sexual transmission, viral load test',
 'HIV and AIDS - fact sheet', 'World Health Organization', 'https://www.who.int/news-room/fact-sheets/detail/hiv-aids',
 'Also: CDC "Living with HIV" (updated 28 Oct 2024); Uganda MoH Consolidated HIV Guidelines Nov 2022, s5.9.4 (viral load monitoring), s5.9.6 (IAC), s6.1.',
 '2026-07-27', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). Clinician review recommended for the viral load thresholds and monitoring schedule.'),

('coping-with-a-new-diagnosis', 'Coping with diagnosis',
 'Coping with an HIV diagnosis',
 'Strong emotions after a diagnosis are common. Psychosocial support is a core part of HIV care.',
 'Uganda''s Ministry of Health guidelines recognise that people diagnosed with HIV often have to deal with anger, fear and self-stigma, because HIV is a highly stigmatised, lifelong condition. Partners, children and family members may also feel grief, confusion and high levels of stress. Everyone''s needs are different (s5.9).

For this reason the guidelines treat psychosocial care and support as an essential part of HIV care. It is offered both at health facilities and in the community. The guidelines also say health workers should screen for depression and anxiety at key moments, including when someone is newly diagnosed and when they disclose their status to family and friends (s5.4.7.3).

Things that can help in the early days:
- Take one step at a time. You do not have to work everything out at once.
- Ask your health facility about counselling and peer support groups.
- Talk with someone you trust, when and if you feel ready.
- Remember that with treatment, people living with HIV can live full and healthy lives (WHO).

If feelings become overwhelming, or you have thoughts of harming yourself, seek help immediately from a health worker, emergency services or someone you trust.',
 'new diagnosis, just diagnosed, tested positive, found out, shock, coping, fear, anger, self-stigma, positive result, newly diagnosed',
 'Consolidated Guidelines for the Prevention and Treatment of HIV and AIDS in Uganda', 'Ministry of Health, Uganda', 'https://files-hivpreventioncoalition.unaids.org/gpc/attachments/consolidated-guidelines-for-the-prevention-and-treatment-of-hiv-and-aids-in-uganda-2022.pdf',
 'November 2022 edition; sections 5.9 (Psychosocial care and adherence support) and 5.4.7.3 (Common mental disorders). Also WHO HIV fact sheet.',
 '2022-11-01', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). CURRENCY CHECK: source is the November 2022 edition (day not stated; stored as 2022-11-01). Confirm no newer national edition exists before approval.'),

('emotional-wellbeing-depression-anxiety', 'Emotional wellbeing',
 'Emotional wellbeing, depression and anxiety',
 'Depression and anxiety are common among people living with HIV. They can be treated, and counselling is the first step.',
 'Uganda''s 2022 HIV guidelines state that about 10-20% of people living with HIV have major depression, and that people with a mental health condition are less likely to achieve good ART adherence. Screening for depression and anxiety should be part of routine HIV care (s5.4.7.3).

WHO''s 2025 updated guidance reports that up to a third of people living with HIV have symptoms of depression and/or anxiety. WHO strongly recommends integrating care for depression, anxiety and alcohol use disorders into HIV services.

According to the Uganda guidelines, the first-line treatment for mild to moderate depression is psychotherapy or counselling. It teaches skills to:
- recognise and cope with stressful situations
- replace unhelpful thoughts with helpful ones
- connect with other people
- practise positive self-talk, gratitude and spirituality, and do helpful acts for others
- look after nutrition and physical health
Group support psychotherapy, a culturally sensitive group approach used in Uganda, builds social support and coping skills.

The guidelines advise referral to a mental health worker (such as a psychiatric nurse, psychiatric clinical officer, psychologist or psychiatrist) for high suicide risk, suicidal thoughts that continue after counselling, hearing or seeing things others do not, acute aggressive behaviour, or alcohol withdrawal.',
 'depression, anxiety, mental health, sad, stress, worry, counselling, therapy, coping skills, emotional wellbeing, alcohol, group support psychotherapy',
 'Consolidated Guidelines for the Prevention and Treatment of HIV and AIDS in Uganda', 'Ministry of Health, Uganda', 'https://files-hivpreventioncoalition.unaids.org/gpc/attachments/consolidated-guidelines-for-the-prevention-and-treatment-of-hiv-and-aids-in-uganda-2022.pdf',
 'November 2022, s5.4.7.3. Also WHO news item "WHO released updated guideline on HIV service delivery" (12 Sep 2025), https://www.who.int/news/item/12-09-2025-who-released-updated-guideline-on-hiv-service-delivery',
 '2022-11-01', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). Medication content from the guideline was deliberately left out. CURRENCY CHECK: 2022 national edition; the WHO 2025 full guideline has not yet been reviewed.'),

('understanding-hiv-stigma', 'HIV stigma and discrimination',
 'What HIV stigma and discrimination are',
 'Stigma is an attitude; discrimination is the act it leads to. Both harm wellbeing, and neither reflects a person''s worth.',
 'The Uganda AIDS Commission explains that stigma is an attitude, while discrimination is an act or behaviour created by that attitude. Stigma leads to discrimination, discrimination leads to human rights violations, and those violations in turn reinforce stigma.

The Commission describes several kinds of stigma:
- social: isolating someone or treating them as if they have lost their place in the community
- physical: shunning or abandoning someone, or refusing to share living space or utensils
- verbal: gossip, taunting, scolding and hurtful labels
- institutional: being barred from jobs or opportunities, or denied services

Common causes include fear and misunderstanding about how HIV is passed on, moral or religious judgements, and outdated beliefs that people with HIV cannot be productive.

The CDC notes that stigma affects the emotional wellbeing and mental health of people living with HIV. When people absorb negative beliefs about themselves (internalised stigma), it can lead to shame, fear of disclosure, isolation and despair, and can keep people from testing and treatment.

There is some progress in Uganda. According to the Uganda AIDS Commission, citing the national HIV Stigma Index studies, internal stigma among people living with HIV fell from 50% in 2013 to 24% in 2019. Gossip was the most common form of stigma in 2019, at 34%.',
 'stigma, discrimination, rejection, rejected, gossip, self-stigma, internal stigma, shame, judged, isolation, types of stigma',
 'National Policy Guidelines on Ending HIV Stigma and Discrimination', 'Uganda AIDS Commission', 'https://uac.go.ug/images/2024/Policies/stigma-and-discrimnation-signed-printed-copy-2021.pdf',
 'Sections 1.1, 1.3.1-1.3.3. Also CDC "HIV Stigma - Let''s Stop HIV Together" (last reviewed 3 Nov 2022), https://www.cdc.gov/stophivtogether/hiv-stigma/index.html',
 NULL, '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). DATE CHECK: the PDF is listed as 2021 on uac.go.ug, but the web article for this policy is dated 4 March 2022; confirm the publication date. The CDC page was last reviewed in 2022.'),

('coping-with-stigma-and-hurtful-jokes', 'HIV stigma and discrimination',
 'Coping when people make hurtful jokes or comments about HIV',
 'Jokes, gossip and labels are forms of verbal stigma. Your dignity and rights are protected, and support is available.',
 'Gossip, taunting and hurtful labels are forms of verbal stigma (Uganda AIDS Commission). They often come from fear and misconceptions about HIV, not from anything about the person they target.

Uganda''s National Policy Guidelines on Ending HIV Stigma and Discrimination aim for a country where people living with or affected by HIV enjoy equal rights without stigma and discrimination. Dignity is one of their core principles: people living with or affected by HIV are to be treated humanely and with dignity. The policy also describes a grievance redress mechanism for complaints about HIV-related stigma and discrimination.

Ways people cope (drawn from counselling approaches in the Uganda 2022 HIV guidelines):
- acknowledge that the situation is stressful instead of blaming yourself
- use positive self-talk and remind yourself of your worth
- connect with supportive people, peer support groups or a counsellor
- choose whether, when and with whom to respond. Your safety and wellbeing come first

The CDC notes that talking openly about HIV can help normalise it. Some people choose to correct myths when they feel safe doing so. Others prefer to step away. Both are valid. The Uganda guidelines include legal support and the fight against discrimination in the psychosocial support package, so a counsellor can help with referral where needed.',
 'jokes, mocking, gossip, insults, teasing, hurtful comments, verbal stigma, dignity, rights, coping with stigma, complaint, discrimination',
 'National Policy Guidelines on Ending HIV Stigma and Discrimination', 'Uganda AIDS Commission', 'https://uac.go.ug/images/2024/Policies/stigma-and-discrimnation-signed-printed-copy-2021.pdf',
 'Vision, principles (Dignity), definitions (Grievance Redress Mechanism), s1.3.3. Also Uganda MoH 2022 guidelines s5.4.7.3 (Table 59 coping skills) and s5.9.2 (PSS package); CDC HIV Stigma page.',
 NULL, '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). The coping list adapts guideline counselling skills into plain language. A counsellor should confirm it is appropriate. Confirm the policy date (2021 vs 2022).'),

('deciding-whether-to-disclose', 'Disclosure and privacy',
 'Deciding whether, when and how to share your HIV status',
 'Disclosure is a personal decision. Supported disclosure with a counsellor is an option, and safety comes first.',
 'Deciding whether to share your HIV status, and with whom, is personal. The CDC notes that, apart from any legal duties regarding sexual or injecting partners, sharing your status with anyone else is your choice, and that family and friends can be a source of help.

Uganda''s 2022 HIV guidelines encourage people living with HIV to explore ways of disclosing to sexual partners, family members and significant others. For people who do not feel comfortable disclosing on their own, the guidelines say health workers should offer provider- or counsellor-mediated or supported disclosure. In other words, a counsellor can help you plan the conversation or be present for it (Table 68).

During treatment preparation, the guidelines also suggest considering disclosure to a trusted person of your choice, such as a treatment supporter or a support group. They note that disclosure and support systems can help with taking treatment well (s5.9.3).

Safety comes first. The guidelines say anyone who reports violence by an intimate partner should be offered immediate support. If you are worried that someone may react with violence, talk with a counsellor before disclosing. Disclosure is also one of the moments when health workers are advised to check on emotional wellbeing.

Questions that may help you prepare: Who do I trust most? How might they react? What support would I want from them? Where and when would I feel safe talking?',
 'disclosure, tell, telling, share status, how to tell, family finds out, secret, supported disclosure, counsellor-mediated, trusted person, ready to tell',
 'Consolidated Guidelines for the Prevention and Treatment of HIV and AIDS in Uganda', 'Ministry of Health, Uganda', 'https://files-hivpreventioncoalition.unaids.org/gpc/attachments/consolidated-guidelines-for-the-prevention-and-treatment-of-hiv-and-aids-in-uganda-2022.pdf',
 'November 2022, Table 68 (PHDP), s5.9.3 (5As adherence preparation), s2.11.6 (IPV), s5.4.7.3. Also CDC "Living with HIV" (updated 28 Oct 2024), section Telling others.',
 '2022-11-01', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). The CDC legal statement refers to US state laws. A reviewer should confirm Ugandan legal duties on partner disclosure before approval. CURRENCY CHECK: 2022 edition.'),

('telling-a-partner-about-hiv', 'Relationships and HIV',
 'Talking to a partner about HIV',
 'Options for telling a partner, including assisted partner notification, and how treatment protects partners.',
 'Telling a girlfriend, boyfriend, husband, wife or other partner can feel especially hard. Uganda''s 2022 HIV guidelines encourage people living with HIV to explore ways of disclosing to sexual partners and to support partner testing. A counsellor can mediate or support the conversation if you do not want to do it alone.

The guidelines describe assisted partner notification (APN), including:
- provider referral: a trained health worker contacts the partner and offers them an HIV test
- client referral: you tell your partner yourself that they should test
People who test positive should be told that APN can be done without disclosing their identity. APN providers must keep all information strictly confidential.

Treatment also protects partners. WHO states that people on ART with an undetectable viral load will not transmit HIV to their sexual partners. Condom use prevents HIV transmission, reduces the risk of other STIs and prevents unintended pregnancy (Uganda 2022 guidelines). For couples where one partner is HIV-negative and they want children, the guidelines describe safer conception options, such as the partner living with HIV being on treatment with an undetectable viral load, and PrEP for the HIV-negative partner. These options should be discussed with a health worker.

If there is any risk of violence, talk with a counsellor first so your safety is planned.',
 'partner, girlfriend, boyfriend, husband, wife, relationship, tell my partner, partner notification, apn, dating, marriage, couple, serodiscordant, safer conception',
 'Consolidated Guidelines for the Prevention and Treatment of HIV and AIDS in Uganda', 'Ministry of Health, Uganda', 'https://files-hivpreventioncoalition.unaids.org/gpc/attachments/consolidated-guidelines-for-the-prevention-and-treatment-of-hiv-and-aids-in-uganda-2022.pdf',
 'November 2022, s2.10.5-2.10.6 (APN principles and methods), Table 18 (Safer conception), Table 68 (PHDP). Also WHO HIV fact sheet (undetectable viral load).',
 '2022-11-01', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). Only two of the four APN methods could be read in the extracted text. Check the full list on the source page. CURRENCY CHECK: 2022 edition.'),

('privacy-and-confidentiality-rights', 'Disclosure and privacy',
 'Your right to privacy and confidentiality',
 'HIV test results and counselling information are confidential under Ugandan law and policy.',
 'The Uganda AIDS Commission''s stigma policy describes privacy and confidentiality as critically important, because people living with HIV can face stigma and discrimination when their status becomes publicly known. Knowing that results will be kept private also encourages people to test and seek care.

The policy cites the HIV and AIDS Prevention and Control Act (2014). As summarised in the policy:
- HIV test results are confidential and may only be disclosed or released by a medical practitioner or other qualified officer, to the person tested
- anyone who holds information about another person''s HIV status must keep it confidential, and breaking this is an offence

HIV testing in Uganda follows the 5Cs: Consent, Confidentiality, Counselling, Correct test results and Connection to care. The policy also refers to the right to privacy in Article 12 of the Universal Declaration of Human Rights.

One of the policy''s key areas is "HIV testing, disclosure and rights to privacy and confidentiality". The policy describes a grievance redress mechanism for complaints about HIV-related stigma and discrimination.',
 'privacy, confidentiality, confidential, rights, law, my results, who can know, secret, legal, hiv act, 5cs',
 'National Policy Guidelines on Ending HIV Stigma and Discrimination', 'Uganda AIDS Commission', 'https://uac.go.ug/images/2024/Policies/stigma-and-discrimnation-signed-printed-copy-2021.pdf',
 'Key area 1 (HIV testing, disclosure and rights to privacy and confidentiality); citation of the HIV and AIDS Prevention and Control Act 2014, sections 9, 10 and 19.',
 NULL, '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). LEGAL CHECK REQUIRED: these are the policy''s own summaries of the 2014 Act. Have the current legal position verified before approval. Confirm the policy date.'),

('family-and-social-support', 'Family and social support',
 'Family, friends and social support',
 'Supportive family members, treatment buddies and peers can make a real difference to wellbeing and treatment.',
 'An HIV diagnosis affects the whole family. Uganda''s 2022 HIV guidelines note that partners, children and family members may feel grief, confusion and high levels of stress. Family and social support is part of the recommended psychosocial support package (s5.9, s5.9.2).

Support options described in the guidelines:
- a treatment buddy (supporter): someone you choose who reminds you about medicine and refill dates
- peer support: people with similar experiences, such as expert clients, mentor mothers and adolescent peer supporters, who can offer peer counselling or support groups
- peer-led dialogues: group discussions where people share challenges and work out solutions together
- home visits and family testing, only with your consent

The guidelines explain that disclosure and support systems help with adherence, and they encourage supported disclosure when someone is ready.

The Uganda AIDS Commission''s stigma policy aims for better coping and less depression among people living with HIV and their families. It also aims to reduce harmful social norms in families and communities.

If family members react badly at first, people''s attitudes can change over time with accurate information. A counsellor can support family conversations.',
 'family, parents, mother, father, friends, community, support, treatment buddy, peer support, support group, accept, acceptance, family finds out',
 'Consolidated Guidelines for the Prevention and Treatment of HIV and AIDS in Uganda', 'Ministry of Health, Uganda', 'https://files-hivpreventioncoalition.unaids.org/gpc/attachments/consolidated-guidelines-for-the-prevention-and-treatment-of-hiv-and-aids-in-uganda-2022.pdf',
 'November 2022, s5.9, s5.9.2, s5.9.3, s5.9.5. Also Uganda AIDS Commission stigma policy (expected outcomes).',
 '2022-11-01', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). The last sentence ("attitudes can change") is counselling framing, not a sourced fact. A counsellor should confirm or remove it. CURRENCY CHECK: 2022 edition.'),

('counselling-and-psychosocial-support', 'Counselling and psychosocial support',
 'What counselling and psychosocial support can offer',
 'Psychosocial support for people living with HIV is offered at health facilities and in communities in Uganda.',
 'Uganda''s 2022 HIV guidelines treat psychosocial support (PSS) as an essential part of HIV prevention, care and treatment. It is provided at both facility and community level. A medical social worker, counsellor or nurse-counsellor acts as the PSS focal person and coordinates services and referrals (s5.9.1).

The recommended PSS package includes:
- psychosocial screening and assessment
- health education
- adherence preparation, monitoring and support
- counselling and psychotherapy
- mental health screening and support
- family and social support
- care and support for survivors of gender-based violence
- nutritional care and support
- referral for specialised health care, socio-economic support, legal support, spiritual support and services for orphans and vulnerable children

Support can be individual, for couples or in groups. Group support psychotherapy is a culturally sensitive group approach used in Uganda to treat depression. It builds social support, coping skills and income-generating skills. The guidelines also call for privacy, for services suited to adolescents, men, women and children, and for each facility to keep a directory of local support services.

Ask at your HIV clinic or health facility about counselling, support groups and the PSS focal person.',
 'counselling, counsellor, psychosocial support, support group, therapy, group support psychotherapy, where to get help, talk to someone, pss',
 'Consolidated Guidelines for the Prevention and Treatment of HIV and AIDS in Uganda', 'Ministry of Health, Uganda', 'https://files-hivpreventioncoalition.unaids.org/gpc/attachments/consolidated-guidelines-for-the-prevention-and-treatment-of-hiv-and-aids-in-uganda-2022.pdf',
 'November 2022, s5.9.1, s5.9.2 (PSS package and Table 61 minimum standards), s5.4.7.3 (GSP).',
 '2022-11-01', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). CURRENCY CHECK: 2022 edition.'),

('treatment-adherence-support', 'Treatment adherence support',
 'Support for taking HIV treatment every day',
 'Many people find daily treatment hard sometimes. Practical support helps, and changes should always be discussed with the clinic.',
 'Uganda''s 2022 HIV guidelines explain that good adherence to ART is key to keeping the virus suppressed. It reduces the risk of drug resistance, improves health, quality of life and survival, and lowers the risk of passing HIV on. Poor adherence is the main cause of treatment failure (s5.9.3).

The guidelines recognise that many people find it difficult to take all their medicines, and ask health workers to talk about missed doses in a non-threatening, sensitive way. The choice to accept or decline ART lies with the person, and ART can be offered again at later visits.

Support that has been shown to help (s5.9.5):
- adherence counselling to identify barriers and plan around them
- peer support and peer-led group discussions
- phone calls or text reminders, with consent and with the right phone number to avoid accidental disclosure
- reminder tools such as calendars, pill boxes, phone alarms and diaries
- a treatment buddy chosen by the person
- simpler regimens, such as once-daily fixed-dose combinations, where a clinician recommends them

WHO''s 2025 updated guidance also recommends adherence support such as counselling, reminders, tailored peer support, lay and health worker support, and education.

If something is making treatment hard, such as side effects, stigma, alcohol, travel or worries about being seen at the clinic, talk with your clinic before stopping or changing anything. They can help find a way that works.',
 'adherence, arvs, art, treatment, pills, medicine, missed dose, forget, reminders, treatment buddy, side effects, stop taking, giving up treatment, clinic',
 'Consolidated Guidelines for the Prevention and Treatment of HIV and AIDS in Uganda', 'Ministry of Health, Uganda', 'https://files-hivpreventioncoalition.unaids.org/gpc/attachments/consolidated-guidelines-for-the-prevention-and-treatment-of-hiv-and-aids-in-uganda-2022.pdf',
 'November 2022, s5.9.3-5.9.5. Also WHO news item on updated HIV service delivery guideline (12 Sep 2025).',
 '2022-11-01', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). The guideline rules on missed-dose timing were deliberately left out, as they are clinical advice for health workers. CURRENCY CHECK: 2022 edition.'),

('hiv-prevention-awareness', 'HIV prevention awareness',
 'HIV prevention options',
 'Condoms, testing, PrEP, PEP, treatment and other options help prevent HIV.',
 'WHO lists these ways to prevent HIV: using male or female condoms, testing for HIV and other sexually transmitted infections, male circumcision, harm reduction services for people who inject drugs, and taking PrEP or PEP. Antiretroviral medicines also help prevent transmission from mother to child.

PrEP (pre-exposure prophylaxis) is medicine taken by HIV-negative people to prevent HIV. WHO recommends several forms, including oral PrEP, a vaginal ring and long-acting injections. A clinician advises on which is suitable.

PEP (post-exposure prophylaxis) is medicine started after a possible exposure to HIV. Uganda''s 2022 guidelines say PEP can be provided when the exposure happened within the past 72 hours. It should be started as early as possible, ideally within the first 2 hours and not beyond 72 hours, and a full course lasts 28 days. Anyone who may have been exposed should go to a health facility urgently.

Condom use prevents HIV transmission, reduces the risk of other STIs and prevents unintended pregnancy (Uganda 2022 guidelines). People living with HIV who are on treatment with an undetectable viral load do not transmit HIV to their sexual partners (WHO).',
 'prevention, prevent, condoms, prep, pep, exposure, condom broke, protect, 72 hours, circumcision, transmission',
 'HIV and AIDS - fact sheet', 'World Health Organization', 'https://www.who.int/news-room/fact-sheets/detail/hiv-aids',
 'Also: Uganda MoH Consolidated HIV Guidelines Nov 2022, s3.3.3 (PEP steps 2 and 4), Table 68.',
 '2026-07-27', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). PEP regimens were deliberately left out. Clinician review recommended.'),

('hiv-testing-and-results', 'Understanding HIV',
 'HIV testing and confirming results',
 'Testing is the only way to know your status. A positive result must be confirmed by a trained health or community worker.',
 'WHO explains that rapid HIV tests can give results on the same day, and HIV self-tests are available. However, no single test can give a full HIV-positive diagnosis. Confirmatory testing by a trained health or community worker is needed, and a positive result should be confirmed before treatment starts.

Most tests detect antibodies, which usually appear within 28 days of infection. During this "window period", a test may be negative even though HIV can be passed on. WHO advises people with a recent high-risk exposure to test again after 28 days. Babies under 18 months need a different type of test.

In Uganda, HIV testing follows the 5Cs: Consent, Confidentiality, Counselling, Correct test results and Connection to care (as cited in the Uganda AIDS Commission stigma policy).

Ryzop Care cannot interpret test results. Please take any result to a health worker or testing centre.',
 'hiv test, testing, self-test, result, confirm, window period, retest, positive result, negative result',
 'HIV and AIDS - fact sheet', 'World Health Organization', 'https://www.who.int/news-room/fact-sheets/detail/hiv-aids',
 'WHO fact sheet: diagnosis section. Also Uganda AIDS Commission stigma policy (5Cs).',
 '2026-07-27', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). The MoH National HIV Testing Services Policy (2022) has not yet been reviewed. Consider adding Uganda-specific testing guidance from it.'),

('hope-motivation-and-self-worth', 'Living with HIV',
 'Hope, motivation and self-worth',
 'Feeling low or like giving up is understandable, and support helps. People living with HIV deserve dignity and a full life.',
 'Many people living with HIV go through periods of low motivation, self-blame or feeling like giving up, especially when dealing with stigma. Uganda''s 2022 HIV guidelines recognise that self-stigma is common, and they include counselling and mental health support in routine HIV care.

Counselling approaches in the guidelines include learning to cope with stressful situations, replacing unhelpful thoughts with more helpful ones, connecting with other people, positive self-talk, expressing gratitude, spirituality and doing helpful acts for others (s5.4.7.3).

The idea of Positive Health, Dignity and Prevention, described in the Uganda AIDS Commission policy, focuses on keeping people living with HIV physically and mentally healthy, and on involving them in leadership, advocacy and programme design. The policy''s principles include dignity, and the meaningful involvement of people living with HIV (GIPA/MIPA).

WHO describes HIV, with treatment and care, as a manageable chronic health condition that allows people to live full and healthy lives.

If feeling like giving up turns into thoughts of harming yourself, please seek help straight away from a health worker, emergency services or someone you trust.',
 'giving up, give up, motivation, hope, hopeless, self-worth, self-esteem, confidence, worthless, low mood, dignity, purpose, future',
 'Consolidated Guidelines for the Prevention and Treatment of HIV and AIDS in Uganda', 'Ministry of Health, Uganda', 'https://files-hivpreventioncoalition.unaids.org/gpc/attachments/consolidated-guidelines-for-the-prevention-and-treatment-of-hiv-and-aids-in-uganda-2022.pdf',
 'November 2022, s5.9 and s5.4.7.3 (Table 59). Also Uganda AIDS Commission stigma policy (PHDP definition, principles) and WHO HIV fact sheet.',
 '2022-11-01', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). The first sentence is counselling framing; a counsellor should confirm it. CURRENCY CHECK: 2022 edition.'),

('finding-professional-support', 'Finding professional support',
 'When and where to get professional help',
 'Some situations need a health worker, mental health worker or emergency help straight away.',
 'Ryzop Care is a supportive digital tool. It is not a health service or an emergency service.

Uganda''s 2022 HIV guidelines advise referral to a mental health worker (such as a psychiatric nurse, psychiatric clinical officer, psychologist or psychiatrist) at the nearest health centre for: high suicide risk, suicidal thoughts that continue after counselling, hearing voices or seeing things others do not, acute aggressive behaviour, and alcohol withdrawal.

For gender-based violence, health facilities should link survivors to a GBV focal person who provides first-line support. After rape, the guidelines list rapid HIV testing, PEP for eligible people, STI screening and treatment, emergency contraception within the first 72 hours where legal, and counselling. Facilities should also refer to long-term psychosocial support, legal counselling, police, child protection services, emergency shelters and economic support.

The guidelines ask each facility to keep a directory of local support services, so your HIV clinic or the facility''s psychosocial support focal person can tell you what is available near you.

In an emergency, or if you might harm yourself, contact emergency services or go to the nearest health facility immediately.',
 'professional help, referral, mental health worker, psychiatrist, psychologist, emergency, violence, gbv, rape, abuse, where to get help, clinic, health facility',
 'Consolidated Guidelines for the Prevention and Treatment of HIV and AIDS in Uganda', 'Ministry of Health, Uganda', 'https://files-hivpreventioncoalition.unaids.org/gpc/attachments/consolidated-guidelines-for-the-prevention-and-treatment-of-hiv-and-aids-in-uganda-2022.pdf',
 'November 2022, s5.4.7.3 (Referral), s3.12 (GBV, Table 14 post-rape care), s5.9.2 (Table 61, S4 referral directory).',
 '2022-11-01', '2026-11-27', 'pending', 0, 0,
 'AI-assisted draft (2026-11-27). No phone numbers are included on purpose. Add verified local referral contacts in config safety settings, not in this article. CURRENCY CHECK: 2022 edition.') ON CONFLICT (slug) DO NOTHING;

-- Research source register (including sources that could not be read or still need review).
INSERT INTO knowledge_sources (source_key, organisation, title, url, publication_date, retrieved_at, status, notes) VALUES
('ug-moh-hiv-guidelines-2022', 'Ministry of Health, Uganda', 'Consolidated Guidelines for the Prevention and Treatment of HIV and AIDS in Uganda', 'https://files-hivpreventioncoalition.unaids.org/gpc/attachments/consolidated-guidelines-for-the-prevention-and-treatment-of-hiv-and-aids-in-uganda-2022.pdf', 'November 2022', '2026-11-27', 'summarised', 'Read via text extraction (some tables and figures were not legible). Used for 11 pending articles. Check whether a newer national edition exists.'),
('uac-stigma-policy', 'Uganda AIDS Commission', 'National Policy Guidelines on Ending HIV Stigma and Discrimination', 'https://uac.go.ug/images/2024/Policies/stigma-and-discrimnation-signed-printed-copy-2021.pdf', '2021 (PDF listing); web article dated 4 March 2022', '2026-11-27', 'summarised', 'Web article https://uac.go.ug/index.php?Itemid=101&catid=8&id=43&option=com_content&view=article shows only the introduction. The PDF was read via text extraction (some characters missing). Confirm the publication date.'),
('who-hiv-factsheet', 'World Health Organization', 'HIV and AIDS - fact sheet', 'https://www.who.int/news-room/fact-sheets/detail/hiv-aids', '27 July 2026', '2026-11-27', 'summarised', 'Does not cover stigma or mental health.'),
('who-service-delivery-2025-news', 'World Health Organization', 'WHO released updated guideline on HIV service delivery (news item)', 'https://www.who.int/news/item/12-09-2025-who-released-updated-guideline-on-hiv-service-delivery', '12 September 2025', '2026-11-27', 'summarised', 'Only the news item was read.'),
('who-service-delivery-2025-guideline', 'World Health Organization', 'WHO guideline on HIV service delivery: integration of diabetes, hypertension and mental health services, and interventions to support adherence to ART', 'https://www.who.int/publications/i/item/9789240113879', '2025', NULL, 'requires_review', 'Not read in this session. Review for mental health and adherence recommendations.'),
('cdc-living-with-hiv', 'US Centers for Disease Control and Prevention', 'Living with HIV', 'https://www.cdc.gov/hiv/living-with/index.html', 'Updated 28 October 2024', '2026-11-27', 'summarised', 'US-specific legal and service information excluded.'),
('cdc-hiv-stigma', 'US Centers for Disease Control and Prevention', 'HIV Stigma - Let''s Stop HIV Together', 'https://www.cdc.gov/stophivtogether/hiv-stigma/index.html', 'Last reviewed 3 November 2022', '2026-11-27', 'summarised', 'Last reviewed in 2022. Check it is still current.'),
('cdc-treatment-mental-health-disclosure', 'US Centers for Disease Control and Prevention', 'CDC pages on HIV treatment, mental health and disclosure', 'https://www.cdc.gov/hiv/living-with/', NULL, '2026-11-27', 'unavailable', 'The treatment.html, mental-health.html and disclosure.html pages returned HTTP 404. Find the current URLs.'),
('nih-hivinfo-factsheets', 'US National Institutes of Health', 'HIVinfo fact sheets: HIV and mental health; following an HIV treatment regimen', 'https://hivinfo.nih.gov/understanding-hiv/fact-sheets', NULL, '2026-11-27', 'unavailable', 'Returned HTTP 403 to automated access. Review manually.'),
('nih-clinicalinfo', 'US National Institutes of Health', 'HIV Clinical Guidelines (clinicalinfo.hiv.gov)', 'https://clinicalinfo.hiv.gov/', NULL, NULL, 'requires_review', 'Clinician-facing guidelines. Not summarised: a patient-facing counselling app should rely on Uganda national guidance first.'),
('unaids-home', 'UNAIDS', 'UNAIDS website', 'https://www.unaids.org/', NULL, NULL, 'requires_review', 'Not read in this session. Candidate topics: stigma, community-led responses, Uganda country data.'),
('moh-library-communicable', 'Ministry of Health, Uganda', 'Knowledge Management Portal - Communicable disease category', 'https://library.health.go.ug/category/communicable-disease', NULL, '2026-11-27', 'requires_review', 'Only pages 1-3 of 27 were listed. No psychosocial, disclosure or stigma documents appeared on those pages.'),
('moh-hts-policy-2022', 'Ministry of Health, Uganda', 'National HIV Testing Services Policy and Implementation Guidelines', 'https://library.health.go.ug/communicable-disease/hivaids/national-hiv-testing-services-policy-and-implementation-guidelines-1', 'July 2022', NULL, 'requires_review', 'Not yet read. Relevant to testing and counselling articles.'),
('moh-hiv-technical-brief-2025', 'Ministry of Health, Uganda', 'HIV AIDS (technical brief)', 'https://library.health.go.ug/communicable-disease/hivaids/hiv-aids', '25 July 2025', NULL, 'requires_review', 'Not yet read. It may contain newer national guidance than the 2022 guidelines.') ON CONFLICT (source_key) DO NOTHING;
