<?php
/* ══════════════════════════════════════════════
   ✦  CONFIGURATION — edit only this section  ✦
══════════════════════════════════════════════ */
$babyName = "Your Baby's Name";   // ← Name of the child to be baptised
/* ══════════════════════════════════════════════ */
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title><?= htmlspecialchars($babyName) ?>'s Christening</title>
   <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,700;1,400;1,500&family=DM+Sans:wght@200;300;400&display=swap" rel="stylesheet" />
   <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
   <link rel="stylesheet" href="assets/css/app.css">

   <!-- Pass the baby name to JavaScript -->
   <script>
      const BABY_NAME = <?= json_encode($babyName) ?>;
   </script>
</head>

<body>

   <div id="chapter-label"></div>

   <div id="deck">

      <!-- 1. LOGIN -->
      <div class="slide active" id="s-login" data-chapter="">
         <div class="login-box">
            <div class="login-icon">✦</div>
            <div class="login-title"><?= htmlspecialchars($babyName) ?></div>
            <div class="login-sub">Christening · 2026</div>

            <label>First Name</label>
            <input type="text" id="inp-first" placeholder="Maria" autocomplete="given-name" />

            <label>Last Name</label>
            <input type="text" id="inp-last" placeholder="Santos" autocomplete="family-name" />

            <div class="login-code-divider"></div>

            <label>Invitation Code</label>
            <input type="text" id="inp-code" placeholder="0000" autocomplete="off" maxlength="4" inputmode="numeric" pattern="[0-9]*" />

            <button class="btn-enter" onclick="handleLogin()">Enter</button>
            <p class="err" id="err-msg"></p>
         </div>
      </div>

      <!-- 2. WELCOME -->
      <div class="slide" id="s-welcome" data-chapter="Welcome">
         <div class="slide-bg"></div>
         <div class="slide-content">
            <p class="eyebrow">You are invited</p>
            <h1 class="h-display xl" id="welcome-heading">Welcome,<br><span class="em-blue">dear friend.</span></h1>
            <div class="divider"></div>
            <p class="body-text" id="welcome-body">
               You have been chosen to be part of something truly sacred —
               a morning of grace, new beginnings, and love that will last a lifetime.
               We are so glad you are here.
            </p>
         </div>
      </div>

      <!-- 3. THE STORY -->
      <div class="slide" id="s-story" data-chapter="A Sacred Beginning">
         <div class="slide-bg"></div>
         <div class="slide-content">
            <p class="eyebrow">Chapter I</p>
            <h2 class="h-display lg">A New Light<br>Enters the World</h2>
            <div class="divider"></div>
            <p class="body-text">
               Our precious little one, <em><?= htmlspecialchars($babyName) ?></em>, is about to take his first
               and most sacred step of faith — Holy Baptism.
            </p>
            <p class="body-text d2">
               Through water and the Holy Spirit, he will be cleansed, reborn,
               and welcomed into God's eternal family. A candle will be lit.
               A name will be spoken. A soul sealed in love — forever.
            </p>
            <p class="body-text d3" style="color:var(--gold-lt);font-family:'Playfair Display',serif;font-style:italic;">
               And you are here to witness it all.
            </p>
         </div>
      </div>

      <!-- 4. VENUE & TIME -->
      <div class="slide" id="s-venue" data-chapter="The Celebration">
         <div class="slide-bg"></div>
         <div class="slide-content">
            <p class="eyebrow">Mark your calendar</p>
            <h2 class="h-display lg">Join Us on<br><em class="em-blue">This Blessed Day</em></h2>
            <div class="divider"></div>
            <p class="body-text">
               After the ceremony, gather with us to celebrate, feast, and fill
               the room with laughter in honor of <em><?= htmlspecialchars($babyName) ?>.</em>
            </p>

            <div class="venue-grid">
               <div class="vc">
                  <div class="vc-label">📅 Date</div>
                  <div class="vc-val">Sunday</div>
                  <div class="vc-sub">August 10, 2025</div>
               </div>
               <div class="vc">
                  <div class="vc-label">🕙 Time</div>
                  <div class="vc-val">10:00 AM</div>
                  <div class="vc-sub">Mass · Reception at 12:00 NN</div>
               </div>
               <div class="vc full">
                  <div class="vc-label">⛪ Church</div>
                  <div class="vc-val">St. Anthony de Padua Parish</div>
                  <div class="vc-sub">Tandang Sora Ave., Quezon City</div>
               </div>
               <div class="vc full">
                  <div class="vc-label">🏡 Reception Venue</div>
                  <div class="vc-val">The Family Residence</div>
                  <div class="vc-sub">123 Sampaguita Street, Quezon City</div>
               </div>
            </div>
         </div>
      </div>

      <!-- 5. GIFTS -->
      <div class="slide" id="s-gifts" data-chapter="A Little Something">
         <div class="slide-bg"></div>
         <div class="slide-content">
            <p class="eyebrow">No pressure, but if you'd like…</p>
            <h2 class="h-display md">Gifts <em><?= htmlspecialchars($babyName) ?></em><br>Would Treasure</h2>
            <div class="divider"></div>
            <p class="body-text">We love practical over fancy. Here are a couple of baby essentials that would truly warm our hearts.</p>

            <div class="gift-row">
               <div class="gc">
                  <div class="gc-img" style="background-image:url('https://images.unsplash.com/photo-1589350787735-c6d94dc0a94c?w=400&q=80')"></div>
                  <div class="gc-body">
                     <div class="gc-name">Diapers</div>
                     <div class="gc-brand">Pampers Premium Care · Size Newborn or Size 1</div>
                     <div class="gc-desc">Soft &amp; gentle on newborn skin, hypoallergenic</div>
                  </div>
               </div>

               <div class="gc">
                  <div class="gc-img" style="background-image:url('https://images.unsplash.com/photo-1555252585-cd2b2ba8b6a0?w=400&q=80')"></div>
                  <div class="gc-body">
                     <div class="gc-name">Baby Milk</div>
                     <div class="gc-brand">Similac Gain Plus or S-26 Gold · Stage 1</div>
                     <div class="gc-desc">Infant formula for 0–12 months</div>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- 6. GODPARENT ASK -->
      <div class="slide" id="s-godparent" data-chapter="A Special Invitation">
         <div class="slide-content">
            <p class="eyebrow">From our family, to you</p>
            <h2 class="h-display lg">A Question<br>from the Heart</h2>
            <div class="divider"></div>
            <p class="body-text">
               A godparent is more than a witness — you become a spiritual guardian,
               a lifelong promise of faith and love in <em><?= htmlspecialchars($babyName) ?>'s</em> journey.
            </p>
            <div class="gp-question">
               "Will you be a godparent<br>of our beloved <em><?= htmlspecialchars($babyName) ?>?</em>"
            </div>
            <div class="gp-btns">
               <button class="btn-gp btn-yes" onclick="handleGP(true)">Yes, I will ✦</button>
               <button class="btn-gp btn-decline" onclick="handleGP(false)">I'm unable to</button>
            </div>
         </div>
      </div>

      <!-- 7. RESPONSE (godparent) -->
      <div class="slide" id="s-response" data-chapter="">
         <div class="slide-content">
            <div class="resp-seal" id="resp-seal"></div>
            <p class="eyebrow" id="resp-eyebrow">Response Recorded</p>
            <h2 class="h-display md" id="resp-heading"></h2>
            <div class="divider"></div>
            <p class="body-text" id="resp-body"></p>
            <p class="seeyou-msg" id="resp-seeyou"></p>
            <p class="already-note" id="resp-already" style="display:none;">
               ✓ You have already submitted your response.
            </p>
            <button class="btn-print" id="btn-print-resp" onclick="downloadInvitation()" style="display:none;">
               <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z" />
               </svg>
               Save as PDF · My Invitation
            </button>
         </div>
      </div>

      <!-- 8. THANK YOU (guest) -->
      <div class="slide" id="s-thankyou" data-chapter="">
         <div class="slide-bg"></div>
         <div class="slide-content" style="text-align:center;">
            <p class="eyebrow">With all our gratitude</p>
            <h1 class="h-display xl">Thank You,<br><span class="em-blue" id="thankyou-name">dear friend.</span></h1>
            <div class="divider" style="margin:20px auto;"></div>
            <p class="body-text" style="margin:0 auto;text-align:center;">
               Your presence is the greatest gift of all.<br>
               We cannot wait to celebrate with you. ✦
            </p>
            <p class="body-text d2" style="margin:0 auto;text-align:center;font-family:'Playfair Display',serif;font-style:italic;color:var(--blue-lt);">
               See you on the blessed day.
            </p>
            <button class="btn-print" id="btn-print-guest" onclick="downloadInvitation()">
               <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z" />
               </svg>
               Save as PDF · My Invitation
            </button>
         </div>
      </div>

   </div><!-- /deck -->

   <!-- NAV -->
   <div id="nav">
      <div id="dots"></div>
      <div id="arrows">
         <button class="arr" id="btn-prev" onclick="prevSlide()">&#8592;</button>
         <button class="arr" id="btn-next" onclick="nextSlide()">&#8594;</button>
      </div>
   </div>

   <!-- PRINTABLE INVITATION (screen-hidden, shown only on print) -->
   <div id="print-invitation">
      <div class="pi-outer">

         <div class="pi-ribbon">
            <div class="pi-ribbon-eyebrow">Holy Baptism of</div>
            <div class="pi-ribbon-name"><?= htmlspecialchars($babyName) ?></div>
            <div class="pi-ribbon-year">· 2025 ·</div>
         </div>

         <div class="pi-body">

            <div class="pi-greeting">
               <div class="pi-greeting-eyebrow" id="pi-eyebrow-label">You are warmly invited</div>
               <div class="pi-greeting-name" id="pi-guest-name">Dear Friend</div>
            </div>

            <div class="pi-divider"></div>

            <div class="pi-role-badge" id="pi-role-badge" style="display:none;">
               <div class="pi-role-icon">✦</div>
               <div class="pi-role-text-wrap">
                  <div class="pi-role-label">You are a</div>
                  <div class="pi-role-title" id="pi-role-title">Godparent</div>
               </div>
            </div>

            <div class="pi-grid">
               <div class="pi-cell">
                  <div class="pi-cell-label">📅 Date</div>
                  <div class="pi-cell-val">Sunday</div>
                  <div class="pi-cell-sub">August 10, 2025</div>
               </div>
               <div class="pi-cell">
                  <div class="pi-cell-label">🕙 Time</div>
                  <div class="pi-cell-val">10:00 AM</div>
                  <div class="pi-cell-sub">Mass · Reception 12 NN</div>
               </div>
               <div class="pi-cell full">
                  <div class="pi-cell-label">⛪ Church</div>
                  <div class="pi-cell-val">St. Anthony de Padua Parish</div>
                  <div class="pi-cell-sub">Tandang Sora Ave., Quezon City</div>
               </div>
               <div class="pi-cell full">
                  <div class="pi-cell-label">🏡 Reception</div>
                  <div class="pi-cell-val">The Family Residence</div>
                  <div class="pi-cell-sub">123 Sampaguita Street, Quezon City</div>
               </div>
            </div>

            <div class="pi-dresscode">
               <div class="pi-dresscode-label">✦ Dress Code</div>
               <div class="pi-dresscode-theme">Garden Pastels</div>
               <div class="pi-dresscode-desc">
                  Soft, airy tones that celebrate new life.<br>
                  Think powder blue, sage green, blush, and ivory.
               </div>
               <div class="pi-swatches">
                  <div class="pi-swatch" style="background:#b7cfe8;"></div>
                  <div class="pi-swatch" style="background:#b5ceac;"></div>
                  <div class="pi-swatch" style="background:#f5c0c0;"></div>
                  <div class="pi-swatch" style="background:#f5f0e8;"></div>
                  <div class="pi-swatch" style="background:#d4c8f0;"></div>
               </div>
            </div>

            <div class="pi-verse">
               <div class="pi-verse-text">
                  "Before I formed you in the womb I knew you,<br>
                  before you were born I set you apart."
               </div>
               <div class="pi-verse-ref">Jeremiah 1:5</div>
            </div>

         </div><!-- /pi-body -->

         <div class="pi-footer">
            With love from the family of <span><?= htmlspecialchars($babyName) ?></span>
         </div>

      </div><!-- /pi-outer -->
   </div><!-- /print-invitation -->

   <script src="assets/js/app.js"></script>

</body>

</html>