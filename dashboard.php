<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/strings.php';
require_login();

$user = $_SESSION['user'];
$pageTitle = 'Dashboard - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?php echo BASE_URL; ?>/index.php">Home</a> / Dashboard</nav>

<h1>Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
<p><?php echo htmlspecialchars($user['designation']); ?> — <a href="<?php echo BASE_URL; ?>/logout.php">Logout</a></p>

<?php if ($user['user_type'] === 'contractor'): ?>
  <h2>Your quick dashboard</h2>
  <p>These four figures show your count of tenders for Active Tenders, Tender Submitted, Tender in Submission Process, and Tenders Awarded.</p>
  <div class="stat-grid">
    <div class="stat-card"><div class="stat-number">42</div><div class="stat-label">Active Tenders</div></div>
    <div class="stat-card"><div class="stat-number">18</div><div class="stat-label">Tender Submitted</div></div>
    <div class="stat-card"><div class="stat-number">5</div><div class="stat-label">In Submission Process</div></div>
    <div class="stat-card"><div class="stat-number">9</div><div class="stat-label">Tenders Awarded</div></div>
  </div>

  <h2>Active Certificate Information</h2>
  <table>
    <caption>Your registered Digital Signature Certificates</caption>
    <thead>
      <tr><th scope="col">#</th><th scope="col">Certificate Type</th><th scope="col">Validity</th><th scope="col">Issue Date</th><th scope="col">Action</th></tr>
    </thead>
    <tbody>
      <tr><td>1</td><td>Digital Signing</td><td>December 12, 2026 11:59 PM</td><td>August 25, 2025 1:59 PM</td><td><a href="#">Remove</a></td></tr>
    </tbody>
  </table>

<?php else: ?>
  <h2>PWD Officer Dashboard</h2>
  <div class="stat-grid">
    <div class="stat-card"><div class="stat-number">128</div><div class="stat-label">Open Tenders</div></div>
    <div class="stat-card"><div class="stat-number">34</div><div class="stat-label">Pending DSC Approval</div></div>
    <div class="stat-card"><div class="stat-number">76</div><div class="stat-label">Registered Contractors</div></div>
    <div class="stat-card"><div class="stat-number">12</div><div class="stat-label">Tenders Awarded This Month</div></div>
  </div>
  <h2>Recent Tender Activity</h2>
  <table>
    <caption>Latest tender status updates</caption>
    <thead><tr><th scope="col">Tender ID</th><th scope="col">Title</th><th scope="col">Status</th><th scope="col">Last Updated</th></tr></thead>
    <tbody>
      <tr><td>PWD/2026/0231</td><td>NH-27 Bridge Resurfacing</td><td>Under Review</td><td>10 Jul 2026</td></tr>
      <tr><td>PWD/2026/0230</td><td>Lucknow Ring Road Maintenance</td><td>Awarded</td><td>08 Jul 2026</td></tr>
    </tbody>
  </table>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
