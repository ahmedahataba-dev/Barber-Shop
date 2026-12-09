<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="prices_list_stylesheet.css">


    <!-- <style > ,<nav> ==>ahmed hossam -->
      <!-- white menu sections==> ahmed ayman -->
      <!-- black menu sections==> youssef essam -->

    <style>
      body > .white-section,
      body > .black-section,
      body > footer.black-section {
        position: relative;
      }

      body > .white-section::after,
      body > .black-section::after,
      body > footer.black-section::after {
        content: "";
        position: absolute;
        right: 7%;
        bottom: 0;
        left: 7%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #c99a3b 18%, #e6ad4b 50%, #c99a3b 82%, transparent);
        pointer-events: none;
      }
    </style>
</head>
<body>
  <nav class="section-navigation" aria-label="Price sections">
    <img src="images/gentleman.png" alt="Ctrl X Logo" class="logo">
    <a href="#block1">Haircuts</a>
    <a href="#block2">Beard &amp; Special Hair</a>
    <a href="#block3">Treatments</a>
    <a href="#block4">Color &amp; Pedicure</a>
    <a href="#block5">Facial</a>
    <a href="#block6">Packages</a>
    <a href="#block7">Contact</a>
</nav>
<header>
    <img src="images/prices page img.jpg" >
</header>

    <div id="block1" class="white-section">
    <!--HAIR CUTS-->
        <h2>HAIRCUT PRICES </h2>
        <div class="haircut">
            <span class="cut_name">Kids Hair Cut  </span>
            <span class="price">300 EGP</span>
            <p class="desc">From 1 to 8 Years</p>
        </div>
            <div class="haircut">
            <span class="cut_name">Hair Cut  </span>
            <span class="price">390 EGP</span>
        </div>

            <div class="haircut">
            <span class="cut_name">Machine Zero Hair Cut  </span>
            <span class="price">270 EGP</span>
        </div>

            <div class="haircut">
            <span class="cut_name">Students' Hair Cuts  </span>
            <span class="price">320 EGP</span>
        </div>
    </div>

    <div id="block2" class="black-section">
  <div class="price-grid">
    <div class="col">
      <h3>BEARD</h3>
      <div class="item">
        <p><b>BEARD CUT MACHINE</b> <span>150 EGP</span></p>
        <a href="#">Beard Cut Machine</a>
      </div>
      <div class="item">
        <p><b>BEARD CUT</b> <span>200 EGP</span></p>
        <a href="#">Beard Cut</a>
      </div>
    </div>

    <div class="col">
      <h3>SPECIAL HAIR</h3>
      <div class="item">
        <p><b>HAIR DRYER</b> <span>220 EGP</span></p>
        <a href="#">Hair Dryer</a>
      </div>
      <div class="item">
        <p><b>CURLY</b> <span>550 EGP</span></p>
        <a href="#">Curly</a>
      </div>
      <div class="item">
        <p><b>BABYLISS</b> <span>280 EGP</span></p>
        <a href="#">Babyliss</a>
      </div>
      <div class="item">
        <p><b>EXTRAS</b> <span>150 EGP</span></p>
        <a href="#">Extras</a>
      </div>
      <div class="item">
        <p><b>DREAD (BRAIDS)</b> <span>Start From 1500 EGP</span></p>
        <a href="#">Dread (Braids)</a>
      </div>
    </div>
  </div>
    </div>

    <div id="block3" class="white-section">
        <!--TREATMENTS**-->
    <h2>TREATMENTS</h2>
        <div class="treatment">
            <span class="treatment_name">Protein By Grams</span>
            <span class="price">150 EGP</span>
            <p class="desc">For Each Gram</p>
        </div>
        <div class="treatment">
            <span class="treatment_name">Keratin By Grams</span>
            <span class="price">150 EGP</span>
            <p class="desc">For Each Gram</p>
        </div>


        <div class="treatment">
            <span class="treatment_name">Protein/Keratin Service</span>
            <span class="price">1050 EGP</span>
        </div>


        <div class="treatment">
            <span class="treatment_name">Light Hair Straightener</span>
            <span class="price">440 EGP</span>
        </div>


        <div class="treatment">
            <span class="treatment_name">Full Hair Straightener</span>
            <span class="price">620 EGP</span>
        </div>
        <div class="treatment">
            <span class="treatment_name">Beard Straightener</span>
            <span class="price">440 EGP</span>
        </div>
    </div>

    <div id="block4" class="black-section">
  <div class="price-grid">
    <div class="col">
      <h3>HAIR COLOR</h3>
      <div class="item">
        <p><b>HAIR TINT</b> <span>550 EGP</span></p>
        <a href="#">Hair Coloring</a>
      </div>
      <div class="item">
        <p><b>BEARD RINCAGE</b> <span>280 EGP</span></p>
        <a href="#">Beard Rincage</a>
      </div>
      <div class="item">
        <p><b>HAIR RINCAGE</b> <span>440 EGP</span></p>
        <a href="#">Hair Rincage</a>
      </div>
      <div class="item">
        <p><b>HAIR TINT SILVER/WHITE</b> <span>1800 EGP</span></p>
        <a href="#">Hair Special Coloring(Silver/White)</a>
      </div>
      <div class="item">
        <p><b>BEARD TINT</b> <span>280 EGP</span></p>
        <a href="#">Beard Coloring</a>
      </div>
      <div class="item">
        <p><b>TOPIC</b> <span>150 EGP</span></p>
        <a href="#">Topic</a>
      </div>
      <div class="item">
        <p><b>COLORING SERVICE</b> <span>280 EGP</span></p>
        <a href="#">Hair Coloring Service</a>
      </div>
    </div>

    <div class="col">
      <h3>PEDICURE</h3>
      <div class="item">
        <p><b>MANICURE</b> <span>260 EGP</span></p>
        <a href="#">Hand Pedicure</a>
      </div>
      <div class="item">
        <p><b>PEDICURE</b> <span>390 EGP</span></p>
        <a href="#">Feet Pedicure</a>
      </div>
    </div>
  </div>
    </div>

    <div id="block5" class="white-section">
        <!--FACIAL--> <h2> FACIAL</h2>
        <div class="treatment">
            <span class="treatment_name">Skin Clean</span>
            <span class="price">620 EGP</span>
        </div>
        <div class="treatment">
            <span class="treatment_name">Hydrafacial</span>
            <span class="price">1400 EGP</span>
        </div>
        <div class="treatment">
            <span class="treatment_name">DermaPen</span>
            <span class="price">1100 EGP</span>
        </div>
        <div class="treatment">
            <span class="treatment_name">Oxygen facial care</span>
            <span class="price">1900 EGP</span>
        </div>
    </div>

    <div id="block6" class="black-section">
  <div class="groom-slide" data-bg="Premium Service">
    <h2 class="side-title">GROOM<br>PACKAGES</h2>

    <div class="item">
      <p><b>GROOM PACKAGE</b> <span>4200 EGP</span></p>
      <div class="bottom-row">
        <small>Hair Cut + Beard Cut + Oil Bath GK + Skin BioDerma + Hand &amp; Feet Pedicure +<br>Groom Finish (inside the store)</small>
        <a href="#">Groom Package</a>
      </div>
    </div>
    <br><br><br><br><br><br>
  </div>
    </div>

    <div class="white-section">
        <!--PACKAGES-->
        <h2>PACKAGES</h2>
        <div class="package">
            <span class="package_name">Full Package</span>
            <span class="price">1450 EGP</span>
            <p class="desc">Hair Cut + Beard Cut + Oil Bath + Skin HiderFacial + Hand &amp; Feet Pedicure</p>
        </div>
    </div>

    <footer id="block7" class="black-section">
      <div class="price-grid">
        <section class="col" aria-labelledby="footer-about">
          <h2 id="footer-about">Ctrl X</h2>
          <p>Look sharp, feel confident. Book your next barber appointment with Ctrl X.</p>
        </section>
        <section class="col" aria-labelledby="footer-contact">
          <h2 id="footer-contact">Contact</h2>
          <p>Get in touch to learn more or book your visit.</p>
          <p>Phone: <a href="tel:+20123456789">+20 123 456 789</a></p>
          <p>Email: <a href="mailto:info@ctrlx.com">info@ctrlx.com</a></p>
        </section>
        <section class="col" aria-labelledby="footer-visit">
          <h2 id="footer-visit">Visit Us</h2>
          <p>Opening hours: Monday–Saturday, 10:00 AM–12:00 AM</p>
          <p>123 Main Street, Cairo, Egypt</p>
        </section>
      </div>
      <p class="footer-copyright">&copy; Ctrl X. All rights reserved.</p>
    </footer>

    <button class="back-to-top" type="button" aria-label="Back to top" title="Back to top">
      <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
        <path d="M12 19V5M5.5 11.5 12 5l6.5 6.5" />
      </svg>
    </button>
    
    <script>
      document.querySelector('.back-to-top').addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    </script>

</body>
</html>