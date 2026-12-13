<?php
declare(strict_types=1);
$activePage = $activePage ?? '';

$renderNavContent = static function (bool $isSticky) use ($activePage, $PRODUCT_ITEMS): void {
    $navKey = $isSticky ? 'sticky' : 'original';
    $navTabIndex = $isSticky ? ' tabindex="-1"' : '';
    ?>
    <div class="container nav-container">
      <div class="navbar-header">
        <button
          type="button"
          class="open-btn"
          aria-label="Toggle navigation"
          aria-expanded="false"<?= $navTabIndex ?>
        >
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="index.php"<?= $navTabIndex ?>>
          <img src="assets/images/logo-2.png" alt="Shree Gurukrupa Metal Cast" />
          <span class="brand-wordmark">
            <strong>Shree Gurukrupa</strong>
            <small>Metal Cast</small>
          </span>
        </a>
      </div>

      <div class="nav-right-group">
        <div class="navbar-collapse collapse navbar-right navigation-holder">
          <button
            type="button"
            class="close-navbar"
            aria-label="Close navigation"
            tabindex="-1"
          >
            <i class="ti-close"></i>
          </button>

          <ul class="nav navbar-nav">
            <li<?= $activePage === 'home' ? ' class="active"' : '' ?>>
              <a href="index.php"<?= $navTabIndex ?>>Home</a>
            </li>
            <li<?= $activePage === 'about' ? ' class="active"' : '' ?>>
              <a href="about_us.php"<?= $navTabIndex ?>>About Us</a>
            </li>
            <li<?= $activePage === 'products' ? ' class="active"' : '' ?>>
              <a href="products.php"<?= $navTabIndex ?>>Products</a>
            </li>
            <li class="mobile-contact-item">
              <a href="contacts.php" class="theme-btn" tabindex="-1">Contact us</a>
            </li>
          </ul>
        </div>

        <div class="search-contact">
          <div class="header-search-area">
            <div></div>
          </div>
          <div class="contact">
            <a href="contacts.php" class="theme-btn"<?= $navTabIndex ?>>Contact us</a>
          </div>
        </div>
      </div>
      <div class="separator"></div>
    </div>
    <?php
};
?>
<header id="header" class="site-header header-style-2">
  <div class="topbar">
    <div class="topbar-marquee">
      <div class="topbar-track">
        <div class="topbar-group">
          <span class="topbar-item">
            <a href="mailto:info@shreegurukrupametal.com">
              <i class="ti ti-email" aria-hidden="true"></i>info@shreegurukrupametal.com
            </a>
          </span>
          <span class="topbar-sep" aria-hidden="true">•</span>
          <span class="topbar-item topbar-since">Since 1996</span>
          <span class="topbar-sep" aria-hidden="true">•</span>
          <span class="topbar-item">ISO 9001:2015 Certified</span>
          <span class="topbar-sep" aria-hidden="true">•</span>
          <span class="topbar-item">Precision Metal Components Manufacturer</span>
          <span class="topbar-sep" aria-hidden="true">•</span>
        </div>
        <div class="topbar-group" aria-hidden="true">
          <span class="topbar-item">
            <a href="mailto:info@shreegurukrupametal.com" tabindex="-1">
              <i class="ti ti-email" aria-hidden="true"></i>info@shreegurukrupametal.com
            </a>
          </span>
          <span class="topbar-sep">•</span>
          <span class="topbar-item topbar-since">Since 1996</span>
          <span class="topbar-sep">•</span>
          <span class="topbar-item">ISO 9001:2015 Certified</span>
          <span class="topbar-sep">•</span>
          <span class="topbar-item">Precision Metal Components Manufacturer</span>
          <span class="topbar-sep">•</span>
        </div>
      </div>
    </div>
  </div>

  <nav class="navigation navbar navbar-default original">
    <?php $renderNavContent(false); ?>
  </nav>
  <nav class="navigation navbar navbar-default sticky-header" aria-hidden="true">
    <?php $renderNavContent(true); ?>
  </nav>
</header>
