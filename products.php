<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/products-data.php';
require_once __DIR__ . '/includes/page-title.php';

$pageTitle = 'Products | Shree Gurukrupa Metal Cast';
$activePage = 'products';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
renderPageTitle('Our Products');
?>
      <section class="section-padding bg-1">
        <div class="container">
          <div class="row">
            <div class="col col-xs-12">
              <div class="section-title-s3">
                <h2>All Product Categories &amp; Specifications</h2>
              </div>

              <div class="product-catalogue-list">
                <?php foreach ($PRODUCTS_PAGE_ITEMS as $item): ?>
                  <?php
                  $slug = $item['slug'];
                  $detail = $PRODUCT_DETAILS[$slug] ?? null;
                  if (!$detail) {
                      continue;
                  }
                  $imgSrc = $detail['images'][0] ?? $item['image'];
                  ?>
                  <article id="<?= e($slug) ?>" class="product-catalogue-card">
                    <h3 class="product-catalogue-title"><?= e($detail['heading']) ?></h3>
                    <div class="row">
                      <div class="col col-md-4">
                        <div class="product-catalogue-media">
                          <img src="<?= e($imgSrc) ?>" alt="<?= e($detail['heading']) ?>" />
                          <a
                            href="<?= e($imgSrc) ?>"
                            class="infra-card-zoom"
                            data-lightbox="true"
                            aria-label="Zoom <?= e($detail['heading']) ?>"
                          >
                            <i class="fa fa-search"></i>
                          </a>
                        </div>
                        <div class="product-catalogue-actions">
                          <a href="contacts.php?product=<?= urlencode($item['name']) ?>#inquiry" class="theme-btn-s2">
                            Inquire About This Product
                          </a>
                        </div>
                      </div>
                      <div class="col col-md-8">
                        <div class="product-spec-table"><?= $detail['tableHtml'] ?></div>
                      </div>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="quality" class="about-section section-padding project-section bg-1">
        <div class="container">
          <div class="row">
            <div class="col col-md-5">
              <div class="grid">
                <div class="img-holder ">
                  <a href="assets/images/iso_certificate_big.jpg" class="fancybox" data-lightbox="true" aria-label="View ISO Certificate">
                    <i class="fa fa-search"></i>
                  </a>
                  <img src="assets/images/iso_certificate.jpg" alt="Shree Gurukrupa Metal Cast ISO 9001:2015 Certificate" />
                </div>
              </div>
            </div>
            <div class="col col-md-7">
              <div class="details about-pad">
                <div class="section-title">
                  <h2>ISO 9001:2015 Certified</h2>
                </div>
                <p>
                  At Shree Gurukrupa Metal Cast, we believe that quality is not just a
                  standard; it is the foundation of every successful business
                  relationship. Established in 1996, we understand the importance of
                  accuracy, durability and consistency in metal components.
                </p>
                <p>
                  Our ISO 9001:2015 certified quality management commitment reflects our
                  focus on consistent processes, attention to product specifications,
                  dimensional accuracy and precision across every production requirement.
                </p>
                <p>
                  We maintain a strict focus on material and product quality and
                  customer-specific quality expectations, delivering dependable
                  manufacturing solutions from raw material selection to final dispatch.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="mission-vision-section">
        <div class="container">
          <div class="row">
            <div class="col col-xs-12">
              <div class="mission-vision-grids clearfix">
                <div class="grid">
                  <div class="img-holder">
                    <img src="assets/images/testing.jpg" alt="Inspection and testing of brass components" />
                  </div>
                  <h3>Inspection &amp; Testing</h3>
                  <p>
                    Our Inspection Department has a comprehensive stock of gauges,
                    micrometers, together with material testing facilities. The finished
                    products are tested on different quality parameters such as
                    dimensional accuracy, durability and strength.
                  </p>
                </div>
                <div class="grid">
                  <div class="img-holder">
                    <img src="assets/images/engineering.jpg" alt="Design engineering and CAD technical drawings" />
                  </div>
                  <h3>Design Engineering</h3>
                  <p>
                    We create drawings by using the AutoCAD Software as per customer's
                    specifications and it will be sent to production department. We are
                    also able to produce any kind of customized brass components.
                  </p>
                </div>
                <div class="grid">
                  <div class="img-holder">
                    <img src="assets/images/packaging.jpg" alt="Export-grade packaging of precision brass components" />
                  </div>
                  <h3>Packaging</h3>
                  <p>
                    Within the scope of picking each order or suborder are directed to a
                    particular packing location. The completeness of whole order can be
                    checked here optionally. Then the packing list gets printed to be
                    included into the packing and the whole order is packed and
                    dispatched.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="story-section-s2 section-padding">
        <div class="container">
          <div class="row">
            <div class="col col-md-6">
              <div class="instruments-media">
                <img src="assets/images/instruments.jpg" alt="Quality control and metrology instruments" />
              </div>
            </div>
            <div class="col col-md-6">
              <div class="right-col">
                <div class="section-title text-left">
                  <h2 class="">Quality Control Instruments</h2>
                  <p class="mar-top-20">
                    Quality is a key to our success and our QMS enable us to meet the
                    requirements of our customers.
                  </p>
                </div>
                <div class="story-list">
                  <div class="clearfix">
                    <ul>
                      <li>
                        <i class="ti-arrow-right"></i> Digital Vernier Calliper
                      </li>
                      <li>
                        <i class="ti-arrow-right"></i> Hardness Testing Machine
                      </li>
                      <li>
                        <i class="ti-arrow-right"></i> Surface Roughness Tester
                      </li>
                      <li>
                        <i class="ti-arrow-right"></i> Force Testing Machine
                      </li>
                      <li>
                        <i class="ti-arrow-right"></i> Micro Meter
                      </li>
                      <li>
                        <i class="ti-arrow-right"></i> Thickness Gauges
                      </li>
                      <li>
                        <i class="ti-arrow-right"></i> Ring &amp; Plug Gauges
                      </li>
                      <li>
                        <i class="ti-arrow-right"></i> Thread &amp; Ring Gauges
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
<?php
require __DIR__ . '/includes/footer.php';
