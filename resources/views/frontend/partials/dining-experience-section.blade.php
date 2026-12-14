<div class="exp-page-root" id="exp-page-root">
  <!-- Pinned Full-Screen Real-Photo + Animated Cutout Scroll Storytelling Cinema -->
  <section class="exp-cinema-section" id="exp-cinema-section" data-step="0" data-substep="0a">
    <div class="exp-cinema-viewport">

      <!-- Minimal Floating Top HUD: Live Progress Rail + Auto-Play Controls (No Chapter Text Bar) -->
      <div class="exp-hud-top">
        <div class="exp-progress-rail">
          <div class="exp-progress-fill" id="exp-progress-fill"></div>
        </div>
        <div class="exp-hud-brand-row">
          <div class="exp-hud-badge">
            <span class="exp-live-dot"></span>
            <span>REAL-TIME DINING EXPERIENCE</span>
          </div>
          <div class="exp-hud-actions">
            <button type="button" class="exp-autoplay-btn" id="exp-autoplay-btn">
              <i class="bi bi-play-fill"></i>
              <span>Auto-Play Story</span>
            </button>
            <button type="button" class="exp-reset-btn" id="exp-reset-btn" title="Restart Story">
              <i class="bi bi-arrow-counterclockwise"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Locked 16:9 Cinema Frame (Guarantees 100% Exact Fit & Cutout Alignment on All Screens) -->
      <div class="exp-stage-canvas-wrap" id="exp-stage-wrap">
        <div class="exp-cinema-frame">
          <div class="exp-photo-stage" id="exp-photo-stage">
          <!-- Step 01A-B: Outside Restaurant (Doors Closed -> Doors Open) -->
          <div class="exp-photo-layer is-active" data-photo-key="0a">
            <img src="{{ asset('assets/images/experience/frontview1.webp') }}" alt="Restaurant front exterior">
          </div>
          <div class="exp-photo-layer" data-photo-key="0b">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('door open.png')) }}" alt="Restaurant doors swinging open">
          </div>
          <!-- Step 01C: Stepping Inside Through Open Entrance -->
          <div class="exp-photo-layer" data-photo-key="0c">
            <img src="{{ asset('assets/images/experience/inside.webp') }}" alt="Customer stepping inside restaurant entrance">
          </div>
          <!-- Step 01D: Looking Around Dining Room for Open Table -->
          <div class="exp-photo-layer" data-photo-key="0d">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('see inside.png')) }}" alt="Customer smiling and looking around dining room">
          </div>
          <!-- Step 01E-F: Open Table -> Chair Pulled Out -->
          <div class="exp-photo-layer" data-photo-key="0e">
            <img src="{{ asset('assets/images/experience/table.webp') }}" alt="Dining table ready for guest">
          </div>
          <div class="exp-photo-layer" data-photo-key="0f">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('chair move.png')) }}" alt="Dining chair pulled out at table">
          </div>
          <!-- Step 01G: Customer Seated Comfortably at Table -->
          <div class="exp-photo-layer" data-photo-key="0g">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('table sit.png')) }}" alt="Customer seated at table holding phone with QR stand">
          </div>
          <!-- Step 02A: Zoom Toward Table QR Stand -->
          <div class="exp-photo-layer" data-photo-key="1a">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('table sit.png')) }}" alt="Customer aiming phone at Scan to Order QR stand">
          </div>
          <!-- Step 02B / 03 / 04: Soft Dining Backdrop behind QR Scan & Real Geni Menu iPhone -->
          <div class="exp-photo-layer is-soft-bg" data-photo-key="1b">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('table sit.png')) }}" alt="Restaurant dining ambiance backdrop">
          </div>
          <div class="exp-photo-layer is-soft-bg" data-photo-key="2">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('table sit.png')) }}" alt="Customer browsing Geni Menu digital menu at table">
          </div>
          <div class="exp-photo-layer is-soft-bg" data-photo-key="3">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('table sit.png')) }}" alt="Guest selecting items and placing order on Geni Menu">
          </div>
          <!-- Step 05: Kitchen KOT Flow (KOT Arrives -> Chef Checks KOT -> Preparing Badam Milk) -->
          <div class="exp-photo-layer" data-photo-key="4a">
            <img src="{{ asset('assets/images/experience/kot.webp') }}" alt="All Kitchen KOT screen showing KOT #143 Badam Milk in kitchen">
          </div>
          <div class="exp-photo-layer" data-photo-key="4b">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('kot see.png')) }}" alt="Chef inspecting KOT #143 on All Kitchen KOT display">
          </div>
          <div class="exp-photo-layer" data-photo-key="4c">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('ready food.png')) }}" alt="Chef preparing saffron Badam Milk for KOT #143">
          </div>
          <!-- Step 06: Food Is Served Flow (Give to Waiter -> Served at Table -> Customer Tastes) -->
          <div class="exp-photo-layer" data-photo-key="5a">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('give food to vaiter.png')) }}" alt="Chef handing ready Badam Milk KOT #143 to waiter">
          </div>
          <div class="exp-photo-layer" data-photo-key="5b">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('food served.png')) }}" alt="Waiter serving Badam Milk to seated customer at Table 04">
          </div>
          <div class="exp-photo-layer" data-photo-key="5c">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('food tasted.png')) }}" alt="Customer tasting Badam Milk and giving approval sign">
          </div>
          <!-- Step 07: Pay & Enjoy Flow (Approaching Counter -> Payment Successful ₹240.00) -->
          <div class="exp-photo-layer" data-photo-key="6a">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('counter going.png')) }}" alt="Customer walking to Geni POS billing counter">
          </div>
          <div class="exp-photo-layer" data-photo-key="6b">
            <img src="{{ asset('assets/images/experience/' . rawurlencode('payment successful usd.png')) }}" alt="Payment Successful $4.00 confirmation at counter">
          </div>

          <!-- Layered Close-Up Cutouts (Animated on Scroll!) -->
          <div class="exp-actors-layer" id="exp-actors-layer">
            <!-- Close-up QR Scanning Cutout (Step 02B) -->
            <div class="exp-actor-wrap exp-actor-scanning" id="exp-actor-scanning">
              <img src="{{ asset('assets/images/experience/scanning.webp') }}" alt="Smartphone scanning QR stand">
            </div>
          </div>

          <!-- Real Geni Menu Interactive iPhone Screen Showcase (Steps 03 & 04) -->
          <div class="exp-real-phone-stage" id="exp-real-phone-stage" aria-hidden="true">
            <div class="exp-real-phone-pill" id="exp-real-phone-pill">
              <span class="dot"></span>
              <span id="exp-real-phone-label">BROWSING GENI MENU</span>
            </div>
            <div class="exp-real-phone-tilt" id="exp-real-phone-tilt">
              <img src="{{ asset('assets/images/experience/phone-cutout-1.webp') }}" alt="Geni Menu home categories" class="exp-rphone-img is-active" data-rphone="2a">
              <img src="{{ asset('assets/images/experience/phone-cutout-2.webp') }}" alt="Scrolling Geni Menu hot beverages" class="exp-rphone-img" data-rphone="2b">
              <img src="{{ asset('assets/images/experience/phone-cutout-3.webp') }}" alt="Selecting Hot Chocolate and adding to cart" class="exp-rphone-img" data-rphone="3a">
              <img src="{{ asset('assets/images/experience/phone-cutout-4.webp') }}" alt="Reviewing order summary and tapping Place Order" class="exp-rphone-img" data-rphone="3b">
              <img src="{{ asset('assets/images/experience/phone-cutout-5.webp') }}" alt="Order Placed confirmation screen" class="exp-rphone-img" data-rphone="3c">
            </div>
          </div>

          <!-- Cinematic Lighting Vignette & Warm Amber Scrim -->
          <div class="exp-photo-scrim"></div>
          <div class="exp-ambient-bokeh" aria-hidden="true">
            <span class="bokeh b1"></span>
            <span class="bokeh b2"></span>
            <span class="bokeh b3"></span>
          </div>
        </div>

        <!-- Step 01A / 01E: Welcome & Seated Toast -->
        <div class="exp-welcome-toast" id="exp-welcome-toast">
          <div class="exp-wt-icon"><i class="bi bi-door-open-fill"></i></div>
          <div>
            <span class="exp-wt-sub" id="exp-wt-sub">ENTRANCE • WELCOME</span>
            <strong id="exp-wt-msg">&ldquo;Welcome to Geni Menu! Step right inside.&rdquo;</strong>
          </div>
        </div>

        <!-- Step 01C: Real-Time Table Search Radar HUD -->
        <div class="exp-table-finder-hud" id="exp-table-finder-hud">
          <div class="exp-tf-header">
            <span class="exp-tf-radar-dot"></span>
            <span>LIVE TABLE SEARCH</span>
            <span class="exp-tf-scanning" id="exp-tf-status">Scanning Floor...</span>
          </div>
          <div class="exp-tf-grid">
            <div class="exp-tf-cell is-busy"><strong>T-01</strong><span>Occupied</span></div>
            <div class="exp-tf-cell is-busy"><strong>T-02</strong><span>Occupied</span></div>
            <div class="exp-tf-cell is-reserved"><strong>T-03</strong><span>Reserved</span></div>
            <div class="exp-tf-cell is-open" id="exp-tf-t04"><strong>T-04</strong><span>Available &#10003;</span></div>
          </div>
          <div class="exp-tf-footer" id="exp-tf-footer">
            <i class="bi bi-geo-alt-fill"></i>
            <span>Guiding guest to open center Table 04</span>
          </div>
        </div>

        <!-- Step 02: Animated QR Scanner Reticle & Laser Sweep -->
        <div class="exp-qr-scanner-hud" id="exp-qr-scanner-hud" aria-hidden="true">
          <div class="exp-qr-frame">
            <span class="qcorner tl"></span>
            <span class="qcorner tr"></span>
            <span class="qcorner bl"></span>
            <span class="qcorner br"></span>
            <div class="exp-qr-beam"></div>
            <span class="exp-qr-tag">GENI QR DETECTED • TABLE 04</span>
          </div>
        </div>
        <div class="exp-qr-lock-badge" id="exp-qr-lock-badge" aria-hidden="true">
          <span class="qr-pulse-dot"></span>
          <span>QR LOCKED • OPENING GENI MENU &rarr;</span>
        </div>

        <!-- Step 03: Floating Gourmet Menu Highlights (Synced with Real Phone Menu) -->
        <div class="exp-stage-cards-overlay" id="exp-menu-cards-overlay">
          <div class="exp-mini-food-card card-1">
            <img src="{{ asset('assets/images/paneer-tikka-sizzler.webp') }}" alt="Badam Milk">
            <div>
              <span class="offer-tag">HOT BEVERAGE</span>
              <strong>Badam Milk</strong>
              <small>Almond-flavored hot milk • 4 mins</small>
              <span>$4.00</span>
            </div>
          </div>
          <div class="exp-mini-food-card card-2">
            <img src="{{ asset('assets/images/cinnamon-swirl-latte.webp') }}" alt="Hot Chocolate">
            <div>
              <span class="offer-tag">POPULAR PICK</span>
              <strong>Hot Chocolate</strong>
              <small>Rich cocoa milk drink • 4 mins</small>
              <span>$5.00</span>
            </div>
          </div>
          <div class="exp-mini-food-card card-3">
            <img src="{{ asset('assets/images/thumb-masala-dosa.jpg') }}" alt="Filter Coffee & Masala Tea">
            <div>
              <span class="offer-tag">SOUTH INDIAN</span>
              <strong>Filter Coffee &amp; Chai</strong>
              <small>Strong brew • 3-5 mins prep</small>
              <span>$2.00</span>
            </div>
          </div>
        </div>

        <!-- Step 04: Left-Side Animated Cart & Order Confirmation Widget -->
        <div class="exp-animated-cart-hud" id="exp-animated-cart-hud" aria-hidden="true">
          <div class="exp-ac-top">
            <span class="exp-ac-badge"><i class="bi bi-bag-check-fill"></i> LIVE ORDER CART</span>
            <span class="exp-ac-qty-pill" id="exp-ac-qty-pill">1 ITEM</span>
          </div>
          <div class="exp-ac-item-row">
            <div class="exp-ac-thumb"><i class="bi bi-cup-hot-fill"></i></div>
            <div>
              <strong id="exp-ac-dish">Badam Milk (Regular)</strong>
              <small id="exp-ac-custom">+ Extra Saffron &bull; Note Added</small>
            </div>
            <span class="exp-ac-price" id="exp-ac-price">$4.00</span>
          </div>
          <div class="exp-ac-steps">
            <div class="exp-ac-step" data-ac="3a"><i class="bi bi-plus-circle-fill"></i> Added to Cart</div>
            <div class="exp-ac-step" data-ac="3b"><i class="bi bi-sliders"></i> Customized &amp; Reviewed</div>
            <div class="exp-ac-step" data-ac="3c"><i class="bi bi-check-circle-fill"></i> Order Placed!</div>
          </div>
          <div class="exp-ac-confirm-bar" id="exp-ac-confirm-bar">
            <i class="bi bi-lightning-charge-fill"></i>
            <span id="exp-ac-confirm-txt">Tapping Place Order ($4.00)...</span>
          </div>
        </div>

        <!-- Step 04 -> 05: Flying Order Ticket Transition (Mobile -> Kitchen KDS) -->
        <div class="exp-flying-kot" id="exp-flying-kot" aria-hidden="true">
          <i class="bi bi-receipt-cutoff"></i>
          <span>KOT #143 • ORD/198 &rarr; KITCHEN KDS</span>
        </div>

        <!-- Step 05: Compact Live Kitchen Dashboard Mini-Panel -->
        <div class="exp-stage-status-pill exp-kds-pill-hud" id="exp-kds-status-hud">
          <div class="exp-kds-mini-top">
            <span class="exp-kds-dot"></span>
            <small id="exp-kds-sub">KOT #143 • IN KITCHEN</small>
            <span class="exp-kds-pill" id="exp-kds-timer">00:12</span>
          </div>
          <strong id="exp-kds-headline">1&times; Badam Milk &bull; Synced to Kitchen TV</strong>
          <div class="exp-mini-progress-stages" id="exp-kds-mini-stages">
            <span class="is-done" data-kstage="0">Received</span>
            <span class="is-active" data-kstage="1">Chef Review</span>
            <span data-kstage="2">Preparing</span>
          </div>
        </div>

        <!-- Step 06: Dish Reveal + Serving Status Card with Steam Glow -->
        <div class="exp-stage-status-pill exp-served-pill-hud" id="exp-served-status-hud">
          <div class="exp-served-icon-wrap">
            <div class="exp-steam-lines" aria-hidden="true"><span></span><span></span><span></span></div>
            <div class="exp-wt-icon"><i class="bi bi-cup-hot-fill"></i></div>
          </div>
          <div class="exp-served-body">
            <small id="exp-served-sub">FOOD IS READY &bull; KOT #143</small>
            <strong id="exp-served-headline">Chef hands tray to smiling waiter</strong>
            <div class="exp-mini-progress-stages" id="exp-served-mini-stages">
              <span class="is-active" data-sstage="0">Tray Picked</span>
              <span data-sstage="1">Served Table 04</span>
              <span data-sstage="2">Loved &#128076;</span>
            </div>
          </div>
        </div>

        <!-- Step 07: Animated Payment Success Card + Celebration Sparkles -->
        <div class="exp-pay-confetti" id="exp-pay-confetti" aria-hidden="true">
          <span class="sp s1"></span><span class="sp s2"></span><span class="sp s3"></span>
          <span class="sp s4"></span><span class="sp s5"></span><span class="sp s6"></span>
        </div>
        <div class="exp-pos-sync-toast" id="exp-pos-sync-toast">
          <div class="exp-pay-check-ring" id="exp-pay-check-ring">
            <img src="{{ asset('assets/images/experience/phone-cutout-5.webp') }}" alt="Geni Pay Confirmation">
            <span class="exp-pay-ripple"></span>
          </div>
          <div>
            <span class="pos-ok" id="exp-pay-sub"><i class="bi bi-check-circle-fill"></i> GENI POS COUNTER</span>
            <strong id="exp-pay-headline">Table 04 &bull; Preparing Final Bill</strong>
            <small id="exp-pay-detail">Digital receipt &amp; sales report syncing</small>
          </div>
        </div>

        <!-- 3D Rotating Interactive Phone Mockup -->
        <div class="exp-phone-3d-stage" id="exp-phone-3d-stage">
          <div class="exp-floating-phone" id="exp-floating-phone">
            <div class="exp-phone-notch"></div>
            <div class="exp-phone-screen">
              <!-- Screen: QR Scan (Step 02) -->
              <div class="exp-pscreen is-active" data-pscreen="qr">
                <div class="exp-ptop"><span>GENI QR SCAN</span><span>Table 04</span></div>
                <div class="exp-pqr-box">
                  <i class="bi bi-qr-code-scan"></i>
                  <div class="exp-pqr-laser"></div>
                </div>
                <div class="exp-pbadge"><i class="bi bi-unlock-fill"></i> Digital Menu Unlocked!</div>
              </div>

              <!-- Screen: Interactive Digital Menu (Step 03) -->
              <div class="exp-pscreen" data-pscreen="menu">
                <div class="exp-ptop"><span>GENI MENU</span><span>Table 04</span></div>
                <div class="exp-pcat-row" id="exp-menu-cats">
                  <button type="button" class="active" data-cat="all">All</button>
                  <button type="button" data-cat="specials">Specials</button>
                  <button type="button" data-cat="drinks">Drinks</button>
                </div>
                <div class="exp-pmenu-scroll" id="exp-pmenu-list">
                  <div class="exp-pmenu-card" data-cat="specials">
                    <img src="{{ asset('assets/images/paneer-tikka-sizzler.webp') }}" alt="Paneer Tikka Sizzler">
                    <div><strong>Paneer Sizzler</strong><small>Chef Special</small><span>&#8377;340</span></div>
                    <button type="button" class="exp-add-dish-btn" data-name="Paneer Sizzler" data-price="340">+ Add</button>
                  </div>
                  <div class="exp-pmenu-card" data-cat="specials">
                    <img src="{{ asset('assets/images/thumb-masala-dosa.jpg') }}" alt="Ghee Roast Dosa">
                    <div><strong>Ghee Roast Dosa</strong><small>Crispy golden</small><span>&#8377;180</span></div>
                    <button type="button" class="exp-add-dish-btn" data-name="Ghee Roast Dosa" data-price="180">+ Add</button>
                  </div>
                  <div class="exp-pmenu-card" data-cat="drinks">
                    <img src="{{ asset('assets/images/cinnamon-swirl-latte.webp') }}" alt="Cinnamon Latte">
                    <div><strong>Cinnamon Latte</strong><small>20% Combo</small><span>&#8377;210</span></div>
                    <button type="button" class="exp-add-dish-btn" data-name="Cinnamon Latte" data-price="210">+ Add</button>
                  </div>
                </div>
                <div class="exp-pbadge" id="exp-menu-cart-hint">Tap + Add or scroll to order &rarr;</div>
              </div>

              <!-- Screen: Interactive Animated Cart & Place Order (Step 04) -->
              <div class="exp-pscreen" data-pscreen="cart">
                <div class="exp-ptop"><span>YOUR CART</span><span id="exp-cart-count">3 Items</span></div>
                <div class="exp-pcart-list" id="exp-pcart-list">
                  <div class="exp-pcart-item">
                    <div><strong>Paneer Sizzler</strong><small>+ Extra Mint Dip • Med Spice</small></div>
                    <div class="exp-qty-stepper">
                      <button type="button" class="exp-qty-btn" data-delta="-1" data-idx="0">&minus;</button>
                      <span class="exp-qty-val">1</span>
                      <button type="button" class="exp-qty-btn" data-delta="1" data-idx="0">+</button>
                    </div>
                  </div>
                  <div class="exp-pcart-item">
                    <div><strong>Ghee Roast Dosa</strong><small>Extra Coconut Chutney</small></div>
                    <div class="exp-qty-stepper">
                      <button type="button" class="exp-qty-btn" data-delta="-1" data-idx="1">&minus;</button>
                      <span class="exp-qty-val">1</span>
                      <button type="button" class="exp-qty-btn" data-delta="1" data-idx="1">+</button>
                    </div>
                  </div>
                  <div class="exp-pcart-item">
                    <div><strong>Cinnamon Latte</strong><small>Oat Milk • Less Sugar</small></div>
                    <div class="exp-qty-stepper">
                      <button type="button" class="exp-qty-btn" data-delta="-1" data-idx="2">&minus;</button>
                      <span class="exp-qty-val">2</span>
                      <button type="button" class="exp-qty-btn" data-delta="1" data-idx="2">+</button>
                    </div>
                  </div>
                </div>
                <div class="exp-pcart-total"><span>Total (incl. GST)</span><strong id="exp-cart-total">&#8377;840</strong></div>
                <button type="button" class="exp-porder-btn is-confirmed" id="exp-place-order-btn">
                  <i class="bi bi-check-circle-fill"></i>
                  <span>Order #104 Confirmed!</span>
                </button>
              </div>

              <!-- Screen: Pay & Enjoy (Step 07) -->
              <div class="exp-pscreen" data-pscreen="pay">
                <div class="exp-ptop"><span>BILL &amp; PAY</span><span>UPI / Card</span></div>
                <div class="exp-ppaid-box">
                  <div class="exp-ppaid-circle"><i class="bi bi-check-lg"></i></div>
                  <h4 id="exp-paid-amount">$11.00 Paid!</h4>
                  <p>POS Billed &amp; Digital Receipt Sent</p>
                  <div class="exp-pay-methods">
                    <span>GPay</span><span>Apple Pay</span><span>UPI</span><span>Card</span>
                  </div>
                  <span class="exp-pbadge">Thank You for Dining &#9733;</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        </div>
      </div>

      <!-- Bottom HUD: Story Narrative Card + Scroll Cue + Final CTA -->
      <div class="exp-hud-bottom">
        <div class="exp-story-card" id="exp-story-card">
          <div class="exp-story-step-tag" id="exp-story-tag">01 / 07 • WALK INTO THE RESTAURANT</div>
          <h2 class="exp-story-title" id="exp-story-title">Approaching the Restaurant</h2>
          <p class="exp-story-desc" id="exp-story-desc">
            A customer walks toward the warm, glowing restaurant entrance as the glass doors swing open to welcome him.
          </p>
        </div>

        <div class="exp-scroll-cue" id="exp-scroll-cue">
          <div class="exp-mouse-icon"><span></span></div>
          <span>Scroll Down to Walk In</span>
        </div>

        <div class="exp-final-cta-card" id="exp-final-cta-card">
          <div class="exp-cta-badge">EXPERIENCE COMPLETE</div>
          <h3>Bring This Real-Time Dining Flow to Your Restaurant</h3>
          <div class="exp-cta-btns">
            <a href="{{ route('restaurant_signup') }}" target="_blank" rel="noopener noreferrer" class="exp-btn-gold">Start Free Trial &rarr;</a>
            <a href="{{ route('enquiry') }}" class="exp-btn-outline">Book a Demo</a>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>
