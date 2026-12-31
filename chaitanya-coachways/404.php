<?php
/**
 * 404.
 *
 * Reproduces 404.html, with the three signpost cards pointing at real pages
 * where they exist and falling back to the home page where they do not.
 *
 * Overridden by an Elementor Pro 404 template when one is published.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) {
	get_footer();
	return;
}
?>

<section class="cc-404">
	<div class="cc-container">

		<p class="cc-404__num" data-anim="zoom-in">404</p>

		<h1 class="cc-h2 cc-mt-m" data-anim="fade-up" data-delay="120">
			<?php
			printf(
				/* translators: %s: the amber accent phrase. */
				esc_html__( 'This page took %s', 'chaitanya-coachways' ),
				'<span class="cc-accent">' . esc_html__( 'a different route.', 'chaitanya-coachways' ) . '</span>'
			);
			?>
		</h1>

		<p class="cc-lead cc-mt-m" data-anim="fade-up" data-delay="190" style="margin-inline:auto">
			<?php esc_html_e( 'The page you were looking for has moved or never existed. Let us get you back on the road.', 'chaitanya-coachways' ); ?>
		</p>

		<div class="cc-cta__actions cc-mt-l" data-anim="fade-up" data-delay="260" style="justify-content:center">
			<a class="cc-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Back to Home', 'chaitanya-coachways' ); ?>
				<svg class="cc-btn__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>
			</a>
			<a class="cc-btn cc-btn--ghost" href="<?php echo esc_url( cc_cta_url() ); ?>">
				<?php esc_html_e( 'Get a Quote', 'chaitanya-coachways' ); ?>
			</a>
		</div>

		<div class="cc-grid cc-3col cc-mt-l" data-stagger="110" style="text-align:left;max-width:900px;margin-inline:auto">

			<article class="cc-vcard" data-anim="fade-up">
				<span class="cc-vcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="12" rx="2"/><path d="M3 11h18M7 21h2m6 0h2"/></svg></span>
				<div>
					<h2 class="cc-vcard__title"><?php esc_html_e( 'Services', 'chaitanya-coachways' ); ?></h2>
					<p class="cc-vcard__text">
						<?php esc_html_e( 'Charter, shuttle and tours —', 'chaitanya-coachways' ); ?>
						<a href="<?php echo esc_url( cc_page_url( 'services' ) ); ?>" class="cc-link-arrow"><?php esc_html_e( 'see what we do', 'chaitanya-coachways' ); ?></a>.
					</p>
				</div>
			</article>

			<article class="cc-vcard" data-anim="fade-up">
				<span class="cc-vcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.6"/><path d="M12 7.4V12l3.2 2"/></svg></span>
				<div>
					<h2 class="cc-vcard__title"><?php esc_html_e( 'Pricing', 'chaitanya-coachways' ); ?></h2>
					<p class="cc-vcard__text">
						<?php esc_html_e( 'Starting rates and typical trips —', 'chaitanya-coachways' ); ?>
						<a href="<?php echo esc_url( cc_page_url( 'pricing' ) ); ?>" class="cc-link-arrow"><?php esc_html_e( 'see pricing', 'chaitanya-coachways' ); ?></a>.
					</p>
				</div>
			</article>

			<article class="cc-vcard" data-anim="fade-up">
				<span class="cc-vcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16.5v2.8a1.7 1.7 0 01-1.9 1.7 17 17 0 01-7.4-2.6 16.6 16.6 0 01-5.1-5.1A17 17 0 013.9 5.9 1.7 1.7 0 015.6 4h2.8a1.7 1.7 0 011.7 1.5c.1 1 .3 1.9.6 2.8a1.7 1.7 0 01-.4 1.8L9.2 11.2a13.6 13.6 0 005.1 5.1l1.1-1.1a1.7 1.7 0 011.8-.4c.9.3 1.8.5 2.8.6a1.7 1.7 0 011.5 1.7z"/></svg></span>
				<div>
					<h2 class="cc-vcard__title"><?php esc_html_e( 'Dispatch', 'chaitanya-coachways' ); ?></h2>
					<p class="cc-vcard__text">
						<?php esc_html_e( 'Open 24/7 —', 'chaitanya-coachways' ); ?>
						<a href="tel:<?php echo esc_attr( cc_detail( 'phone' ) ); ?>" class="cc-link-arrow"><?php cc_the_detail( 'phone_display' ); ?></a>.
					</p>
				</div>
			</article>

		</div>

		<div class="cc-mt-l" style="max-width:480px;margin-inline:auto" data-anim="fade-up" data-delay="320">
			<?php get_search_form(); ?>
		</div>

	</div>
</section>

<?php
get_footer();
