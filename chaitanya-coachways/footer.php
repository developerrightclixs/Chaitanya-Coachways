<?php
/**
 * Footer.
 *
 * Overridden by an Elementor Pro Footer template when one is published.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<?php
if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'footer' ) ) {
	// Rendered by Elementor.
} else {
	?>

	<!-- ======================= FOOTER ======================= -->
	<footer class="cc-footer">
		<div class="cc-container">

			<h2 class="cc-footer__big" data-anim="fade-up">
				<?php
				echo wp_kses_post(
					get_theme_mod( 'cc_footer_headline', 'Go in peace. <span class="cc-accent">Arrive on time.</span>' )
				);
				?>
			</h2>

			<?php
			$cc_quotes = cc_footer_quotes();
			$cc_thanks = (string) get_theme_mod( 'cc_footer_thanks', __( 'Thank you for stopping in.', 'chaitanya-coachways' ) );
			?>
			<?php if ( $cc_quotes || $cc_thanks ) : ?>
				<div class="cc-footer__words" data-anim="fade-up">
					<?php if ( $cc_quotes ) : ?>
						<div class="cc-fquotes" data-quotes>
							<?php foreach ( $cc_quotes as $cc_i => $cc_q ) : ?>
								<figure class="cc-fquote<?php echo 0 === $cc_i ? ' is-active' : ''; ?>"<?php echo 0 === $cc_i ? '' : ' aria-hidden="true"'; ?>>
									<blockquote><p>&ldquo;<?php echo esc_html( $cc_q['text'] ); ?>&rdquo;</p></blockquote>
									<?php if ( $cc_q['by'] ) : ?>
										<figcaption>&mdash; <?php echo esc_html( $cc_q['by'] ); ?></figcaption>
									<?php endif; ?>
								</figure>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php if ( $cc_thanks ) : ?>
						<p class="cc-footer__thanks"><?php echo esc_html( $cc_thanks ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="cc-footer__cols">

				<div class="cc-footer__brand">
					<h3><?php bloginfo( 'name' ); ?></h3>
					<?php if ( cc_slogan() ) : ?>
						<p class="cc-footer__slogan"><?php echo esc_html( cc_slogan() ); ?></p>
					<?php endif; ?>
					<p>
						<?php
						echo esc_html(
							get_theme_mod( 'cc_footer_blurb', 'Charter bus, shuttle bus, tour and festival travel services from Calgary, Alberta — across Canada and the United States. Family operated since 1994.' )
						);
						?>
					</p>
					<?php cc_social_links(); ?>
				</div>

				<?php if ( has_nav_menu( 'footer-company' ) ) : ?>
					<nav aria-label="<?php esc_attr_e( 'Company', 'chaitanya-coachways' ); ?>">
						<p class="cc-footer__head"><?php esc_html_e( 'Company', 'chaitanya-coachways' ); ?></p>
						<?php cc_footer_menu( 'footer-company' ); ?>
					</nav>
				<?php endif; ?>

				<?php if ( has_nav_menu( 'footer-services' ) ) : ?>
					<nav aria-label="<?php esc_attr_e( 'Services', 'chaitanya-coachways' ); ?>">
						<p class="cc-footer__head"><?php esc_html_e( 'Services', 'chaitanya-coachways' ); ?></p>
						<?php cc_footer_menu( 'footer-services' ); ?>
					</nav>
				<?php endif; ?>

				<div>
					<p class="cc-footer__head"><?php esc_html_e( 'Contact', 'chaitanya-coachways' ); ?></p>
					<ul class="cc-footer__list">
						<li><a href="tel:<?php echo esc_attr( cc_detail( 'phone' ) ); ?>"><?php cc_the_detail( 'phone_display' ); ?></a></li>
						<li><a href="mailto:<?php echo esc_attr( cc_detail( 'email' ) ); ?>"><?php cc_the_detail( 'email' ); ?></a></li>
						<li><span><?php cc_the_detail( 'street' ); ?></span></li>
						<li><span><?php cc_the_detail( 'city' ); ?></span></li>
					</ul>
				</div>

			</div>

			<div class="cc-footer__bar">
				<p>
					<?php
					// No literal full stop after the name: it already ends in
					// "Inc." for this client, and "Inc.." reads as a typo.
					?>
					&copy; <span data-year><?php echo esc_html( gmdate( 'Y' ) ); ?></span>
					<?php echo esc_html( rtrim( get_bloginfo( 'name' ), '.' ) ); ?>.
					<?php echo wp_kses_post( get_theme_mod( 'cc_footer_credit', 'Design &amp; developed by premium web agency.' ) ); ?>
				</p>

				<?php if ( has_nav_menu( 'footer-legal' ) ) : ?>
					<p class="cc-footer__legal">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer-legal',
								'container'      => false,
								'items_wrap'     => '%3$s',
								'depth'          => 1,
								'walker'         => new CC_Flat_Nav_Walker(),
								'fallback_cb'    => false,
							)
						);
						?>
					</p>
				<?php endif; ?>
			</div>

		</div>
	</footer>

	<button class="cc-totop" type="button" aria-label="<?php esc_attr_e( 'Back to top', 'chaitanya-coachways' ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
	</button>

	<?php
}
?>

<?php wp_footer(); ?>
</body>
</html>
