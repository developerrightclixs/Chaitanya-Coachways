<?php
/**
 * Shipped content for the "festivals" page — Festival Coaches.
 *
 * Upcoming festivals, their dates and timings, the coaches running to each,
 * and a booking form for a seat or the whole coach. The schedule itself lives
 * in inc/festivals.php so it can be updated each season without touching
 * this markup.
 *
 * Rendered by page.php only while the page has no content of its own.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

$cc_fests = cc_festivals();
$cc_cal   = cc_festival_calendar();
$cc_year  = $cc_cal[0]['event'] ? substr( $cc_cal[0]['event']['start'], 0, 4 ) : wp_date( 'Y' );
$cc_arrow = '<svg class="cc-btn__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>';
$cc_ico   = array(
	'date'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>',
	'time'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="8.6"/><path d="M12 7.4V12l3.2 2"/></svg>',
	'return' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 14L4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 010 11H11"/></svg>',
	'coach'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="12" rx="2"/><path d="M3 11h18M7 21h2m6 0h2M7 8h4"/></svg>',
);
?>
<!-- ======================= PAGE HERO ======================= -->
  <section class="cc-phero">
    <div class="cc-container">
      <div class="cc-phero__inner">
        <nav class="cc-crumbs" aria-label="Breadcrumb">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span aria-hidden="true">·</span> <a href="<?php echo esc_url( cc_page_url( 'tours' ) ); ?>">Tours</a> <span aria-hidden="true">·</span> <span aria-current="page">Festival Coaches</span>
        </nav>
        <p class="cc-eyebrow" data-anim="fade-up"><span class="cc-spirit__new">New</span> Festival coaches</p>
        <h1 class="cc-phero__title" data-anim="fade-up" data-delay="90">Upcoming festivals. <span class="cc-accent">A seat for you on the coach.</span></h1>
        <p class="cc-lead" data-anim="fade-up" data-delay="160">The festivals we travel to, with their upcoming dates and the coaches running to them. Reserve a single seat for yourself and your family, or charter the whole coach for your temple or community group.</p>
        <div class="cc-cta__actions cc-mt-m" data-anim="fade-up" data-delay="220">
          <a class="cc-btn" href="#festival-booking">Book a Seat or Coach
            <?php echo $cc_arrow; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
          </a>
          <a class="cc-btn cc-btn--ghost" href="#festival-list">See the calendar</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ======================= HOW IT WORKS ======================= -->
  <section class="cc-section cc-section--sand" style="padding-block:clamp(2.5rem,1.8rem + 2vw,3.5rem)">
    <div class="cc-container">
      <div class="cc-steps" data-stagger="130">
        <article class="cc-step" data-anim="fade-up">
          <h3 class="cc-step__title">Pick a festival</h3>
          <p class="cc-step__text">Choose a date from the calendar below. New dates are added as each festival announces them.</p>
        </article>
        <article class="cc-step" data-anim="fade-up">
          <h3 class="cc-step__title">Seat or whole coach</h3>
          <p class="cc-step__text">Book individual seats, or reserve an entire 56-seat coach for your group.</p>
        </article>
        <article class="cc-step" data-anim="fade-up">
          <h3 class="cc-step__title">We confirm</h3>
          <p class="cc-step__text">We call or email within one business day with pickup point, timings and payment details.</p>
        </article>
        <article class="cc-step" data-anim="fade-up">
          <h3 class="cc-step__title">Travel together</h3>
          <p class="cc-step__text">Food, prayer and rest stops are planned around your group — all you do is enjoy the festival.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- ======================= FESTIVAL LIST ======================= -->
  <section class="cc-section cc-section--cream" id="festival-list">
    <div class="cc-container">
      <div class="cc-sec-head">
        <div class="cc-sec-head__text">
          <p class="cc-eyebrow" data-anim="fade-up"><?php echo esc_html( $cc_year ); ?> festival calendar</p>
          <h2 class="cc-h2 cc-mt-m" data-anim="fade-up" data-delay="90">Upcoming dates <span class="cc-accent">and booking.</span></h2>
        </div>
        <p class="cc-lead" data-anim="fade-up" data-delay="160">Pick your festival and register your interest. Dates are set by each host temple and can change, so we confirm yours before you pay anything.</p>
      </div>

      <ol class="cc-cal cc-mt-l">
        <?php foreach ( $cc_cal as $cc_entry ) : ?>
          <?php
          $cc_fest = $cc_entry['fest'];
          $cc_ev   = $cc_entry['event'];
          ?>
          <li class="cc-cal__item<?php echo $cc_ev ? '' : ' is-tba'; ?>" data-anim="fade-up">
            <?php if ( $cc_ev ) : ?>
              <time class="cc-cal__date" datetime="<?php echo esc_attr( $cc_ev['start'] ); ?>">
                <span class="cc-cal__month"><?php echo esc_html( cc_festival_day( 'M', $cc_ev['start'] ) ); ?></span>
                <span class="cc-cal__day"><?php echo esc_html( cc_festival_day( 'j', $cc_ev['start'] ) . ( $cc_ev['start'] === $cc_ev['end'] ? '' : '–' . cc_festival_day( 'j', $cc_ev['end'] ) ) ); ?></span>
              </time>
            <?php else : ?>
              <span class="cc-cal__date"><span class="cc-cal__month">Date</span><span class="cc-cal__day">TBA</span></span>
            <?php endif; ?>
            <div class="cc-cal__body">
              <h3 class="cc-cal__title"><?php echo esc_html( $cc_ev ? $cc_ev['name'] : $cc_fest['title'] ); ?></h3>
              <p class="cc-cal__when"><?php echo esc_html( $cc_ev ? cc_festival_range( $cc_ev ) . ( $cc_ev['note'] ? ' · ' . $cc_ev['note'] : '' ) : 'To be announced · ' . $cc_fest['typical'] ); ?></p>
              <p class="cc-cal__place"><?php echo esc_html( $cc_fest['place'] ); ?></p>
            </div>
            <a class="cc-btn cc-cal__btn" href="#festival-booking" data-book-fest="<?php echo esc_attr( $cc_entry['key'] ); ?>" data-book-type="seat">Register Interest
              <?php echo $cc_arrow; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ol>

      <dl class="cc-cal__info" data-anim="fade-up">
        <div><dt>Seats</dt><dd>One seat, several seats or the whole 56-seat coach</dd></div>
        <div><dt>Pickup</dt><dd>From Calgary, or choose another pickup city on the form</dd></div>
        <div><dt>Confirmation</dt><dd>We call or email within one business day with timings</dd></div>
        <div><dt>Payment</dt><dd>Nothing to pay until we have confirmed your trip</dd></div>
      </dl>

      <h3 class="cc-h3 cc-cal__more" data-anim="fade-up">About each festival</h3>
      <div class="cc-festlist cc-mt-m">
        <?php foreach ( $cc_fests as $cc_fest ) : ?>
          <?php $cc_has_photo = ! empty( $cc_fest['img'] ) && cc_img_exists( $cc_fest['img'] ); ?>
          <article class="cc-festrow" id="<?php echo esc_attr( $cc_fest['slug'] ); ?>" data-anim="fade-up" style="--fest-a:<?php echo esc_attr( $cc_fest['a'] ); ?>;--fest-b:<?php echo esc_attr( $cc_fest['b'] ); ?>">
            <div class="cc-festrow__media<?php echo $cc_has_photo ? ' has-photo' : ''; ?>">
              <?php if ( $cc_has_photo ) : ?>
                <img src="<?php echo esc_url( cc_img( $cc_fest['img'] ) ); ?>" alt="" loading="lazy">
              <?php endif; ?>
              <span class="cc-festrow__status is-<?php echo esc_attr( $cc_fest['status'] ); ?>"><?php echo esc_html( cc_festival_status_label( $cc_fest ) ); ?></span>
            </div>

            <div class="cc-festrow__body">
              <p class="cc-fest__place"><?php echo esc_html( $cc_fest['place'] ); ?></p>
              <h3 class="cc-festrow__title"><?php echo esc_html( $cc_fest['title'] ); ?></h3>
              <p class="cc-festrow__text"><?php echo esc_html( $cc_fest['text'] ); ?></p>

              <dl class="cc-festrow__facts">
                <div>
                  <dt><?php echo $cc_ico['date']; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?> Dates</dt>
                  <dd>
                    <?php $cc_evs = cc_festival_events( $cc_fest ); ?>
                    <?php foreach ( $cc_evs as $cc_ev ) : ?>
                      <span class="cc-festrow__when"><?php echo esc_html( cc_festival_range( $cc_ev ) ); ?>
                        <?php if ( count( $cc_evs ) > 1 ) : ?>
                          <span class="cc-festrow__hint"><?php echo esc_html( $cc_ev['name'] ); ?></span>
                        <?php endif; ?>
                      </span>
                    <?php endforeach; ?>
                    <?php if ( ! $cc_evs ) : ?>
                      To be announced <span class="cc-festrow__hint"><?php echo esc_html( $cc_fest['typical'] ); ?></span>
                    <?php endif; ?>
                  </dd>
                </div>
                <div>
                  <dt><?php echo $cc_ico['time']; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?> Departs</dt>
                  <dd><?php echo esc_html( $cc_fest['depart'] ? $cc_fest['depart'] : 'Calgary — time confirmed with dates' ); ?></dd>
                </div>
                <div>
                  <dt><?php echo $cc_ico['return']; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?> Returns</dt>
                  <dd><?php echo esc_html( $cc_fest['return'] ? $cc_fest['return'] : 'Confirmed with dates' ); ?></dd>
                </div>
                <div>
                  <dt><?php echo $cc_ico['coach']; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?> Coach</dt>
                  <dd><?php echo esc_html( $cc_fest['coaches'] ); ?></dd>
                </div>
              </dl>

              <div class="cc-festrow__actions">
                <a class="cc-btn" href="#festival-booking" data-book-fest="<?php echo esc_attr( cc_festival_key( $cc_fest ) ); ?>" data-book-type="seat">Reserve a Seat
                  <?php echo $cc_arrow; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
                </a>
                <a class="cc-btn cc-btn--ghost" href="#festival-booking" data-book-fest="<?php echo esc_attr( cc_festival_key( $cc_fest ) ); ?>" data-book-type="coach">Book the Whole Coach</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ======================= BOOKING FORM ======================= -->
  <section class="cc-section cc-section--sand" id="festival-booking">
    <div class="cc-container">
      <div class="cc-contact" data-anim="fade-up">
        <div class="cc-contact__aside">
          <p class="cc-eyebrow cc-eyebrow--light">Festival booking</p>
          <h2 class="cc-contact__title">Reserve a seat, <span class="cc-accent">or the whole coach.</span></h2>
          <p class="cc-lead cc-lead--light">Tell us which festival and how many are travelling. We hold your seats and confirm pickup, timings and payment within one business day.</p>

          <div class="cc-contact__list">
            <a class="cc-cinfo" href="tel:<?php echo esc_attr( cc_detail( 'phone' ) ); ?>">
              <span class="cc-cinfo__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16.5v2.8a1.7 1.7 0 01-1.9 1.7 17 17 0 01-7.4-2.6 16.6 16.6 0 01-5.1-5.1A17 17 0 013.9 5.9 1.7 1.7 0 015.6 4h2.8a1.7 1.7 0 011.7 1.5c.1 1 .3 1.9.6 2.8a1.7 1.7 0 01-.4 1.8L9.2 11.2a13.6 13.6 0 005.1 5.1l1.1-1.1a1.7 1.7 0 011.8-.4c.9.3 1.8.5 2.8.6a1.7 1.7 0 011.5 1.7z"/></svg></span>
              <span><span class="cc-cinfo__label">Call us</span><span class="cc-cinfo__value"><?php cc_the_detail( 'phone_display' ); ?></span></span>
            </a>
            <a class="cc-cinfo" href="mailto:<?php echo esc_attr( cc_detail( 'email' ) ); ?>">
              <span class="cc-cinfo__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5l8.5 6 8.5-6"/></svg></span>
              <span><span class="cc-cinfo__label">Email</span><span class="cc-cinfo__value"><?php cc_the_detail( 'email' ); ?></span></span>
            </a>
          </div>
        </div>

        <div class="cc-contact__form">
          <h3 class="cc-form__title">Festival coach booking</h3>
          <form data-demo-form data-festival-form novalidate>
            <div class="cc-form__grid">
              <div class="cc-field cc-field--full">
                <label for="f-festival">Festival</label>
                <select id="f-festival" name="festival" required>
                  <option value="">Choose a festival</option>
                  <?php foreach ( $cc_cal as $cc_entry ) : ?>
                    <option value="<?php echo esc_attr( $cc_entry['key'] ); ?>"><?php
                      echo esc_html( cc_festival_label( $cc_entry ) . ' (' . ( $cc_entry['event'] ? cc_festival_range( $cc_entry['event'] ) : 'date to be announced' ) . ')' );
                    ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="cc-field cc-field--full">
                <span class="cc-field__label" id="f-type-label">I would like to</span>
                <div class="cc-choice" role="radiogroup" aria-labelledby="f-type-label">
                  <label class="cc-choice__opt"><input type="radio" name="booking_type" value="seat" checked> <span>Reserve seats</span></label>
                  <label class="cc-choice__opt"><input type="radio" name="booking_type" value="coach"> <span>Book the whole coach</span></label>
                </div>
              </div>
              <div class="cc-field">
                <label for="f-seats">Number of seats</label>
                <input id="f-seats" name="seats" type="number" min="1" max="56" placeholder="e.g. 4" required>
              </div>
              <div class="cc-field">
                <label for="f-pickup">Pickup city</label>
                <select id="f-pickup" name="pickup"><?php cc_the_pickup_options(); ?></select>
              </div>
              <div class="cc-field">
                <label for="f-name">Full name</label>
                <input id="f-name" name="name" type="text" placeholder="Your name" required>
              </div>
              <div class="cc-field">
                <label for="f-phone">Phone</label>
                <input id="f-phone" name="phone" type="tel" placeholder="403-000-0000" required>
              </div>
              <div class="cc-field cc-field--full">
                <label for="f-email">Email</label>
                <input id="f-email" name="email" type="email" placeholder="you@email.com" required>
              </div>
              <div class="cc-field cc-field--full">
                <label for="f-notes">Anything we should know?</label>
                <textarea id="f-notes" name="notes" placeholder="Group name, food preferences, accessibility needs, preferred pickup time…"></textarea>
              </div>
            </div>
            <div class="cc-form__foot">
              <p class="cc-form__note">No payment now — we confirm first.</p>
              <button class="cc-btn" type="submit">Send Booking Request
                <?php echo $cc_arrow; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
              </button>
            </div>
            <p class="cc-form__status" role="status"></p>
          </form>
        </div>
      </div>
    </div>
  </section>
