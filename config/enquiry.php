<?php

/*
|--------------------------------------------------------------------------
| Static site enquiry form (replaces the old isearchenquiry.aspx)
|--------------------------------------------------------------------------
|
| The old static HTML pages post their enquiry forms to POST /enquiry/static
| (see StaticEnquiryController). Each lead is saved in Admin > Enquiries,
| emailed to the addresses below and pushed to the CRM.
|
| Email lists are comma separated in .env, e.g.
|   ENQUIRY_MAIL_TO="deelip@isearchsolution.com"
|   ENQUIRY_MAIL_CC="mukesh@isearchsolution.com"
|
*/

$list = fn (?string $value) => array_values(array_filter(array_map('trim', explode(',', (string) $value))));

return [

    'mail' => [
        'to' => $list(env('ENQUIRY_MAIL_TO', 'info@isearchsolution.com')),
        'cc' => $list(env('ENQUIRY_MAIL_CC')),
        'bcc' => $list(env('ENQUIRY_MAIL_BCC')),
        // Job applications from the Careers pages (empty: same as "to")
        'careers_to' => $list(env('ENQUIRY_CAREERS_MAIL_TO')),
    ],

    // Where the visitor lands after submitting (path on the same site, or full URL)
    'thank_you_url' => env('ENQUIRY_THANK_YOU_URL', '/thankyou.html'),

    // Old CRM lead API the .aspx page also posted to; left empty = skipped
    'crm' => [
        'url' => env('ENQUIRY_CRM_URL', 'https://crm.isearchsolution.com/api/v1/lead-request'),
        'token' => env('ENQUIRY_CRM_TOKEN'),
    ],

    // Bots submit faster than this (seconds since the form's form_time field)
    'min_seconds' => 5,

    // Secret key of the reCAPTCHA v2 widget on the static forms (Google admin
    // console, same pair as the site key in the HTML). Left empty = not checked.
    'recaptcha_secret' => env('RECAPTCHA_SECRET_KEY'),

    // Matched as whole words only ("anal" does not block "analysis")
    'spam_keywords' => [
        'porn', 'casino', 'sex', 'anal', 'adult', 'xxx', 'nude', 'viagra', 'cialis',
        'gambling', 'bet', 'lottery', 'bitcoin', 'crypto', 'forex', 'investment opportunity',
        'make money fast', 'work from home', 'earn money', 'click here', 'free offer',
        'earn $', 'earn cash', 'limited offer', 'winner', 'prize', 'loan', 'payday',
        'seo services cheap', 'rank #1', 'backlinks', 'buy followers', 'instagram followers',
        'cheap meds', 'weight loss', 'diet pills', 'pharmacy', 'prescription',
        'driver-sales', 'driver sales',
    ],

    'blocked_email_domains' => [
        'mailinator.com', 'guerrillamail.com', 'tempmail.com', 'throwam.com',
        'yopmail.com', 'sharklasers.com', 'guerrillamailblock.com', 'grr.la',
        'spam4.me', 'trashmail.com', 'tempr.email', 'dispostable.com',
        'fakeinbox.com', 'mailnull.com', 'spamgourmet.com', 'maildrop.cc',
    ],

];
