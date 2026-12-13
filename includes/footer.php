<?php
declare(strict_types=1);
?>
      <footer class="site-footer tpf" id="sgTearFooter">
        <svg id="tpfStage" class="tpf-stage" aria-hidden="true">
          <defs>
            <radialGradient id="tpfVignette" cx=".5" cy=".78" r=".75">
              <stop offset=".45" stop-color="#fff" stop-opacity="0" />
              <stop offset="1" stop-color="#121416" stop-opacity=".08" />
            </radialGradient>
            <linearGradient id="tpfSheen" x1="0" y1="0" x2=".35" y2="1">
              <stop offset="0" stop-color="#fff" stop-opacity=".08" />
              <stop offset=".55" stop-color="#fff" stop-opacity="0" />
              <stop offset="1" stop-color="#121416" stop-opacity=".18" />
            </linearGradient>
            <filter id="tpfShadowSheet" x="-5%" y="-5%" width="110%" height="120%">
              <feDropShadow dx="0" dy="3" stdDeviation="3.5" flood-color="#121416" flood-opacity=".32" />
            </filter>
            <filter id="tpfShadowFlap" x="-30%" y="-30%" width="160%" height="170%">
              <feDropShadow dx="-2" dy="4" stdDeviation="4" flood-color="#121416" flood-opacity=".22" />
            </filter>
            <?php for ($k = 0; $k < 6; $k++): ?>
              <linearGradient id="tpfFlapGrad<?= $k ?>" gradientUnits="userSpaceOnUse">
                <stop offset="0" stop-color="#bfc3c7" />
                <stop offset=".5" stop-color="#e7e6e2" />
                <stop offset="1" stop-color="#ffffff" />
              </linearGradient>
            <?php endfor; ?>
            <path id="tpfSheetPath" d="" />
          </defs>
          <rect class="tpf-paper" width="100%" height="100%" />
          <rect width="100%" height="100%" fill="url(#tpfVignette)" />
          <g class="tpf-sheet-g" filter="url(#tpfShadowSheet)">
            <path id="tpfRimPath" class="tpf-rim" d="" />
            <use href="#tpfSheetPath" class="tpf-sheet" />
          </g>
          <use href="#tpfSheetPath" fill="url(#tpfSheen)" />
          <g filter="url(#tpfShadowFlap)">
            <?php for ($k = 0; $k < 6; $k++): ?>
              <path id="tpfFlap<?= $k ?>" fill="url(#tpfFlapGrad<?= $k ?>)" d="" />
            <?php endfor; ?>
          </g>
        </svg>

        <!-- On the Graphite Sheet -->
        <div class="tpf-z tpf-top">
          <button type="button" class="tpf-ib tpf-up back-to-top" aria-label="Back to top" title="Back to top">
            <i class="fa fa-chevron-up" aria-hidden="true"></i>
          </button>

          <div class="tpf-mail-wrap tpf-h" style="--i: 0;">
            <button
              type="button"
              id="tpfCopyPhone"
              class="tpf-mail"
              data-copy="+91 79848 59934"
              data-toast-msg="Phone copied"
              aria-label="Copy +91 79848 59934"
              title="Copy phone number"
            >
              <i class="fa fa-phone" aria-hidden="true"></i>
              <span>+91 79848 59934</span>
              <i class="fa fa-clone" aria-hidden="true"></i>
            </button>
            <span id="tpfPhoneToast" class="tpf-toast tpf-toast-left" role="status" aria-live="polite"></span>
          </div>

          <div class="tpf-mail-wrap tpf-h" style="--i: 2;">
            <button
              type="button"
              id="tpfCopyEmail"
              class="tpf-mail"
              data-copy="info@shreegurukrupametal.com"
              data-toast-msg="Email copied"
              aria-label="Copy info@shreegurukrupametal.com"
              title="Copy email"
            >
              <span>info@shreegurukrupametal.com</span>
              <i class="fa fa-clone" aria-hidden="true"></i>
            </button>
            <span id="tpfToast" class="tpf-toast" role="status" aria-live="polite"></span>
          </div>
        </div>

        <form id="catalogueForm" class="tpf-z tpf-news tpf-h" style="--i: 3;" action="catalogue_submit.php" method="post" novalidate>
          <label for="tpfCatEmail">Ask for company catalogue</label>
          <div class="tpf-pill">
            <input
              id="tpfCatEmail"
              type="email"
              name="email"
              autocomplete="email"
              aria-label="Email address for company catalogue"
              placeholder="Enter your email address"
              required
            />
            <button type="submit" class="tpf-knob" aria-label="Request Company Catalogue">
              <i class="fa fa-arrow-right" aria-hidden="true"></i>
            </button>
          </div>
          <div id="catalogueFeedback" class="newsletter-feedback-msg" hidden></div>
        </form>

        <a href="products.php#quality" class="tpf-z tpf-status tpf-h" style="--i: 5;">
          <i class="tpf-live" aria-hidden="true"></i>
          <span>ISO 9001:2015 Certified · Custom OEM Orders</span>
        </a>

        <nav class="tpf-z tpf-col l tpf-h" style="--i: 6;" aria-label="Company links">
          <h3>Company</h3>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about_us.php">About Us</a></li>
            <li><a href="about_us.php#infrastructure">Infrastructure</a></li>
          </ul>
          <a href="products.php" class="tpf-big">Products.</a>
        </nav>

        <nav class="tpf-z tpf-col r tpf-h" style="--i: 7;" aria-label="Product links">
          <h3>Products</h3>
          <ul>
            <li><a href="products.php#brass_fasteners">Brass Fasteners</a></li>
            <li><a href="products.php#brass_fittings">Brass Fittings</a></li>
            <li><a href="products.php#brass_cnc_machined_components">CNC Machined</a></li>
          </ul>
          <a href="contacts.php#inquiry" class="tpf-big">Inquiry.</a>
        </nav>

        <!-- Company Logo on Torn Paper -->
        <div class="tpf-z tpf-pinned-logo tpf-p" style="--i: 0;">
          <img src="assets/images/logo-2.png" alt="Shree Gurukrupa Metal Cast" />
        </div>

        <!-- Printed on Platinum Paper Underneath -->
        <div class="tpf-z tpf-brand tpf-ink tpf-p" style="--i: 0;">
          <a href="index.php" class="tpf-word" aria-label="Shree Gurukrupa Metal Cast">
            <span>Shree Gurukrupa Metal Cast</span>
          </a>
        </div>

        <div class="tpf-z tpf-foot tpf-ink">
          <span class="tpf-p" style="--i: 3;">&copy; 2026 Shree Gurukrupa Metal Cast</span>
          <span class="tpf-credit tpf-p" style="--i: 4;">Crafting Quality Metal Components Since 1996</span>
        </div>
      </footer>
    </div>

    <!-- Floating WhatsApp Connect Button -->
    <a
      href="https://wa.me/917984859934?text=Hello%20Shree%20Gurukrupa%20Metal%20Cast%2C%20I%20would%20like%20to%20inquire%20about%20your%20brass%20components."
      class="sg-whatsapp-float"
      target="_blank"
      rel="noopener noreferrer"
      aria-label="Chat on WhatsApp with Shree Gurukrupa Metal Cast"
      title="Chat on WhatsApp"
    >
      <svg class="sg-whatsapp-icon" viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true">
        <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.26-1.38c1.45.79 3.08 1.21 4.78 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.82 14.08c-.25.7-1.44 1.33-2 1.42-.51.08-1.15.11-1.86-.12-.43-.14-.98-.32-1.69-.63-2.97-1.28-4.91-4.27-5.06-4.47-.15-.2-1.21-1.61-1.21-3.07 0-1.46.77-2.18 1.04-2.48.27-.3.59-.37.79-.37.2 0 .4 0 .57.01.18.01.43-.07.67.51.25.6.85 2.07.92 2.22.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.17-.31.38-.44.51-.15.15-.3.31-.13.61.17.3.77 1.27 1.65 2.06 1.14 1.01 2.1 1.33 2.4 1.48.3.15.48.13.66-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.67-.15.27.1 1.74.82 2.04.97.3.15.5.22.57.35.08.13.08.73-.17 1.43z"/>
      </svg>
      <span class="sg-whatsapp-label">WhatsApp</span>
    </a>

    <!-- Lightbox Modal -->
    <div id="lightboxModal" class="lightbox-backdrop" role="dialog" aria-modal="true" hidden>
      <div class="lightbox-dialog">
        <button type="button" id="lightboxClose" class="lightbox-close" aria-label="Close lightbox">
          &times;
        </button>
        <img id="lightboxImg" src="" alt="" />
      </div>
    </div>

    <script src="assets/js/main.js"></script>
  </body>
</html>
