<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Shree Gurukrupa Metal Cast | Metal Components Manufacturer Since 1996';
$activePage = 'home';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
      <?php $activeHero = $HERO_CATEGORIES[0]; ?>
      <section class="hero-slider hero-style-1 sg-hero-section">
        <div
          class="sg-hero-frame"
          id="sgHeroFrame"
          style="background-image: url(&quot;<?= e($activeHero['image']) ?>&quot;);"
        >
            <div class="sg-hero-overlay"></div>

            <!-- Center Headline & Context Badge -->
            <div class="sg-hero-center">
              <h1 class="sg-hero-title">
                Precision metal
                <span class="sg-hero-word-wrap">
                  <span id="sgHeroWord"><?= e($activeHero['headlineWord']) ?></span>
                </span>
              </h1>
              <p class="sg-hero-subtitle">
                Crafting quality brass, copper, stainless steel &amp; mild steel components
                since 1996. Manufactured to your drawings and technical specifications.
              </p>
              <a
                id="sgHeroBadge"
                href="<?= e($activeHero['href']) ?>"
                class="sg-hero-context-badge"
              >
                <span id="sgHeroBadgeText"><?= e($activeHero['badgeText']) ?></span>
                <i class="fa fa-arrow-right" aria-hidden="true"></i>
              </a>
            </div>

            <!-- Bottom Row: Heritage Proof & Interactive Category Dock -->
            <div class="sg-hero-bottom">
              <div class="sg-hero-proof">
                <div class="sg-hero-proof-num">1996</div>
                <div class="sg-hero-proof-desc">
                  Crafting quality metal components in Rajkot, India
                </div>
                <div class="sg-hero-proof-thumbs">
                  <img src="assets/images/brass_fasteners/1.jpg" alt="Brass Fasteners" />
                  <img src="assets/images/brass_fittings/1.jpg" alt="Brass Fittings" />
                  <img src="assets/images/brass_turned_parts/1.jpg" alt="Brass Turned Parts" />
                </div>
              </div>

              <div class="sg-hero-dock" role="tablist" aria-label="Featured product categories">
                <?php foreach ($HERO_CATEGORIES as $idx => $cat): ?>
                  <?php $isActive = $idx === 0; ?>
                  <button
                    type="button"
                    role="tab"
                    aria-selected="<?= $isActive ? 'true' : 'false' ?>"
                    class="sg-dock-item<?= $isActive ? ' is-active' : '' ?>"
                    data-hero-cat="<?= e($cat['id']) ?>"
                    data-word="<?= e($cat['headlineWord']) ?>"
                    data-badge="<?= e($cat['badgeText']) ?>"
                    data-image="<?= e($cat['image']) ?>"
                    data-href="<?= e($cat['href']) ?>"
                  >
                    <img src="<?= e($cat['image']) ?>" alt="<?= e($cat['fullTitle']) ?>" class="sg-dock-thumb" />
                    <div class="sg-dock-active-info">
                      <div class="sg-dock-title"><?= e($cat['fullTitle']) ?></div>
                      <div class="sg-dock-meta"><?= e($cat['meta']) ?></div>
                      <div class="sg-dock-submeta"><?= e($cat['subMeta']) ?></div>
                    </div>
                    <a
                      href="<?= e($cat['href']) ?>"
                      class="sg-dock-go"
                      aria-label="View <?= e($cat['fullTitle']) ?>"
                      tabindex="<?= $isActive ? '0' : '-1' ?>"
                    >
                      <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <span class="sg-dock-compact-label"><?= e($cat['label']) ?></span>
                  </button>
                <?php endforeach; ?>

                <a href="products.php" class="sg-dock-all">
                  <span class="sg-dock-all-icon"><i class="fa fa-th-large" aria-hidden="true"></i></span>
                  <strong>View all 12</strong>
                  <small>Full Catalogue</small>
                </a>
              </div>
            </div>
          </div>
      </section>

      <!-- start about-section -->
      <section class="about-section section-padding">
        <div class="container">
          <div class="row">
            <div class="col col-md-5">
              <div class="img-holder">
                <img src="assets/images/about/img-1.jpg" alt="Shree Gurukrupa Metal Cast precision brass components" />
              </div>
            </div>
            <div class="col col-md-7">
              <div class="details about-pad">
                <div class="section-title">
                  <h2>Experience That Builds Trust. Quality That Creates Value.</h2>
                  <div class="metal-divider" aria-hidden="true"></div>
                </div>
                <p>
                  Shree Gurukrupa Metal Cast is a metal components manufacturing company
                  based in Rajkot, Gujarat, India. Established and registered in 1996, we
                  have built our business around manufacturing expertise, product quality
                  and long-term customer relationships.
                </p>
                <p>
                  We specialize in manufacturing a diverse range of metal components
                  designed to serve different industrial and engineering applications,
                  including brass components, electrical components, sanitary fittings,
                  fasteners, automotive parts, precision-turned components and customized
                  metal products.
                </p>
                <div class="btns">
                  <a href="about_us.php" class="theme-btn-s2">Read More </a>
                </div>
              </div>
            </div>
          </div>

          <div class="about-highlights-grid">
            <div class="about-highlight-card">
              <img src="assets/images/about/3.png" alt="" aria-hidden="true" />
              <h3>ISO 9001:2015 Certified</h3>
              <p>
                Committed to dimensional accuracy, consistency and quality
                management across every production requirement.
              </p>
            </div>
            <div class="about-highlight-card">
              <img src="assets/images/about/4.png" alt="" aria-hidden="true" />
              <h3>Customized Solutions</h3>
              <p>
                Manufacturing according to customer drawings, samples and technical
                specifications for long-term partnerships.
              </p>
            </div>
            <div class="about-highlight-card">
              <img src="assets/images/about/1.png" alt="" aria-hidden="true" />
              <h3>Experience Since 1996</h3>
              <p>
                Decades of hands-on experience in metal component manufacturing in
                Rajkot, Gujarat.
              </p>
            </div>
            <div class="about-highlight-card">
              <img src="assets/images/about/3.png" alt="" aria-hidden="true" />
              <h3>Customer Commitment</h3>
              <p>
                Focused on dependable service, clear communication, and long-term
                business relationships.
              </p>
            </div>
          </div>
      </section>

      <!-- start fun-fact-section -->
      <section class="fun-fact-section section-padding fun-fact-bg layer-black">
        <div class="container">
          <div class="row">
            <div class="col col-xs-12">
              <h2 class="color-w">Crafting Quality Metal Components Since 1996.</h2>
              <div class="fun-fact-grids clearfix">
                <div class="grid">
                  <div class="info">
                    <h3 class="color-w">
                      <span class="odometer odometer-auto-theme" data-count="1996">1996</span>
                    </h3>
                    <p class="color-w">Established Since</p>
                  </div>
                </div>
                <div class="grid">
                  <div class="info">
                    <h3 class="color-w">
                      <span class="odometer odometer-auto-theme" data-count="30">30</span>+
                    </h3>
                    <p class="color-w">Years of Experience</p>
                  </div>
                </div>
                <div class="grid">
                  <div class="info">
                    <h3 class="color-w">
                      <span class="odometer odometer-auto-theme" data-count="12">12</span>+
                    </h3>
                    <p class="color-w">Product Categories</p>
                  </div>
                </div>
                <div class="grid">
                  <div class="info">
                    <h3 class="color-w">
                      <span class="odometer odometer-auto-theme" data-count="100">100</span>%
                    </h3>
                    <p class="color-w">Quality Commitment</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
      </section>

      <!-- start product range section -->
      <?php
      $panelDescriptions = [
          'brass_fasteners' => 'Castle, slotted, hex, flange, and custom brass nuts, bolts, washers, and industrial fasteners from M2 upwards.',
          'brass_sanitary_parts' => 'Forged, cast, and machined brass tees, elbows, unions, stop plugs, and sanitary pipe fittings.',
          'brass_electrical_parts' => 'Precision electrical terminals, sockets, neutral links, switchgear accessories, and terminal blocks.',
          'brass_battery_terminals' => 'High-conductivity brass battery terminals and connectors with natural, nickel, or tin plating.',
          'brass_fittings' => 'Compression, flare, hydraulic, pneumatic, LPG, and double ferrule brass fittings.',
          'brass_turned_parts' => 'Tight-tolerance precision turned brass components for automotive, electrical, and industrial assemblies.',
      ];
      $firstPanel = $HOME_PRODUCT_CAROUSEL[0];
      $firstPanelImg = $firstPanel['homeImage'] ?? $firstPanel['image'];
      $firstPanelDesc = $panelDescriptions[$firstPanel['slug']] ?? '';
      ?>
      <section class="about-section section-padding sg-panel-section" id="productRange">
        <div class="container">
          <div class="sg-panel-grid">
            <div class="sg-panel-left">
              <div class="section-title">
                <h2>Product Range<span class="sg-hero-dot">.</span></h2>
              </div>
              <p class="sg-panel-intro">
                Precision brass, copper, stainless steel, and mild steel components
                manufactured to international standards and customer drawings.
              </p>

              <ul class="sg-panel-list" role="tablist" aria-label="Product range categories">
                <?php foreach ($HOME_PRODUCT_CAROUSEL as $idx => $item): ?>
                  <?php
                  $isActive = $idx === 0;
                  $img = $item['homeImage'] ?? $item['image'];
                  $desc = $panelDescriptions[$item['slug']] ?? '';
                  ?>
                  <li class="sg-panel-item<?= $isActive ? ' is-active' : '' ?>">
                    <button
                      type="button"
                      role="tab"
                      aria-selected="<?= $isActive ? 'true' : 'false' ?>"
                      class="sg-panel-trigger"
                      data-panel-index="<?= $idx ?>"
                      data-panel-title="<?= e($item['name']) ?>"
                      data-panel-desc="<?= e($desc) ?>"
                      data-panel-img="<?= e($img) ?>"
                      data-panel-href="<?= e($item['href']) ?>"
                    >
                      <span class="sg-panel-num"><?= $idx + 1 ?></span>
                      <span class="sg-panel-label"><?= e($item['name']) ?></span>
                    </button>

                    <div class="sg-panel-mobile-card">
                      <div class="sg-panel-card">
                        <div class="sg-panel-media">
                          <img src="<?= e($img) ?>" alt="<?= e($item['name']) ?>" />
                        </div>
                        <div class="sg-panel-caption">
                          <p><?= e($desc) ?></p>
                          <a href="<?= e($item['href']) ?>" class="sg-panel-link">
                            View Specifications <i class="fa fa-arrow-right" aria-hidden="true"></i>
                          </a>
                        </div>
                      </div>
                    </div>
                  </li>
                <?php endforeach; ?>
              </ul>

              <div class="mt-24">
                <a href="products.php" class="theme-btn-s2">View All 12 Products</a>
              </div>
            </div>

            <div class="sg-panel-right">
              <div class="sg-panel-card">
                <div class="sg-panel-media">
                  <img
                    id="sgPanelImg"
                    src="<?= e($firstPanelImg) ?>"
                    alt="<?= e($firstPanel['name']) ?>"
                  />
                </div>
                <div class="sg-panel-caption">
                  <h3 id="sgPanelTitle"><?= e($firstPanel['name']) ?></h3>
                  <p id="sgPanelDesc"><?= e($firstPanelDesc) ?></p>
                  <a id="sgPanelLink" href="<?= e($firstPanel['href']) ?>" class="sg-panel-link">
                    View Specifications <i class="fa fa-arrow-right" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
      </section>

      <!-- start story-section -->
      <section class="story-section metallic-dark-section section-padding">
        <div class="container">
          <div class="row">
            <div class="col col-md-6">
              <div class="img-holder">
                <img src="assets/images/infra.jpg" alt="Shree Gurukrupa Metal Cast manufacturing facility" />
                <div class="video-holder"> </div>
              </div>
            </div>
            <div class="col col-md-6">
              <div class="details">
                <div class="section-title">
                  <h2>Comprehensive Metal Component Manufacturing</h2>
                  <div class="molten-accent-bar" aria-hidden="true"></div>
                </div>
                <p>
                  Established in 1996 in Rajkot, Gujarat, Shree Gurukrupa Metal Cast
                  combines decades of manufacturing experience with precision machining,
                  forging, and quality control capabilities. From CNC-turned and
                  precision-machined parts to brass electrical, sanitary, automotive,
                  fasteners, and customized components made to customer drawings and
                  samples, we deliver dependable manufacturing solutions built on lasting
                  business relationships.
                </p>
                <div class="btns">
                  <a href="about_us.php#infrastructure" class="theme-btn-s2">Read More</a>
                </div>
              </div>
            </div>
          </div>
      </section>
<?php
require __DIR__ . '/includes/footer.php';
