<?php
$isContact = true;
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
header('Cache-Control: private, no-store');
$_SESSION['form_token'] ??= bin2hex(random_bytes(32));
$sent = !empty($_SESSION['sent']);
unset($_SESSION['sent']);

function field(string $key): string {
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}
function html(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$name = field('name');
$phone = field('phone');
$email = field('email');
$message = field('message');
$post = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$call = $post ? isset($_POST['call']) : ($_GET['discovery'] ?? '') === '1';
$support = isset($_POST['support']);
$error = '';
if ($post) {
    if (!hash_equals($_SESSION['form_token'], field('token')) || field('website') !== '') {
        $error = 'Please refresh the page and try again.';
    } elseif ($name === '' || strlen($name) > 480 || preg_match('/[\r\n]/', $name)) {
        $error = 'Please enter your full name.';
    } elseif (!preg_match('/^\+?[0-9() .-]{7,25}$/D', $phone) ||
              !preg_match('/^[0-9]{7,15}$/D', preg_replace('/\D/', '', $phone))) {
        $error = 'Please enter a valid mobile number.';
    } elseif ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email))) {
        $error = 'Please check your email address.';
    } elseif ($message === '' || strlen($message) > 12000) {
        $error = 'Please include a message of up to 3,000 characters.';
    } elseif (!$call && !$support) {
        $error = 'Choose Free Discovery Call, Support Service or both.';
    } elseif (time() - ($_SESSION['last_sent'] ?? 0) < 60) {
        $error = 'Please wait a minute before submitting another inquiry.';
    } else {
        $request = implode(', ', array_filter([$call ? 'Free Discovery Call' : '', $support ? 'Support Service' : '']));
        $body = "Name: $name\nMobile: $phone\nEmail: $email\nRequest: $request\n\n$message";
        $headers = ['Content-Type' => 'text/plain; charset=UTF-8'];
        if ($email !== '') {
            $headers['Reply-To'] = $email;
        }
        if (function_exists('mail') && @mail('info@royalmedia.me', 'Royal Media website inquiry', $body, $headers)) {
            $_SESSION['last_sent'] = time();
            $_SESSION['sent'] = true;
            unset($_SESSION['form_token']);
            header('Location: contact.php', true, 303);
            exit;
        }
        $error = 'We could not send your inquiry. Please email info@royalmedia.me.';
    }
}
require __DIR__ . '/parts/header.php';
?>
<main class="inquiry">
  <h1>Get in Touch with Us</h1>
  <p>Reach out for marketing consultation and digital services inquiries.</p>
  <div class="inquiry-layout">
    <form action="contact.php" method="post">
      <?php if ($error): ?>
        <p role="alert"><?= html($error) ?></p>
      <?php elseif ($sent): ?>
        <p role="status">Thank you. Your inquiry has been submitted.</p>
      <?php endif ?>
      <input type="hidden" name="token" value="<?= html($_SESSION['form_token']) ?>">
      <input hidden name="website" autocomplete="off" tabindex="-1">
      <label>Your Full Name*
        <input name="name" autocomplete="name" required maxlength="120" placeholder="Your Full Name" value="<?= html($name) ?>">
      </label>
      <label>Mobile Number*
        <input name="phone" type="tel" autocomplete="tel" required maxlength="25" placeholder="Please enter a valid phone number" value="<?= html($phone) ?>">
      </label>
      <label>Your Email Address
        <input name="email" type="email" autocomplete="email" maxlength="254" placeholder="Enter your email address" value="<?= html($email) ?>">
      </label>
      <label>Your Message*
        <textarea name="message" required maxlength="3000" placeholder="Type your message here"><?= html($message) ?></textarea>
      </label>
      <fieldset>
        <legend>You want ?*</legend>
        <label><input type="checkbox" name="call" <?= $call ? 'checked' : '' ?>>Free Discovery Call</label>
        <label><input type="checkbox" name="support" <?= $support ? 'checked' : '' ?>>Support Service</label>
      </fieldset>
      <button class="button" type="submit">Submit Your Inquiry</button>
    </form>
    <img src="assets/contact.webp" alt="Marketing team working around a conference table">
  </div>
</main>
<?php require __DIR__ . '/parts/footer.php'; ?>
