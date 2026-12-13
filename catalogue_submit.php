<?php
declare(strict_types=1);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: index.php');
    exit;
}

$email = trim((string) ($_POST['email'] ?? ''));
$isValid = (bool) filter_var($email, FILTER_VALIDATE_EMAIL);

$ok = $isValid;
$message = $isValid
    ? 'Thank you! Your catalogue request has been noted.'
    : 'Please enter a valid email address.';

$accept = (string) ($_SERVER['HTTP_ACCEPT'] ?? '');
$xhr = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));

if (str_contains($accept, 'application/json') || $xhr === 'xmlhttprequest') {
    header('Content-Type: application/json; charset=utf-8');
    if (!$ok) {
        http_response_code(422);
    }
    echo json_encode([
        'ok' => $ok,
        'message' => $message,
    ]);
    exit;
}

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/page-title.php';

$pageTitle = 'Catalogue Request | Shree Gurukrupa Metal Cast';
$activePage = '';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
renderPageTitle('Company Catalogue');
?>
      <section class="about-section section-padding">
        <div class="container">
          <div class="row">
            <div class="col col-md-8 col-md-offset-2 text-center">
              <div class="form-feedback-msg <?= $ok ? 'success' : 'error' ?>">
                <?= e($message) ?>
              </div>
              <div class="btns mt-24">
                <a href="index.php" class="theme-btn-s2">Back to Home</a>
              </div>
            </div>
          </div>
        </div>
      </section>
<?php
require __DIR__ . '/includes/footer.php';
