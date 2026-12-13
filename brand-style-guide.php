<?php
declare(strict_types=1);

// Development-only style guide: block non-local access so it is never exposed in production.
$remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($remoteAddr, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/page-title.php';

$pageTitle = 'Brand Style Guide V2.0 | Shree Gurukrupa Metal Cast';
$activePage = '';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
renderPageTitle('Brand Style Guide — V2.0 (Dev Only)');
?>
      <section class="section-padding bg-1">
        <div class="container">
          <div class="section-title">
            <h2>Solid Brand Colour Palette (15 Tokens)</h2>
            <div class="metal-divider" aria-hidden="true"></div>
          </div>

          <?php
          $palette = [
              ['Carbon Black', '--carbon-black', '#121416', true],
              ['Industrial Graphite', '--brand-graphite', '#202326', true],
              ['Dark Gunmetal', '--gunmetal', '#31363B', true],
              ['Titanium Steel', '--brand-steel', '#596168', true],
              ['Brushed Silver', '--brushed-silver', '#B9BEC2', false],
              ['Silver Mist', '--silver-mist', '#E2E4E6', false],
              ['Antique Brass', '--antique-brass', '#86601F', true],
              ['Premium Brass Gold', '--brand-brass', '#D6AD58', false],
              ['Polished Gold', '--polished-gold', '#E5BB68', false],
              ['Industrial Copper', '--brand-copper', '#9B4B21', true],
              ['Polished Copper', '--polished-copper', '#CE7948', false],
              ['Molten Orange', '--molten-orange', '#F28C28', false],
              ['Warm Platinum', '--platinum', '#F5F4F1', false],
              ['Pure White', '--white', '#FFFFFF', false],
              ['Light Champagne', '--champagne', '#F8E4AD', false],
          ];
          ?>
          <div class="row">
            <?php foreach ($palette as [$name, $var, $hex, $dark]): ?>
              <div class="col-md-3 col-sm-4 col-xs-6" style="margin-bottom: 20px;">
                <div style="background: var(--white); border: 1px solid var(--border-default); border-radius: var(--radius-md); overflow: hidden;">
                  <div style="height: 84px; background: var(<?= e($var) ?>); display: flex; align-items: flex-end; padding: 10px; color: <?= $dark ? '#FFFFFF' : '#202326' ?>; font-family: var(--font-technical); font-size: 12px;">
                    <?= e($hex) ?>
                  </div>
                  <div style="padding: 12px;">
                    <strong style="display: block; color: var(--text-primary); font-size: 14px;"><?= e($name) ?></strong>
                    <code style="font-family: var(--font-technical); font-size: 12px; color: var(--text-secondary);"><?= e($var) ?></code>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="section-padding">
        <div class="container">
          <div class="section-title">
            <h2>Six Realistic Metallic Finishes (M01–M06)</h2>
            <div class="metal-divider" aria-hidden="true"></div>
          </div>

          <div class="row">
            <?php
            $metals = [
                ['M01 — Premium Brushed Brass', 'brushed-brass', 'Accents, borders, active indicators'],
                ['M02 — Brushed Stainless Steel', 'brushed-steel', 'Technical graphics, dividers, icons'],
                ['M03 — Dark Industrial Gunmetal', 'brushed-gunmetal', 'Heroes, dark sections, banners'],
                ['M04 — Polished Industrial Copper', 'polished-copper', 'Enquiry highlights, secondary borders'],
                ['M05 — Glowing Molten Metal', 'molten-metal', 'Foundry/process highlights only'],
                ['M06 — Satin Platinum Metal', 'satin-platinum', 'Light panels, separators'],
            ];
            foreach ($metals as [$title, $cls, $use]):
            ?>
              <div class="col-md-4 col-sm-6" style="margin-bottom: 20px;">
                <div style="border: 1px solid var(--border-default); border-radius: var(--radius-md); overflow: hidden; background: var(--white);">
                  <div class="<?= e($cls) ?>" style="height: 110px; padding: 16px; display: flex; align-items: flex-end;">
                    <strong style="font-size: 15px;"><?= e($title) ?></strong>
                  </div>
                  <div style="padding: 12px 16px; font-size: 13px; color: var(--text-secondary);">
                    <strong>Use:</strong> <?= e($use) ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="section-padding bg-1">
        <div class="container">
          <div class="section-title">
            <h2>Sora, Manrope &amp; IBM Plex Mono + Button Hierarchy</h2>
            <div class="metal-divider" aria-hidden="true"></div>
          </div>

          <div class="row">
            <div class="col-md-6" style="margin-bottom: 24px;">
              <div style="background: var(--white); border: 1px solid var(--border-default); border-radius: var(--radius-md); padding: 24px;">
                <h1 style="margin-top: 0; font-size: 34px;">Heading 1 — Sora 700</h1>
                <h2>Heading 2 — Sora 600</h2>
                <h3>Heading 3 — Sora 600</h3>
                <p>Body text in <strong>Manrope 400/500</strong> — crafted for clear industrial B2B readability across desktop and mobile.</p>
                <p style="font-family: var(--font-technical); font-size: 14px; color: var(--antique-brass); margin-bottom: 0;">
                  SPEC: IS 319 TYPE I · TOL ±0.02MM · EST. 1996 (IBM Plex Mono)
                </p>
              </div>
            </div>

            <div class="col-md-6" style="margin-bottom: 24px;">
              <div style="background: var(--white); border: 1px solid var(--border-default); border-radius: var(--radius-md); padding: 24px; display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
                <a href="#" class="btn-brand-primary" onclick="return false;">Primary Brass</a>
                <a href="#" class="btn-brand-secondary" onclick="return false;">Secondary Graphite</a>
                <a href="#" class="btn-brand-outline" onclick="return false;">Outline Brass</a>
                <a href="#" class="btn-brand-enquiry" onclick="return false;">Enquiry Copper</a>
                <a href="#" class="btn-brand-metallic" onclick="return false;"><span class="button-label">Metallic Brass</span></a>
                <button type="button" class="btn-brand-primary" disabled>Disabled</button>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section-padding metallic-dark-section">
        <div class="container">
          <div class="section-title">
            <h2>Dark Industrial Gunmetal Section (M03)</h2>
            <div class="molten-accent-bar" aria-hidden="true"></div>
          </div>
          <p style="max-width: 680px;">
            Demonstrates high-contrast white and brushed silver typography over Dark Industrial Gunmetal with subtle surface grain.
          </p>
          <a href="#" class="btn-brand-primary" onclick="return false;">Primary Action on Dark</a>
        </div>
      </section>
<?php
require __DIR__ . '/includes/footer.php';
