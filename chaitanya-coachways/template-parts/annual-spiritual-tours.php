<?php
/**
 * Annual Spiritual Tours — home page section above the festival cards.
 *
 * The close-up is taken from the main photo, so both show the same people at
 * the same festival and place. Keep that in mind when replacing either one.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

$cc_next = cc_festival_calendar();
$cc_next = $cc_next[0];
?>
<!-- ======================= ANNUAL SPIRITUAL TOURS ======================= -->
  <section class="cc-section cc-section--cream" id="annual-spiritual-tours" aria-labelledby="annual-spiritual-tours-title">
    <div class="cc-container">
      <div class="cc-annual">
        <div class="cc-annual__text">
          <p class="cc-eyebrow" data-anim="fade-up">One event, every background</p>
          <h2 class="cc-h2 cc-mt-m" id="annual-spiritual-tours-title" data-anim="fade-up" data-delay="90">Annual <span class="cc-accent">Spiritual Tours</span></h2>
          <p class="cc-lead cc-mt-m" data-anim="fade-up" data-delay="160">People of different faiths and communities travel on the same coach, join the same celebration and come home together. Everyone is welcome, whether the festival is your own tradition or your first time.</p>
          <div class="cc-mt-m" data-anim="fade-up" data-delay="220">
            <a class="cc-btn cc-btn--lg" href="<?php echo esc_url( cc_page_url( 'contact' ) . '#contact-form' ); ?>">Register Interest
              <svg class="cc-btn__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>
            </a>
            <?php if ( $cc_next['event'] ) : ?>
              <p class="cc-cal__hint">Next on the calendar: <?php echo esc_html( $cc_next['event']['name'] . ', ' . cc_festival_range( $cc_next['event'] ) ); ?></p>
            <?php endif; ?>
          </div>
        </div>
        <div class="cc-annual__photos" data-anim="fade-up" data-delay="120">
          <img class="cc-annual__main" src="<?php echo esc_url( cc_img( 'prevost-festival-holi.jpg' ) ); ?>" alt="A mixed crowd of families and friends celebrating a Festival of Colors beside a Prevost coach" loading="lazy">
          <img class="cc-annual__inset" src="<?php echo esc_url( cc_img( 'festival-holi-closeup.jpg' ) ); ?>" alt="Close-up of parents, children and friends sharing coloured powder at the same festival" loading="lazy">
        </div>
      </div>
    </div>
  </section>
