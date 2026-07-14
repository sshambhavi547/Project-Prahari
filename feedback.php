<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/strings.php';

$submitted = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Please enter your name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if ($message === '') $errors[] = 'Please enter your feedback message.';

    if (!$errors) {
        $entry = date('c') . " | $name | $email | $subject | " . str_replace(["\r", "\n"], ' ', $message) . "\n";
        @file_put_contents(__DIR__ . '/config/feedback_log.txt', $entry, FILE_APPEND);
        $submitted = true;
    }
}

$pageTitle = t('feedback_heading') . ' - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?php echo BASE_URL; ?>/index.php">Home</a> / <?php echo t('feedback_heading'); ?></nav>

<h1><?php echo t('feedback_heading'); ?></h1>
<p>We aim to respond to all feedback and queries within 3 working days.</p>

<?php if ($submitted): ?>
  <div class="alert alert-success" role="status">Thank you — your feedback has been received. Our team will respond to the email you provided.</div>
<?php else: ?>

  <?php if ($errors): ?>
    <div class="alert alert-error" role="alert">
      <?php foreach ($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
    </div>
  <?php endif; ?>

  <form method="post" action="feedback.php" novalidate style="max-width:600px;">
    <div class="form-group">
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" autocomplete="name" required aria-required="true"
             value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
    </div>
    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" autocomplete="email" required aria-required="true"
             value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
    </div>
    <div class="form-group">
      <label for="subject">Subject</label>
      <input type="text" id="subject" name="subject"
             value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
    </div>
    <div class="form-group">
      <label for="message">Message</label>
      <textarea id="message" name="message" rows="6" required aria-required="true"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
    </div>
    <button type="submit" class="btn-primary">Submit Feedback</button>
  </form>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
