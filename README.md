# Simple Contact Form

A lightweight, secure PHP contact form with spam protection and email delivery via PHPMailer.

## Features

- **Nonce-based CSRF protection** with time-limited tokens (24h expiry)
- **Google reCAPTCHA v2** integration for spam prevention
- **Rate limiting** (configurable, default 5s between submissions)
- **Session fixation prevention** via `session_regenerate_id()`
- **HTML email formatting** with configurable recipients
- **Structured error codes** for debugging
- **AJAX-only endpoints** with direct access prevention

## Requirements

- PHP 7.4+
- PHP cURL extension
- PHP sessions enabled
- Web server (Apache/nginx)
- Google reCAPTCHA v2 keys ([get them here](https://www.google.com/recaptcha/admin))

## Configuration

Edit `sendmail.php` and set the following:

| Variable | Description |
|---|---|
| `$publickey` | Google reCAPTCHA site key |
| `$privatekey` | Google reCAPTCHA secret key |
| `$header_title` | Title shown in the email header |
| `$send_to_emails` | Array of recipient email addresses |
| `$subject` | Email subject line |
| `$sender_domain` | Domain for the From address |
| `$max_submission_time` | Minimum seconds between submissions (default: 5) |

## Integration

Include the JavaScript and nonce class in your HTML page, then create a form targeting `mainform`:

```html
<form id="mainform" method="post">
  <input type="text" name="name" placeholder="Your Name" required>
  <input type="email" name="email" placeholder="Your Email" required>
  <textarea name="message" placeholder="Your Message" required></textarea>
  <div class="g-recaptcha" data-sitekey="YOUR_SITE_KEY"></div>
  <input type="hidden" name="sec_nonce" id="sec_nonce" value="">
  <button type="submit" id="submitbtn">Send</button>
</form>

<script src="https://www.google.com/recaptcha/api.js"></script>
<script src="/js/simplenonceclass.js"></script>
```

## Email Transport

By default, emails are sent via PHP `mail()`. To use SMTP, update `sendmail.php`:

```php
$mail->isSMTP();
$mail->Host = 'smtp.example.com';
$mail->SMTPAuth = true;
$mail->Username = 'user@example.com';
inputEmail;
inputemail->Password = 'your-password';
$mail->Port = 587;
```

## Error Codes

| Code | Meaning |
|---|---|
| EC-001 | Missing CAPTCHA response |
| EC-002 | CAPTCHA verification server error |
| EC-003 | CAPTCHA verification failed |
| EC-004 | Missing security nonce |
| EC-005 | Nonce invalid or expired |
| EC-00601 | Name field is required |
| EC-007 | Invalid email address |
| EC-009 | Mailer error |
| EC-010 | reCAPTCHA keys not configured |
| EC-011 | No recipient emails configured |
| EC-013 | Rate limit exceeded |

## License

See [LICENSE](LICENSE) for details.
