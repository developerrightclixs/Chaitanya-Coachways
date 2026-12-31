<?php
/**
 * Spiritual Festival Tours — teaser section for the home and services pages.
 *
 * One card per festival, then a full-width banner that sends visitors to the
 * contact form, where they pick a festival (#contact-form). Reuses the
 * .cc-fest card design from content/tours.php so both read as one series;
 * the gradient colours and banner icons match the Tours page card for card.
 *
 * Festival dates move every year, so cards show a season, never a date;
 * exact dates, timings and coach availability live on the Festival Coaches
 * page (content/festivals.php, data in inc/festivals.php).
 *
 * Each card shows a photo from assets/img/ once its file exists, and the
 * original gradient + icon banner until then.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

$cc_festivals = array(
	array(
		'title'  => 'Festival of Colors — Holi',
		'place'  => 'Spanish Fork, Utah',
		'season' => 'Spring',
		'text'   => 'One of North America’s largest Holi celebrations, at the Sri Sri Radha Krishna Temple. Colour, kirtan and thousands welcoming spring.',
		'a'      => '#F6B93B',
		'b'      => '#E0547C',
		'img'    => 'fest-holi.jpg',
		'alt'    => 'Crowd throwing coloured powder at a Holi festival',
		'icon'   => '<svg viewBox="0 0 48 48" fill="currentColor" aria-hidden="true"><circle cx="16" cy="19" r="6.4" opacity=".85"/><circle cx="31" cy="15" r="5" opacity=".6"/><circle cx="24" cy="30" r="7.6" opacity=".9"/><circle cx="36" cy="28" r="4.2" opacity=".55"/><circle cx="11" cy="31" r="3.4" opacity=".65"/></svg>',
	),
	array(
		'title'  => 'New Vrindaban Festival',
		'place'  => 'West Virginia',
		'season' => 'Summer',
		'text'   => 'Festivals at the Palace of Gold in the West Virginia hills, with stops and overnights planned around the programme.',
		'a'      => '#FBC65A',
		'b'      => '#C9731B',
		'img'    => 'fest-new-vrindaban.jpg',
		'alt'    => 'Illuminated swan boat carrying the deities across the lake at New Vrindaban',
		'icon'   => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M24 5v3"/><path d="M24 8c-3.6 4.1-5.2 7.8-5 11.4h10c.2-3.6-1.4-7.3-5-11.4z"/><path d="M13 19.4h22V25H13z"/><path d="M16 25v14M21.5 25v14M26.5 25v14M32 25v14"/><path d="M10 39h28v4.4H10z"/></svg>',
	),
	array(
		'title'  => 'Alachua Festivals',
		'place'  => 'Alachua, Florida',
		'season' => 'Summer & autumn',
		'text'   => 'Janmashtami in late summer and the Festival of the Holy Name in late November. A natural pairing with a longer southern sightseeing route.',
		'a'      => '#A8D5B5',
		'b'      => '#5E9E73',
		'img'    => 'fest-alachua.jpg',
		'alt'    => 'Devotees celebrating inside the temple hall as flower petals fall',
		'icon'   => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M24 40c-8-4.6-12-11.8-11.2-19.8C18.9 24.5 23 31.3 24 40zM24 40c8-4.6 12-11.8 11.2-19.8C29.1 24.5 25 31.3 24 40zM24 40c-4.8-7.2-4.8-15.8 0-24.4 4.8 8.6 4.8 17.2 0 24.4z"/></svg>',
	),
	array(
		'title'  => 'Kirtan Festivals',
		'place'  => 'Temples across North America',
		'season' => 'Year-round',
		'text'   => 'Days and nights of devotional chanting. We plan a flexible return and a rested driver, not one waiting on the clock.',
		'a'      => '#F6B93B',
		'b'      => '#DD8F03',
		'img'    => 'fest-kirtan-group.jpg',
		'alt'    => 'A mixed group of people singing kirtan with drum and cymbals beside the coach outside a temple',
		'icon'   => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 34V12l17-3.4V30"/><circle cx="14" cy="34" r="5"/><circle cx="31" cy="30" r="5"/></svg>',
	),
	array(
		'title'  => 'Rathayatra — Festival of Chariots',
		'place'  => 'San Francisco, California',
		'season' => 'Summer',
		'text'   => 'The chariot procession to Golden Gate Park and the feast that follows, with Pacific-coast sightseeing on the way. San Francisco is where Rathayatra first rolled outside India: in July 1967 Srila Prabhupada, founder of ISKCON, led the city’s first Festival of the Chariots — a celebration that has since spread to cities around the world.',
		'a'      => '#FFD28A',
		'b'      => '#E8795B',
		'img'    => 'fest-rathayatra.jpg',
		'alt'    => 'Three towering Rathayatra chariots surrounded by festival crowds',
		'icon'   => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M24 5v4"/><path d="M24 9c-5.6 6.6-8.6 12.7-9.1 18.2h18.2C32.6 21.7 29.6 15.6 24 9z"/><path d="M11 27.2h26V33H11z"/><circle cx="17" cy="39" r="4.2"/><circle cx="31" cy="39" r="4.2"/></svg>',
	),
);

$cc_arrow = '<svg class="cc-btn__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>';
?>
<!-- ======================= SPIRITUAL FESTIVAL TOURS ======================= -->
  <section class="cc-section cc-spirit" id="spiritual-tours" aria-labelledby="spiritual-tours-title">
    <div class="cc-container">
      <div class="cc-sec-head">
        <div class="cc-sec-head__text">
          <p class="cc-eyebrow cc-eyebrow--light" data-anim="fade-up"><span class="cc-spirit__new">New</span> Festival tours</p>
          <h2 class="cc-h2 cc-mt-m" id="spiritual-tours-title" data-anim="fade-up" data-delay="90">A new way to <span class="cc-accent">see North America.</span></h2>
        </div>
        <p class="cc-lead cc-lead--light" data-anim="fade-up" data-delay="160">Chaitanya Coachways is launching sightseeing tours built around the great spiritual festivals of the year. Travel together in comfort, celebrate on the day, and take in the country on the road there and back.</p>
      </div>

      <div class="cc-grid cc-spirit__grid cc-mt-l" data-stagger="120">
        <?php foreach ( $cc_festivals as $cc_fest ) : ?>
          <article class="cc-fest" data-anim="fade-up" style="--fest-a:<?php echo esc_attr( $cc_fest['a'] ); ?>;--fest-b:<?php echo esc_attr( $cc_fest['b'] ); ?>">
            <?php $cc_has_photo = ! empty( $cc_fest['img'] ) && cc_img_exists( $cc_fest['img'] ); ?>
            <div class="cc-fest__banner<?php echo $cc_has_photo ? ' cc-fest__banner--photo' : ''; ?>">
              <span class="cc-fest__season"><?php echo esc_html( $cc_fest['season'] ); ?></span>
              <?php if ( $cc_has_photo ) : ?>
                <img src="<?php echo esc_url( cc_img( $cc_fest['img'] ) ); ?>" alt="<?php echo esc_attr( $cc_fest['alt'] ); ?>" loading="lazy">
              <?php else : ?>
                <?php echo $cc_fest['icon']; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG defined above. ?>
              <?php endif; ?>
            </div>
            <div class="cc-fest__body">
              <p class="cc-fest__place"><?php echo esc_html( $cc_fest['place'] ); ?></p>
              <h3 class="cc-fest__title"><?php echo esc_html( $cc_fest['title'] ); ?></h3>
              <p class="cc-fest__text"><?php echo esc_html( $cc_fest['text'] ); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="cc-spirit__cta" data-anim="fade-up">
        <h3 class="cc-spirit__cta-title">Reserve a seat, or the whole coach.</h3>
        <p class="cc-spirit__cta-text">Choose your festival on our contact form and its date fills in for you — then book a seat or charter the whole coach for your family, temple or community group.</p>
        <div class="cc-spirit__cta-actions">
          <a class="cc-btn cc-btn--green cc-spirit__register" href="<?php echo esc_url( cc_page_url( 'contact' ) . '#contact-form' ); ?>">Register Your Interest for Upcoming Festivals &amp; Bookings
            <?php echo $cc_arrow; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
          </a>
        </div>
      </div>
    </div>
  </section>
