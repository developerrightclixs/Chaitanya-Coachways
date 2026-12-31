<?php
/**
 * Shipped content for the "contact" page.
 *
 * Generated from the approved static build. Rendered by page.php only while
 * the page has no content of its own — edit the page in Elementor or the
 * block editor and your version takes over permanently.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- ======================= PAGE HERO ======================= -->
  <section class="cc-phero">
    <div class="cc-container">
      <div class="cc-phero__inner">
        <nav class="cc-crumbs" aria-label="Breadcrumb">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span aria-hidden="true">·</span> <span aria-current="page">Contact</span>
        </nav>
        <p class="cc-eyebrow" data-anim="fade-up">Contact us</p>
        <h1 class="cc-phero__title" data-anim="fade-up" data-delay="90">Tell us where <span class="cc-accent">you are going.</span></h1>
        <p class="cc-lead" data-anim="fade-up" data-delay="160">Share your dates and group size and we will send a clear, no-obligation quote within one business day. Dispatch answers the phone around the clock.</p>
      </div>
    </div>
  </section>

  <!-- ======================= CONTACT FORM ======================= -->
  <section class="cc-section cc-section--cream">
    <div class="cc-container">
      <div class="cc-contact" data-anim="fade-up">
        <div class="cc-contact__aside">
          <p class="cc-eyebrow cc-eyebrow--light">Reach us</p>
          <h2 class="cc-contact__title">However you <span class="cc-accent">prefer.</span></h2>
          <p class="cc-lead cc-lead--light">Call for a same-day ballpark, or send the form for a written, itemised quote.</p>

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

        <div class="cc-contact__form" id="contact-form">
          <h2 class="cc-form__title">Request a free quote</h2>
          <form data-demo-form novalidate>
            <div class="cc-form__grid">
              <div class="cc-field">
                <label for="c-name">Full name</label>
                <input id="c-name" name="name" type="text" placeholder="Your name" required>
              </div>
              <div class="cc-field">
                <label for="c-phone">Phone</label>
                <input id="c-phone" name="phone" type="tel" placeholder="403-000-0000" required>
              </div>
              <div class="cc-field">
                <label for="c-email">Email</label>
                <input id="c-email" name="email" type="email" placeholder="you@email.com" required>
              </div>
              <div class="cc-field">
                <label for="c-service">Service</label>
                <select id="c-service" name="service">
                  <option>Charter Bus</option>
                  <option>Shuttle Bus</option>
                  <option>Tours</option>
                  <option>Not sure yet</option>
                </select>
              </div>
              <div class="cc-field cc-field--full">
                <label for="c-event">Festival or event</label>
                <select id="c-event" name="event" data-event-date="c-date" aria-describedby="c-event-when"><?php cc_the_event_options(); ?></select>
                <p class="cc-field__hint" id="c-event-when" role="status"></p>
              </div>
              <div class="cc-field">
                <label for="c-date">Travel date</label>
                <input id="c-date" name="date" type="text" data-date placeholder="Select date">
              </div>
              <div class="cc-field">
                <label for="c-pax">Passengers</label>
                <input id="c-pax" name="passengers" type="number" min="1" placeholder="Number of passengers">
              </div>
              <div class="cc-field">
                <label for="c-pickup">Pickup city</label>
                <select id="c-pickup" name="pickup"><?php cc_the_pickup_options(); ?></select>
              </div>
              <div class="cc-field">
                <label for="c-dest">Destination</label>
                <input id="c-dest" name="destination" type="text" placeholder="Banff, AB">
              </div>
              <div class="cc-field cc-field--full">
                <label for="c-details">Trip details</label>
                <textarea id="c-details" name="details" placeholder="Pickup, destination, timing and anything else we should know…"></textarea>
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

  <!-- ======================= MAP + HOURS ======================= -->
  <section class="cc-section cc-section--sand" style="padding-top:0">
    <div class="cc-container">
      <div class="cc-featrow">
        <div>
          <p class="cc-eyebrow" data-anim="fade-up">Find us</p>
          <h2 class="cc-h2 cc-mt-m" data-anim="fade-up" data-delay="90">Calgary, Alberta — <span class="cc-accent">and on the road.</span></h2>
          <p class="cc-lead cc-mt-m" data-anim="fade-up" data-delay="140">Our office is in northwest Calgary and our coaches run across Alberta, British Columbia and Saskatchewan. Visits are by appointment — call ahead and we will make sure someone is there.</p>
          <ul class="cc-checklist cc-mt-m" data-stagger="90">
            <li data-anim="fade-up"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.2"/><path d="M8 12.4l2.6 2.6L16 9.6"/></svg><span><strong>Dispatch:</strong> 24 hours, 7 days a week</span></li>
            <li data-anim="fade-up"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.2"/><path d="M8 12.4l2.6 2.6L16 9.6"/></svg><span><strong>Quotes &amp; bookings:</strong> Monday to Friday, 8 a.m. – 6 p.m.</span></li>
            <li data-anim="fade-up"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.2"/><path d="M8 12.4l2.6 2.6L16 9.6"/></svg><span><strong>Office visits:</strong> by appointment</span></li>
          </ul>
        </div>
        <div class="cc-featrow__media" data-anim="fade-up" data-delay="100">
          <div class="cc-map">
            <iframe
              title="Map showing Chaitanya Coachways, 134 Royal Birkdale Cres. NW, Calgary, Alberta"
              src="https://www.google.com/maps?q=134%20Royal%20Birkdale%20Cres%20NW%2C%20Calgary%2C%20AB&output=embed"
              loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ======================= FAQ ======================= -->
  <section class="cc-section cc-section--cream">
    <div class="cc-container">
      <div class="cc-center">
        <p class="cc-eyebrow" data-anim="fade-up">Quick answers</p>
        <h2 class="cc-h2 cc-mt-m" data-anim="fade-up" data-delay="90">Before you <span class="cc-accent">write to us.</span></h2>
      </div>

      <div class="cc-acc cc-mt-l" data-stagger="80">
        <div class="cc-acc__item" data-anim="fade-up">
          <button class="cc-acc__btn" type="button" aria-expanded="false">How quickly will I hear back?
            <span class="cc-acc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span>
          </button>
          <div class="cc-acc__panel"><div><p>Within one business day for a written quote. If your trip is in the next 48 hours, call <?php cc_the_detail( 'phone_display' ); ?> instead — dispatch is staffed around the clock.</p></div></div>
        </div>
        <div class="cc-acc__item" data-anim="fade-up">
          <button class="cc-acc__btn" type="button" aria-expanded="false">What should I include in my request?
            <span class="cc-acc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span>
          </button>
          <div class="cc-acc__panel"><div><p>Dates, pickup point, destination and roughly how many are travelling. Anything else — equipment, timing windows, accessibility needs — helps, but is not required to get a first number.</p></div></div>
        </div>
        <div class="cc-acc__item" data-anim="fade-up">
          <button class="cc-acc__btn" type="button" aria-expanded="false">Can you accommodate accessibility needs?
            <span class="cc-acc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span>
          </button>
          <div class="cc-acc__panel"><div><p>Tell us what your group needs when you request the quote and we will confirm what we can provide for your dates, including boarding assistance and mobility-aid storage.</p></div></div>
        </div>
      </div>
    </div>
  </section>
