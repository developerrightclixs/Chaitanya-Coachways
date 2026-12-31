<?php
/**
 * Header.
 *
 * If Elementor Pro has a published Header template, it renders instead of the
 * markup below and this file stops after wp_body_open().
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="cc-skip" href="#main"><?php esc_html_e( 'Skip to content', 'chaitanya-coachways' ); ?></a>

<?php
// Elementor Pro Theme Builder header, when one is published.
if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'header' ) ) {
	// Rendered by Elementor.
} else {
	?>

	<!-- ======================= HEADER ======================= -->
	<header class="cc-header">
		<div class="cc-container cc-header__inner">

			<a class="cc-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: site name. */ __( '%s — home', 'chaitanya-coachways' ), get_bloginfo( 'name' ) ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php
					$logo_id = (int) get_theme_mod( 'custom_logo' );
					echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'cc-logo__img', 'alt' => '' ) );
					?>
				<?php else : ?>
					<svg class="cc-logo__mark" viewBox="0 7 36 24" aria-hidden="true">
						<path d="M18 30C10.4 30.8 4.3 27.4 1.4 21.0 8.6 20.4 14.7 23.7 18 30Z" fill="#FBC65A"/>
						<path d="M18 30C25.6 30.8 31.7 27.4 34.6 21.0 27.4 20.4 21.3 23.7 18 30Z" fill="#FBC65A"/>
						<path d="M18 30C11.1 25.9 7.6 19.6 8.3 12.8 13.6 16.6 17 22.6 18 30Z" fill="#F6B93B"/>
						<path d="M18 30C24.9 25.9 28.4 19.6 27.7 12.8 22.4 16.6 19 22.6 18 30Z" fill="#F6B93B"/>
						<path d="M18 30C13.7 23.7 13.7 16.2 18 8.4 22.3 16.2 22.3 23.7 18 30Z" fill="#F2A007"/>
					</svg>
					<span>
						<span class="cc-logo__word"><?php echo esc_html( cc_logo_word() ); ?></span>
						<span class="cc-logo__sub"><?php echo esc_html( cc_logo_sub() ); ?></span>
						<?php if ( cc_slogan() ) : ?>
							<span class="cc-logo__tag"><?php echo esc_html( cc_slogan() ); ?></span>
						<?php endif; ?>
					</span>
				<?php endif; ?>
			</a>

			<nav class="cc-nav" aria-label="<?php esc_attr_e( 'Primary', 'chaitanya-coachways' ); ?>">
				<?php cc_flat_menu( 'primary' ); ?>
			</nav>

			<div class="cc-header__cta">
				<a class="cc-header__phone" href="tel:<?php echo esc_attr( cc_detail( 'phone' ) ); ?>">
					<span class="cc-header__phone-ico" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6.4 3.6h3.2l1.6 4-2 1.3a12.4 12.4 0 005.9 5.9l1.3-2 4 1.6v3.2a1.8 1.8 0 01-2 1.8A16.6 16.6 0 014.6 5.6a1.8 1.8 0 011.8-2z"/></svg>
					</span>
					<span class="cc-header__phone-body">
						<span class="cc-header__phone-label"><?php esc_html_e( 'Dispatch &middot; 24/7', 'chaitanya-coachways' ); ?></span>
						<strong><?php cc_the_detail( 'phone_display' ); ?></strong>
					</span>
				</a>

				<a class="cc-btn" href="<?php echo esc_url( cc_cta_url() ); ?>">
					<?php echo esc_html( get_theme_mod( 'cc_cta_text', __( 'Get a Quote', 'chaitanya-coachways' ) ) ); ?>
					<svg class="cc-btn__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>
				</a>

				<button class="cc-burger" type="button" aria-label="<?php esc_attr_e( 'Open menu', 'chaitanya-coachways' ); ?>" aria-expanded="false" aria-controls="cc-drawer">
					<span></span><span></span><span></span>
				</button>
			</div>

		</div>
	</header>

	<div class="cc-drawer" id="cc-drawer" aria-hidden="true">
		<nav class="cc-drawer__nav" aria-label="<?php esc_attr_e( 'Mobile', 'chaitanya-coachways' ); ?>">
			<?php cc_flat_menu( has_nav_menu( 'mobile' ) ? 'mobile' : 'primary' ); ?>
		</nav>

		<div class="cc-drawer__foot">
			<div>
				<span><?php cc_the_detail( 'hours' ); ?></span>
				<strong><a href="tel:<?php echo esc_attr( cc_detail( 'phone' ) ); ?>"><?php cc_the_detail( 'phone_display' ); ?></a></strong>
			</div>
			<div>
				<span><?php esc_html_e( 'Email', 'chaitanya-coachways' ); ?></span>
				<strong><a href="mailto:<?php echo esc_attr( cc_detail( 'email' ) ); ?>"><?php cc_the_detail( 'email' ); ?></a></strong>
			</div>
			<div>
				<span><?php echo esc_html( cc_detail( 'street' ) . ', ' . cc_detail( 'city' ) ); ?></span>
			</div>
		</div>
	</div>

	<?php
}
?>

<main id="main">
