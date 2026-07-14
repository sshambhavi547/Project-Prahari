<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/strings.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $userType = $_POST['user_type'] ?? '';

    $users = get_demo_users();
    $matched = null;
    foreach ($users as $u) {
        if ($u['username'] === $username && $u['user_type'] === $userType) {
            $matched = $u;
            break;
        }
    }

    if ($matched && password_verify($password, $matched['password'])) {
        $_SESSION['user'] = $matched;
        header('Location: ' . BASE_URL . '/dashboard.php');
        exit;
    } else {
        // Ref 5.2.44 / 5.2.46: error identified in text, near the field, with guidance
        $error = t('login_error');
    }
}

$pageTitle = t('login_title') . ' - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<div class="login-wrapper">
  <div class="login-card">
    <h1><?php echo t('login_title'); ?></h1>

    <?php if ($error): ?>
      <!-- role=alert: status message reaches assistive tech without needing focus (Ref 5.2.50) -->
      <div class="alert alert-error" role="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" novalidate>
      <div class="form-group">
        <label for="username"><?php echo t('username'); ?></label>
        <input type="text" id="username" name="username" required autocomplete="username"
               aria-required="true" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
      </div>

      <div class="form-group">
        <label for="password"><?php echo t('password'); ?></label>
        <input type="password" id="password" name="password" required autocomplete="current-password" aria-required="true">
      </div>

      <div class="form-group">
        <!-- fieldset/legend give the radio group a programmatic name+role,
             and native <input> ensures it is naturally keyboard-reachable
             (fixes Ref 5.2.8, 5.2.21, 5.2.22, 5.2.29, 5.2.33 all traced to
             this control being implemented as a non-focusable div before) -->
        <fieldset>
          <legend><?php echo t('user_type'); ?></legend>
          <div class="radio-group">
            <label><input type="radio" name="user_type" value="contractor" required> <?php echo t('user_type_contractor'); ?></label>
            <label><input type="radio" name="user_type" value="pwd" checked> <?php echo t('user_type_pwd'); ?></label>
          </div>
        </fieldset>
      </div>

      <button type="submit" class="btn-primary"><?php echo t('login_btn'); ?></button>
    </form>

    <a class="help-link" href="<?php echo BASE_URL; ?>/help.php"><?php echo t('help_link'); ?></a>

    <p class="file-meta" style="margin-top:20px;">Demo credentials — PWD: <code>pwd_admin</code> / <code>Demo@1234</code>. Contractor: <code>contractor01</code> / <code>Demo@1234</code>.</p>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
