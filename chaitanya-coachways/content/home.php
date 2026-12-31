<?php
/**
 * Shipped content for the "home" page.
 *
 * Generated from the approved static build. Rendered by page.php only while
 * the page has no content of its own — edit the page in Elementor or the
 * block editor and your version takes over permanently.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- ======================= HERO ======================= -->
  <section class="cc-hero">
    <div class="cc-hero__shell">
      <div class="cc-hero__media">
        <img src="<?php echo esc_url( cc_img( 'hero-prevost-mountains.jpg', 'hero-coach-sunset.jpeg' ) ); ?>" alt="Chaitanya Coachways Prevost luxury coach on a mountain highway" fetchpriority="high">
      </div>

      <div class="cc-hero__content cc-load-stagger">
        <p class="cc-pill" style="--i:0"><?php echo esc_html( cc_slogan() ); ?></p>
        <h1 class="cc-hero__title cc-hero__title--<?php echo esc_attr( cc_hero_title_style() ); ?>" style="--i:1"><span class="cc-hero__brand">Chaitanya Coachways</span> <span class="cc-hero__line">a Journey with</span> <span class="cc-hero__line">peace of mind.</span></h1>
        <p class="cc-hero__sub" style="--i:2">Charter, shuttle and tours from Calgary since 1994 — across Canada and down through the United States. Teams, companies, congregations and travellers, carried calmly, safely and on time.</p>
      </div>
    </div>

    <!-- Quick quote bar: under the photo, so the coach is never covered -->
    <form class="cc-bookbar cc-load-stagger" style="--i:3" action="<?php echo esc_url( cc_page_url( 'contact' ) ); ?>" method="get" data-demo-form>
      <div class="cc-bookbar__field">
        <span class="cc-bookbar__ico" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="12" rx="2"/><path d="M3 11h18M7 21h2m6 0h2M7 8h4"/></svg>
        </span>
        <span class="cc-bookbar__body">
          <label class="cc-bookbar__label" for="hero-service">Service</label>
          <select id="hero-service" name="service">
            <option>Charter Bus</option>
            <option>Shuttle Bus</option>
            <option>Tours</option>
          </select>
        </span>
      </div>

      <div class="cc-bookbar__field">
        <span class="cc-bookbar__ico" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-5.6 7-11a7 7 0 10-14 0c0 5.4 7 11 7 11z"/><circle cx="12" cy="10" r="2.6"/></svg>
        </span>
        <span class="cc-bookbar__body">
          <label class="cc-bookbar__label" for="hero-pickup">Pickup</label>
          <span class="cc-rotator">
            <select id="hero-pickup" name="pickup"><?php cc_the_pickup_options(); ?></select>
            <span class="cc-rotator__list" aria-hidden="true" data-rotate-for="hero-pickup" data-rotate-items="<?php echo esc_attr( implode( '|', cc_pickup_cities() ) ); ?>"></span>
          </span>
        </span>
      </div>

      <div class="cc-bookbar__field">
        <span class="cc-bookbar__ico" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
        </span>
        <span class="cc-bookbar__body">
          <label class="cc-bookbar__label" for="hero-date">Date</label>
          <input id="hero-date" name="date" type="text" data-date placeholder="Select date">
        </span>
      </div>

      <div class="cc-bookbar__field">
        <span class="cc-bookbar__ico" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.2"/><path d="M2.5 20a6.5 6.5 0 0113 0M16 11.2A3.2 3.2 0 1016 5m5.5 15a5.6 5.6 0 00-4-5.4"/></svg>
        </span>
        <span class="cc-bookbar__body">
          <label class="cc-bookbar__label" for="hero-pax">Per Coach Passenger</label>
          <select id="hero-pax" name="passengers">
            <option>Up to 56</option>
            <option>1 – 14</option>
            <option>15 – 24</option>
            <option>25 – 40</option>
            <option>41 – 56</option>
            <option>56+ (multiple coaches)</option>
          </select>
        </span>
      </div>

      <button class="cc-btn" type="submit">Get My Quote
        <svg class="cc-btn__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>
      </button>
    </form>
  </section>

  <!-- ======================= TRUSTED TO MOVE ======================= -->
  <section class="cc-trust">
    <div class="cc-container cc-trust__inner" data-anim="fade">
      <p class="cc-trust__label">Trusted to move</p>
      <div class="cc-marquee">
        <div class="cc-marquee__track">
          <span class="cc-marquee__item">Sports Teams</span>
          <span class="cc-marquee__item">Corporate Groups</span>
          <span class="cc-marquee__item">Tour Agencies</span>
          <span class="cc-marquee__item">Schools</span>
          <span class="cc-marquee__item">Weddings</span>
          <span class="cc-marquee__item">Faith &amp; Community Groups</span>
          <span class="cc-marquee__item">Festival Travel</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ======================= OUR STORY ======================= -->
  <section class="cc-section cc-section--cream" id="story">
    <div class="cc-container">
      <div class="cc-about">
        <div>
          <p class="cc-eyebrow" data-anim="fade-up">Our story — since 1994</p>
          <h2 class="cc-about__title" data-anim="fade-up" data-delay="90">Three decades on the road. One quiet promise: <span class="cc-accent">you arrive calm</span>.</h2>
          <p class="cc-lead" data-anim="fade-up" data-delay="160">Chaitanya means awareness — and that is how we drive. A family-run Calgary charter company with over thirty years of experience, long-standing partnerships with international tour agents and routes that run from Alberta down through the United States. We treat every trip as a responsibility, not just a route.</p>

          <div class="cc-stats-inline" data-stagger="120">
            <div data-anim="fade-up">
              <span class="cc-stat__num"><span data-count="30">0</span>+</span>
              <span class="cc-stat__label">Years of experience</span>
            </div>
            <div data-anim="fade-up">
              <span class="cc-stat__num"><span data-count="100">0</span>%</span>
              <span class="cc-stat__label">Licensed &amp; insured</span>
            </div>
            <div data-anim="fade-up">
              <span class="cc-stat__num">24/7</span>
              <span class="cc-stat__label">Dispatch support</span>
            </div>
          </div>

          <a class="cc-btn cc-btn--ghost" href="<?php echo esc_url( cc_page_url( 'about' ) ); ?>" data-anim="fade-up" data-delay="120">More About Us
            <svg class="cc-btn__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>
          </a>
        </div>

        <div class="cc-figure-wrap" data-anim="reveal" data-delay="120">
          <figure class="cc-figure">
            <img src="<?php echo esc_url( cc_img( 'interior-fabric-seats.jpg' ) ); ?>" alt="Inside a Chaitanya Coachways luxury coach — blue patterned fabric seats with seat belts, and mountain views through the windows" loading="lazy">
          </figure>
          <div class="cc-badge">
            <span class="cc-badge__top">Est.</span>
            <span class="cc-badge__big">1994</span>
            <span class="cc-badge__small">Calgary, Alberta</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ======================= WHERE WE GO ======================= -->
  <section class="cc-section cc-section--sand" id="where-we-go">
    <div class="cc-container">
      <div class="cc-sec-head">
        <div class="cc-sec-head__text">
          <p class="cc-eyebrow" data-anim="fade-up">Destinations</p>
          <h2 class="cc-h2 cc-mt-m" data-anim="fade-up" data-delay="90">Where <span class="cc-accent">We Go</span></h2>
        </div>
        <a class="cc-btn cc-btn--ghost" href="<?php echo esc_url( cc_page_url( 'tours' ) ); ?>" data-anim="fade-up" data-delay="160">See Our Tours
          <svg class="cc-btn__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>
        </a>
      </div>

      <?php
      // Destination photos. A place appears only while its photo is in assets/img/.
      $cc_places = array_filter(
        array(
          array( 'img' => 'dest-banff.jpg', 'name' => 'Banff', 'where' => 'Alberta', 'alt' => 'Banff Avenue with Cascade Mountain rising behind the shops' ),
          array( 'img' => 'dest-moraine-lake.jpg', 'name' => 'Moraine Lake', 'where' => 'Banff National Park', 'alt' => 'Turquoise Moraine Lake below the Valley of the Ten Peaks' ),
          array( 'img' => 'dest-icefields.jpg', 'name' => 'Icefields', 'where' => 'Columbia Icefield, Alberta', 'alt' => 'Glacier at the Columbia Icefield flowing down between dark peaks' ),
          array( 'img' => 'dest-lake-louise.jpg', 'name' => 'Lake Louise', 'where' => 'Alberta', 'alt' => 'Lake Louise with a glacier reflected in the turquoise water' ),
          array( 'img' => 'dest-emerald-lake.jpg', 'name' => 'Emerald Lake', 'where' => 'Yoho National Park', 'alt' => 'Emerald Lake with its lodge, footbridge and a mountain reflected in the water' ),
        ),
        function ( $cc_place ) {
          return cc_img_exists( $cc_place['img'] );
        }
      );
      ?>
      <div class="cc-places cc-mt-l" data-stagger="100">
        <?php foreach ( $cc_places as $cc_place ) : ?>
          <figure class="cc-places__item" data-anim="fade-up" data-lightbox="<?php echo esc_url( cc_img( $cc_place['img'] ) ); ?>" data-caption="<?php echo esc_attr( $cc_place['name'] . ' — ' . $cc_place['where'] ); ?>">
            <img src="<?php echo esc_url( cc_img( $cc_place['img'] ) ); ?>" alt="<?php echo esc_attr( $cc_place['alt'] ); ?>" loading="lazy">
            <figcaption><strong><?php echo esc_html( $cc_place['name'] ); ?></strong><span><?php echo esc_html( $cc_place['where'] ); ?></span></figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  
<!-- ======================= STATS BAND ======================= -->
  <section class="cc-section cc-section--sand" style="padding-top:0">
    <div class="cc-container">
      <div class="cc-statband" data-anim="fade-up">
        <div class="cc-statband__item">
          <span class="cc-statband__num"><span data-count="30">0</span>+</span>
          <span class="cc-statband__label">Years on the road</span>
        </div>
        <div class="cc-statband__item">
          <span class="cc-statband__num"><span data-count="10800">0</span>+</span>
          <span class="cc-statband__label">Trips completed</span>
        </div>
        <div class="cc-statband__item">
          <span class="cc-statband__num"><span data-count="56">0</span></span>
          <span class="cc-statband__label">Seats per coach</span>
        </div>
        <div class="cc-statband__item">
          <span class="cc-statband__num"><span data-count="4.9" data-decimals="1">0</span>/5</span>
          <span class="cc-statband__label">Average client rating</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ======================= THE CHAITANYA WAY ======================= -->
  <section class="cc-section cc-section--cream" id="why">
    <div class="cc-container">
      <div class="cc-center">
        <p class="cc-eyebrow" data-anim="fade-up">The Chaitanya way</p>
        <h2 class="cc-h2 cc-mt-m" data-anim="fade-up" data-delay="90">Driven with <span class="cc-accent">awareness</span>,<br>in every kilometre.</h2>
      </div>

      <div class="cc-grid cc-4col cc-mt-l" data-stagger="120">
        <article class="cc-vcard" data-anim="fade-up">
          <span class="cc-vcard__ico" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="5.2"/><path d="M8.5 13.6L7 22l5-2.6L17 22l-1.5-8.4"/></svg>
          </span>
          <div>
            <h3 class="cc-vcard__title">Experience</h3>
            <p class="cc-vcard__text">Three decades of charter work means fewer surprises and smoother days for your group.</p>
          </div>
        </article>

        <article class="cc-vcard cc-vcard--accent" data-anim="fade-up">
          <span class="cc-vcard__ico" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7.5 3v5.5c0 4.4-3.1 8.3-7.5 9.5-4.4-1.2-7.5-5.1-7.5-9.5V6z"/><path d="M9.2 12l2 2 3.6-3.8"/></svg>
          </span>
          <div>
            <h3 class="cc-vcard__title">Safety first</h3>
            <p class="cc-vcard__text">Meticulously maintained coaches, licensed professional drivers and full commercial insurance.</p>
          </div>
        </article>

        <article class="cc-vcard" data-anim="fade-up">
          <span class="cc-vcard__ico" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20s-7.2-4.4-7.2-9.4A4.3 4.3 0 0112 8.4a4.3 4.3 0 017.2 2.2c0 5-7.2 9.4-7.2 9.4z"/></svg>
          </span>
          <div>
            <h3 class="cc-vcard__title">Genuine care</h3>
            <p class="cc-vcard__text">We greet, we help with luggage, we wait. Hospitality is part of the service, not an extra.</p>
          </div>
        </article>

        <article class="cc-vcard" data-anim="fade-up">
          <span class="cc-vcard__ico" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.6"/><path d="M12 7.4V12l3.2 2"/></svg>
          </span>
          <div>
            <h3 class="cc-vcard__title">On time, every time</h3>
            <p class="cc-vcard__text">Routes planned in advance and dispatch on call 24/7, so your schedule holds.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <?php get_template_part( 'template-parts/travelling-together' ); ?>

  <?php get_template_part( 'template-parts/annual-spiritual-tours' ); ?>

  <?php get_template_part( 'template-parts/spiritual-tours' ); ?>

  <!-- ======================= TESTIMONIALS ======================= -->
  <section class="cc-section cc-section--cream" id="reviews">
    <div class="cc-container">
      <div class="cc-sec-head">
        <div class="cc-sec-head__text">
          <p class="cc-eyebrow" data-anim="fade-up">Kind words</p>
          <h2 class="cc-h2 cc-mt-m" data-anim="fade-up" data-delay="90">Groups that keep <span class="cc-accent">coming back.</span></h2>
        </div>
        <div class="cc-rating" data-anim="fade-up" data-delay="160">
          <span class="cc-rating__num"><span data-count="4.9" data-decimals="1">0</span></span>
          <div>
            <div class="cc-rating__stars" aria-label="4.9 out of 5 stars">
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3 6.5 7 .9-5 4.8 1.3 7L12 17.8 5.7 21.2 7 14.2 2 9.4l7-.9z"/></svg>
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3 6.5 7 .9-5 4.8 1.3 7L12 17.8 5.7 21.2 7 14.2 2 9.4l7-.9z"/></svg>
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3 6.5 7 .9-5 4.8 1.3 7L12 17.8 5.7 21.2 7 14.2 2 9.4l7-.9z"/></svg>
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3 6.5 7 .9-5 4.8 1.3 7L12 17.8 5.7 21.2 7 14.2 2 9.4l7-.9z"/></svg>
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3 6.5 7 .9-5 4.8 1.3 7L12 17.8 5.7 21.2 7 14.2 2 9.4l7-.9z"/></svg>
            </div>
            <p class="cc-rating__label">Average rating from our clients</p>
          </div>
        </div>
      </div>

      <div class="cc-grid cc-3col cc-mt-l" data-stagger="140">
        <blockquote class="cc-quote" data-anim="fade-up">
          <p class="cc-quote__text">“On time at 5 a.m., spotless coach, and a driver who knew every stop. Our whole season was booked after the first trip.”</p>
          <footer class="cc-quote__who">
            <span class="cc-quote__av" aria-hidden="true">TM</span>
            <span>
              <span class="cc-quote__name">Team Manager</span>
              <span class="cc-quote__role">Minor Hockey Association</span>
            </span>
          </footer>
        </blockquote>

        <blockquote class="cc-quote cc-quote--dark" data-anim="fade-up">
          <p class="cc-quote__text">“We have sent tour groups with Chaitanya for years. Our guests always arrive relaxed — and that is everything in this business.”</p>
          <footer class="cc-quote__who">
            <span class="cc-quote__av" aria-hidden="true">OL</span>
            <span>
              <span class="cc-quote__name">Operations Lead</span>
              <span class="cc-quote__role">International Tour Agency</span>
            </span>
          </footer>
        </blockquote>

        <blockquote class="cc-quote" data-anim="fade-up">
          <p class="cc-quote__text">“Two hundred conference guests, four shuttles, zero stress. Communication was clear from quote to drop-off.”</p>
          <footer class="cc-quote__who">
            <span class="cc-quote__av" aria-hidden="true">EC</span>
            <span>
              <span class="cc-quote__name">Event Coordinator</span>
              <span class="cc-quote__role">Corporate Client, Calgary</span>
            </span>
          </footer>
        </blockquote>
      </div>
    </div>
  </section>

  <!-- ======================= GALLERY ======================= -->
  <section class="cc-section cc-section--sand" id="gallery">
    <div class="cc-container">
      <div class="cc-sec-head">
        <div class="cc-sec-head__text">
          <p class="cc-eyebrow" data-anim="fade-up">Gallery</p>
          <h2 class="cc-h2 cc-mt-m" data-anim="fade-up" data-delay="90">Moments from <span class="cc-accent">the road.</span></h2>
        </div>
        <a class="cc-btn cc-btn--ghost" href="<?php echo esc_url( cc_page_url( 'gallery' ) ); ?>" data-anim="fade-up" data-delay="160">View Full Gallery
          <svg class="cc-btn__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>
        </a>
      </div>

      <div class="cc-gallery" data-stagger="120">
        <figure class="cc-gallery__item" data-anim="fade-up" data-lightbox="<?php echo esc_url( cc_img( 'prevost-festival-holi.jpg' ) ); ?>" data-caption="Festival of Colors — parked a short walk from the celebration">
          <img src="<?php echo esc_url( cc_img( 'prevost-festival-holi.jpg' ) ); ?>" alt="Prevost coach parked beside a Holi festival crowd throwing coloured powder" loading="lazy">
          <span class="cc-gallery__zoom" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5M11 8.5v5M8.5 11h5"/></svg></span>
        </figure>
        <figure class="cc-gallery__item" data-anim="fade-up" data-lightbox="<?php echo esc_url( cc_img( 'prevost-festival-palace.jpg' ) ); ?>" data-caption="Summer festival in the West Virginia hills">
          <img src="<?php echo esc_url( cc_img( 'prevost-festival-palace.jpg' ) ); ?>" alt="Prevost coach on a winding road below a golden-domed temple on a hillside" loading="lazy">
          <span class="cc-gallery__zoom" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5M11 8.5v5M8.5 11h5"/></svg></span>
        </figure>
        <figure class="cc-gallery__item" data-anim="fade-up" data-lightbox="<?php echo esc_url( cc_img( 'prevost-festival-temple.jpg' ) ); ?>" data-caption="Temple group, boarding at dusk">
          <img src="<?php echo esc_url( cc_img( 'prevost-festival-temple.jpg' ) ); ?>" alt="Devotees gathering beside a Prevost coach outside a temple at dusk" loading="lazy">
          <span class="cc-gallery__zoom" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5M11 8.5v5M8.5 11h5"/></svg></span>
        </figure>
        <figure class="cc-gallery__item" data-anim="fade-up" data-lightbox="<?php echo esc_url( cc_img( 'prevost-festival-palms.jpg' ) ); ?>" data-caption="Southern route — Florida’s winter festival season">
          <img src="<?php echo esc_url( cc_img( 'prevost-festival-palms.jpg' ) ); ?>" alt="White Prevost coach on a palm-lined road during festival season" loading="lazy">
          <span class="cc-gallery__zoom" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5M11 8.5v5M8.5 11h5"/></svg></span>
        </figure>
      </div>
    </div>
  </section>

  <!-- ======================= CONTACT ======================= -->
  <section class="cc-section cc-section--sand" id="quote" style="padding-top:0">
    <div class="cc-container">
      <div class="cc-contact" data-anim="fade-up">
        <div class="cc-contact__aside">
          <p class="cc-eyebrow cc-eyebrow--light">Contact us</p>
          <h2 class="cc-contact__title">Tell us where <span class="cc-accent">you are going.</span></h2>
          <p class="cc-lead cc-lead--light">Share your dates and group size and we will send a clear, no-obligation quote within one business day.</p>

          <div class="cc-contact__list">
            <a class="cc-cinfo" href="tel:<?php echo esc_attr( cc_detail( 'phone' ) ); ?>">
              <span class="cc-cinfo__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16.5v2.8a1.7 1.7 0 01-1.9 1.7 17 17 0 01-7.4-2.6 16.6 16.6 0 01-5.1-5.1A17 17 0 013.9 5.9 1.7 1.7 0 015.6 4h2.8a1.7 1.7 0 011.7 1.5c.1 1 .3 1.9.6 2.8a1.7 1.7 0 01-.4 1.8L9.2 11.2a13.6 13.6 0 005.1 5.1l1.1-1.1a1.7 1.7 0 011.8-.4c.9.3 1.8.5 2.8.6a1.7 1.7 0 011.5 1.7z"/></svg></span>
              <span><span class="cc-cinfo__label">Call us</span><span class="cc-cinfo__value"><?php cc_the_detail( 'phone_display' ); ?></span></span>
            </a>
            <a class="cc-cinfo" href="mailto:<?php echo esc_attr( cc_detail( 'email' ) ); ?>">
              <span class="cc-cinfo__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5l8.5 6 8.5-6"/></svg></span>
              <span><span class="cc-cinfo__label">Email</span><span class="cc-cinfo__value"><?php cc_the_detail( 'email' ); ?></span></span>
            </a>
            <div class="cc-cinfo">
              <span class="cc-cinfo__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-5.6 7-11a7 7 0 10-14 0c0 5.4 7 11 7 11z"/><circle cx="12" cy="10" r="2.6"/></svg></span>
              <span><span class="cc-cinfo__label">Office</span><span class="cc-cinfo__value">134 Royal Birkdale Cres. NW, Calgary, AB</span></span>
            </div>
            <div class="cc-cinfo">
              <span class="cc-cinfo__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.6"/><path d="M12 7.4V12l3.2 2"/></svg></span>
              <span><span class="cc-cinfo__label">Dispatch</span><span class="cc-cinfo__value">Open 24 hours, 7 days a week</span></span>
            </div>
          </div>
        </div>

        <div class="cc-contact__form">
          <h3 class="cc-form__title">Request a free quote</h3>
          <form data-demo-form novalidate>
            <div class="cc-form__grid">
              <div class="cc-field">
                <label for="q-name">Full name</label>
                <input id="q-name" name="name" type="text" placeholder="Your name" required>
              </div>
              <div class="cc-field">
                <label for="q-phone">Phone</label>
                <input id="q-phone" name="phone" type="tel" placeholder="403-000-0000" required>
              </div>
              <div class="cc-field">
                <label for="q-email">Email</label>
                <input id="q-email" name="email" type="email" placeholder="you@email.com" required>
              </div>
              <div class="cc-field">
                <label for="q-service">Service</label>
                <select id="q-service" name="service">
                  <option>Charter Bus</option>
                  <option>Shuttle Bus</option>
                  <option>Tours</option>
                  <option>Not sure yet</option>
                </select>
              </div>
              <div class="cc-field">
                <label for="q-date">Travel date</label>
                <input id="q-date" name="date" type="text" data-date placeholder="Select date">
              </div>
              <div class="cc-field">
                <label for="q-pax">Passengers</label>
                <input id="q-pax" name="passengers" type="number" min="1" placeholder="Number of passengers">
              </div>
              <div class="cc-field cc-field--full">
                <label for="q-details">Trip details</label>
                <textarea id="q-details" name="details" placeholder="Pickup, destination, timing and anything else we should know…"></textarea>
              </div>
            </div>
            <div class="cc-form__foot">
              <p class="cc-form__note">We reply within one business day.</p>
              <button class="cc-btn" type="submit">Send Request
                <svg class="cc-btn__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>
              </button>
            </div>
            <p class="cc-form__status" role="status"></p>
          </form>
        </div>
      </div>
    </div>
  </section>
