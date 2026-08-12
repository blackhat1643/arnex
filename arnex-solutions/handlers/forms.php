<?php
/**
 * Server-side form handling for the contact and careers forms.
 *
 * Both handlers follow POST → validate → store/notify → redirect (PRG), so a
 * refresh never re-submits. Results are passed back through session flashes.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

const ATS_MAX_UPLOAD   = 5 * 1024 * 1024;  // 5 MB
const ATS_THROTTLE_SEC = 25;               // minimum gap between submissions

/* ---------------------------------------------------------------------------
 * Shared helpers
 * ------------------------------------------------------------------------ */

function ats_post(string $key, int $maxLen = 2000): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    /* Strip control characters that have no business in a form field. */
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
    return mb_substr(trim($value), 0, $maxLen);
}

/** Guards against header injection in anything echoed into a mail header. */
function ats_header_safe(string $value): string
{
    return trim(str_replace(["\r", "\n", '%0a', '%0d'], '', $value));
}

function ats_storage_path(string $file): string
{
    $dir = dirname(__DIR__) . '/storage';
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    return $dir . '/' . $file;
}

/** Appends a submission record. Mail delivery is best-effort on top of this. */
function ats_record(string $file, array $data): void
{
    $data['received_at'] = date('c');
    $data['ip']          = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $line = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    @file_put_contents(ats_storage_path($file), $line . PHP_EOL, FILE_APPEND | LOCK_EX);
}

function ats_send_mail(string $subject, string $body, string $replyTo, string $to = SITE_EMAIL): bool
{
    if (!function_exists('mail')) {
        return false;
    }
    $headers = [
        'From: ' . SITE_NAME . ' <no-reply@' . ats_header_safe((string) ($_SERVER['HTTP_HOST'] ?? 'localhost')) . '>',
        'Reply-To: ' . ats_header_safe($replyTo),
        'Content-Type: text/plain; charset=UTF-8',
        'MIME-Version: 1.0',
        'X-Mailer: AgileTech/1.0',
    ];
    return @mail($to, ats_header_safe($subject), $body, implode("\r\n", $headers));
}

function ats_throttled(): bool
{
    $last = $_SESSION['last_submit'] ?? 0;
    return (time() - (int) $last) < ATS_THROTTLE_SEC;
}

function ats_mark_submitted(): void
{
    $_SESSION['last_submit'] = time();
}

/** Spam heuristics: honeypot, submission speed, and link-stuffed messages. */
function ats_looks_like_spam(string $message = ''): bool
{
    if (!empty($_POST['website'])) {
        return true;
    }
    $renderedAt = (int) ($_POST['form_time'] ?? 0);
    if ($renderedAt > 0 && (time() - $renderedAt) < 3) {
        return true;
    }
    if ($message !== '' && preg_match_all('#https?://#i', $message) > 3) {
        return true;
    }
    return false;
}

function ats_valid_email(string $email): bool
{
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

function ats_valid_phone(string $phone): bool
{
    return $phone === '' || (bool) preg_match('/^[\d\s()+.\-]{7,25}$/', $phone);
}

function ats_redirect(string $page, string $hash = ''): void
{
    header('Location: ' . url($page) . $hash, true, 303);
    exit;
}

/* ---------------------------------------------------------------------------
 * Contact form
 * ------------------------------------------------------------------------ */

function handle_contact_form(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || ($_POST['form'] ?? '') !== 'contact') {
        return;
    }

    $old = [
        'name'    => ats_post('name', 120),
        'email'   => ats_post('email', 160),
        'phone'   => ats_post('phone', 40),
        'company' => ats_post('company', 140),
        'service' => ats_post('service', 80),
        'message' => ats_post('message', 4000),
    ];

    $fail = static function (string $msg, array $errors = []) use ($old): void {
        flash_set('contact', ['status' => 'error', 'message' => $msg, 'errors' => $errors, 'old' => $old]);
        ats_redirect('contact', '#contact-form');
    };

    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        $fail('Your session expired before the message was sent. Please try again.');
    }
    if (ats_throttled()) {
        $fail('That was quick — please wait a moment before sending another message.');
    }
    if (ats_looks_like_spam($old['message'])) {
        /* Silently accept so bots get no signal, but never deliver it. */
        ats_mark_submitted();
        flash_set('contact', ['status' => 'success', 'message' => 'Thank you — your message has been received.']);
        ats_redirect('contact', '#contact-form');
    }

    $errors = [];
    if ($old['name'] === '' || mb_strlen($old['name']) < 2)   $errors['name']    = 'Please enter your full name.';
    if (!ats_valid_email($old['email']))                       $errors['email']   = 'Please enter a valid business email address.';
    if (!ats_valid_phone($old['phone']))                       $errors['phone']   = 'Please enter a valid phone number.';
    if (mb_strlen($old['message']) < 12)                       $errors['message'] = 'Please tell us a little more about what you need.';
    if ($old['service'] === '')                                $errors['service'] = 'Please choose the area you are interested in.';

    if ($errors) {
        $fail('Please correct the highlighted fields and send again.', $errors);
    }

    $body = "New enquiry from the website\n"
          . str_repeat('-', 46) . "\n"
          . "Name:    {$old['name']}\n"
          . "Email:   {$old['email']}\n"
          . "Phone:   " . ($old['phone'] !== '' ? $old['phone'] : '—') . "\n"
          . "Company: " . ($old['company'] !== '' ? $old['company'] : '—') . "\n"
          . "Service: {$old['service']}\n\n"
          . "Message:\n{$old['message']}\n\n"
          . 'Received: ' . date('Y-m-d H:i:s T') . "\n";

    ats_record('contact-submissions.log', $old);
    ats_send_mail('Website enquiry — ' . $old['service'], $body, $old['email']);
    ats_mark_submitted();

    flash_set('contact', [
        'status'  => 'success',
        'message' => 'Thank you, ' . $old['name'] . '. Your message is with our team and you will hear back within one business day.',
    ]);
    ats_redirect('contact', '#contact-form');
}

/* ---------------------------------------------------------------------------
 * Careers form
 * ------------------------------------------------------------------------ */

function handle_career_form(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || ($_POST['form'] ?? '') !== 'career') {
        return;
    }

    $old = [
        'name'     => ats_post('name', 120),
        'email'    => ats_post('email', 160),
        'phone'    => ats_post('phone', 40),
        'position' => ats_post('position', 120),
        'message'  => ats_post('message', 3000),
    ];

    $fail = static function (string $msg, array $errors = []) use ($old): void {
        flash_set('career', ['status' => 'error', 'message' => $msg, 'errors' => $errors, 'old' => $old]);
        ats_redirect('careers', '#apply');
    };

    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        $fail('Your session expired before the application was sent. Please try again.');
    }
    if (ats_throttled()) {
        $fail('That was quick — please wait a moment before submitting again.');
    }
    if (ats_looks_like_spam($old['message'])) {
        ats_mark_submitted();
        flash_set('career', ['status' => 'success', 'message' => 'Thank you — your application has been received.']);
        ats_redirect('careers', '#apply');
    }

    $errors = [];
    if ($old['name'] === '' || mb_strlen($old['name']) < 2) $errors['name']     = 'Please enter your full name.';
    if (!ats_valid_email($old['email']))                     $errors['email']    = 'Please enter a valid email address.';
    if (!ats_valid_phone($old['phone']))                     $errors['phone']    = 'Please enter a valid phone number.';
    if ($old['position'] === '')                             $errors['position'] = 'Please select the role you are applying for.';

    /* Résumé upload -------------------------------------------------------- */
    $storedName = '';
    $file = $_FILES['resume'] ?? null;

    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        $errors['resume'] = 'Please attach your résumé.';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $errors['resume'] = $file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE
            ? 'That file is larger than the 5 MB limit.'
            : 'The file could not be uploaded. Please try again.';
    } elseif (!is_uploaded_file($file['tmp_name'])) {
        $errors['resume'] = 'The upload could not be verified. Please try again.';
    } elseif ($file['size'] > ATS_MAX_UPLOAD) {
        $errors['resume'] = 'That file is larger than the 5 MB limit.';
    } else {
        $ext     = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf' => 'application/pdf',
                    'doc' => 'application/msword',
                    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'rtf' => 'application/rtf',
                    'txt' => 'text/plain'];

        if (!isset($allowed[$ext])) {
            $errors['resume'] = 'Accepted formats are PDF, DOC, DOCX, RTF and TXT.';
        } else {
            $mime = 'application/octet-stream';
            if (class_exists('finfo')) {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime  = (string) $finfo->file($file['tmp_name']);
            }
            $mimeOk = in_array($mime, [
                $allowed[$ext], 'application/octet-stream', 'text/plain',
                'application/zip', 'application/x-rtf', 'text/rtf', 'application/CDFV2',
            ], true);

            if (!$mimeOk) {
                $errors['resume'] = 'That file type could not be verified. Please upload a PDF or Word document.';
            } else {
                $dir = dirname(__DIR__) . '/uploads';
                if (!is_dir($dir)) {
                    @mkdir($dir, 0775, true);
                }
                /* Never trust the client filename — store a generated one. */
                $storedName = date('Ymd-His') . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
                if (!@move_uploaded_file($file['tmp_name'], $dir . '/' . $storedName)) {
                    $errors['resume'] = 'We could not save your file. Please try again.';
                    $storedName = '';
                }
            }
        }
    }

    if ($errors) {
        $fail('Please correct the highlighted fields and submit again.', $errors);
    }

    $body = "New application from the website\n"
          . str_repeat('-', 46) . "\n"
          . "Name:     {$old['name']}\n"
          . "Email:    {$old['email']}\n"
          . "Phone:    " . ($old['phone'] !== '' ? $old['phone'] : '—') . "\n"
          . "Position: {$old['position']}\n"
          . "Résumé:   {$storedName}\n\n"
          . "Message:\n" . ($old['message'] !== '' ? $old['message'] : '—') . "\n\n"
          . 'Received: ' . date('Y-m-d H:i:s T') . "\n";

    ats_record('career-submissions.log', $old + ['resume' => $storedName]);
    ats_send_mail('Application — ' . $old['position'], $body, $old['email'], SITE_EMAIL_HR);
    ats_mark_submitted();

    flash_set('career', [
        'status'  => 'success',
        'message' => 'Thank you, ' . $old['name'] . '. Your application for ' . $old['position'] . ' has been received — our team reviews every submission within five business days.',
    ]);
    ats_redirect('careers', '#apply');
}
