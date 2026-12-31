<?php
/**
 * Customizer — business details, social links and footer copy.
 *
 * Everything the client is likely to change but that does not belong in page
 * content lives here, so none of it has to be hunted down across templates.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register panels, sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function cc_customize_register( $wp_customize ) {

	/* --------------------------------------------------------------
	 * Business details
	 * ------------------------------------------------------------ */
	$wp_customize->add_section(
		'cc_business',
		array(
			'title'       => __( 'Business details', 'chaitanya-coachways' ),
			'priority'    => 30,
			'description' => __( 'Phone, email and address. These feed the header, drawer, footer and the LocalBusiness structured data in one place.', 'chaitanya-coachways' ),
		)
	);

	$fields = array(
		'cc_phone'         => array(
			'label'   => __( 'Phone — dial value', 'chaitanya-coachways' ),
			'default' => '+14038508446',
			'type'    => 'text',
			'sanitize' => 'cc_sanitize_phone',
		),
		'cc_phone_display' => array(
			'label'    => __( 'Phone — as displayed', 'chaitanya-coachways' ),
			'default'  => '403-850-8446',
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'cc_email'         => array(
			'label'    => __( 'Email', 'chaitanya-coachways' ),
			'default'  => 'kuehndavid108@gmail.com',
			'type'     => 'email',
			'sanitize' => 'sanitize_email',
		),
		'cc_street'        => array(
			'label'    => __( 'Street address', 'chaitanya-coachways' ),
			'default'  => '134 Royal Birkdale Cres. NW',
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'cc_city'          => array(
			'label'    => __( 'City / province', 'chaitanya-coachways' ),
			'default'  => 'Calgary, Alberta',
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'cc_hours'         => array(
			'label'    => __( 'Hours line', 'chaitanya-coachways' ),
			'default'  => 'Call dispatch, 24/7',
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
	);

	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $field['sanitize'],
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field['label'],
				'section' => 'cc_business',
				'type'    => $field['type'],
			)
		);
	}

	/* --------------------------------------------------------------
	 * Social links
	 * ------------------------------------------------------------ */
	$wp_customize->add_section(
		'cc_social',
		array(
			'title'       => __( 'Social links', 'chaitanya-coachways' ),
			'priority'    => 31,
			'description' => __( 'Leave a field empty to hide that icon. Empty is the default — the footer shows no dead links.', 'chaitanya-coachways' ),
		)
	);

	foreach ( array(
		'cc_social_facebook'  => __( 'Facebook URL', 'chaitanya-coachways' ),
		'cc_social_instagram' => __( 'Instagram URL', 'chaitanya-coachways' ),
		'cc_social_linkedin'  => __( 'LinkedIn URL', 'chaitanya-coachways' ),
	) as $id => $label ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			$id,
			array(
				'label'   => $label,
				'section' => 'cc_social',
				'type'    => 'url',
			)
		);
	}

	/* --------------------------------------------------------------
	 * Footer
	 * ------------------------------------------------------------ */
	$wp_customize->add_section(
		'cc_footer',
		array(
			'title'    => __( 'Footer', 'chaitanya-coachways' ),
			'priority' => 32,
		)
	);

	$wp_customize->add_setting(
		'cc_footer_headline',
		array(
			'default'           => 'Go in peace. <span class="cc-accent">Arrive on time.</span>',
			'sanitize_callback' => 'wp_kses_post',
		)
	);

	$wp_customize->add_control(
		'cc_footer_headline',
		array(
			'label'       => __( 'Footer headline', 'chaitanya-coachways' ),
			'description' => __( 'Wrap the amber italic part in &lt;span class="cc-accent"&gt;…&lt;/span&gt;.', 'chaitanya-coachways' ),
			'section'     => 'cc_footer',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'cc_footer_quotes',
		array(
			'default'           => cc_footer_quotes_default(),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);

	$wp_customize->add_control(
		'cc_footer_quotes',
		array(
			'label'       => __( 'Footer — rotating quotes', 'chaitanya-coachways' ),
			'description' => __( 'One quote per line, written as: Quote text | Author. They change every few seconds under the footer headline. Leave empty to hide.', 'chaitanya-coachways' ),
			'section'     => 'cc_footer',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'cc_footer_thanks',
		array(
			'default'           => 'Thank you for stopping in.',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'cc_footer_thanks',
		array(
			'label'   => __( 'Footer — sign-off line', 'chaitanya-coachways' ),
			'section' => 'cc_footer',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'cc_footer_blurb',
		array(
			'default'           => 'Charter bus, shuttle bus and tour services from Calgary, Alberta. Family operated since 1994.',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);

	$wp_customize->add_control(
		'cc_footer_blurb',
		array(
			'label'   => __( 'Footer blurb', 'chaitanya-coachways' ),
			'section' => 'cc_footer',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'cc_footer_credit',
		array(
			'default'           => 'Design &amp; developed by premium web agency.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);

	$wp_customize->add_control(
		'cc_footer_credit',
		array(
			'label'   => __( 'Credit line', 'chaitanya-coachways' ),
			'section' => 'cc_footer',
			'type'    => 'text',
		)
	);

	/* --------------------------------------------------------------
	 * Header CTA
	 * ------------------------------------------------------------ */
	$wp_customize->add_section(
		'cc_header',
		array(
			'title'    => __( 'Header', 'chaitanya-coachways' ),
			'priority' => 29,
		)
	);

	$wp_customize->add_setting(
		'cc_logo_word',
		array(
			'default'           => 'Chaitanya',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'cc_logo_word',
		array(
			'label'       => __( 'Logo — main word', 'chaitanya-coachways' ),
			'description' => __( 'The large Playfair word in the masthead. Ignored when a custom logo image is set under Site Identity.', 'chaitanya-coachways' ),
			'section'     => 'cc_header',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'cc_logo_sub',
		array(
			'default'           => 'Coachways',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'cc_logo_sub',
		array(
			'label'   => __( 'Logo — sub-line', 'chaitanya-coachways' ),
			'section' => 'cc_header',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'cc_slogan',
		array(
			'default'           => 'Every Town & Village',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'cc_slogan',
		array(
			'label'       => __( 'Slogan', 'chaitanya-coachways' ),
			'description' => __( 'Shown under the logo, in the homepage hero, in the footer and in the browser title of every page. Leave empty to hide it.', 'chaitanya-coachways' ),
			'section'     => 'cc_header',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'cc_hero_title_style',
		array(
			'default'           => 'sunset',
			'sanitize_callback' => 'cc_sanitize_hero_title_style',
		)
	);

	$wp_customize->add_control(
		'cc_hero_title_style',
		array(
			'label'       => __( 'Homepage title — lettering', 'chaitanya-coachways' ),
			'description' => __( 'The look of the large title on the homepage photo.', 'chaitanya-coachways' ),
			'section'     => 'cc_header',
			'type'        => 'select',
			'choices'     => cc_hero_title_styles(),
		)
	);

	$wp_customize->add_setting(
		'cc_cta_text',
		array(
			'default'           => 'Get a Quote',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'cc_cta_text',
		array(
			'label'   => __( 'CTA button text', 'chaitanya-coachways' ),
			'section' => 'cc_header',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'cc_cta_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		'cc_cta_url',
		array(
			'label'       => __( 'CTA button link', 'chaitanya-coachways' ),
			'description' => __( 'Defaults to the Contact page if left empty.', 'chaitanya-coachways' ),
			'section'     => 'cc_header',
			'type'        => 'url',
		)
	);

	// Live preview for the simple text bits.
	$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';
}
add_action( 'customize_register', 'cc_customize_register' );

/**
 * Lettering styles offered for the homepage title.
 *
 * @return string[] Style slug => label. The slug ends the .cc-hero__title-- class.
 */
function cc_hero_title_styles() {
	return array(
		'sunset' => __( 'Sunset inside the letters', 'chaitanya-coachways' ),
		'amber'  => __( 'Plain orange-yellow', 'chaitanya-coachways' ),
	);
}

/**
 * Keep the title style to one of the offered choices.
 *
 * @param string $value Raw value.
 * @return string
 */
function cc_sanitize_hero_title_style( $value ) {
	return array_key_exists( $value, cc_hero_title_styles() ) ? $value : 'sunset';
}

/**
 * The title style in use.
 *
 * @return string
 */
function cc_hero_title_style() {
	return cc_sanitize_hero_title_style( get_theme_mod( 'cc_hero_title_style', 'sunset' ) );
}

/**
 * Sanitize a tel: value — digits and a leading plus only.
 *
 * @param string $value Raw value.
 * @return string
 */
function cc_sanitize_phone( $value ) {
	$value = preg_replace( '/[^0-9+]/', '', (string) $value );

	return substr( $value, 0, 20 );
}

/**
 * The header CTA destination.
 *
 * @return string
 */
function cc_cta_url() {
	$url = get_theme_mod( 'cc_cta_url', '' );

	if ( $url ) {
		return $url;
	}

	$contact = get_page_by_path( 'contact' );

	return $contact ? get_permalink( $contact ) : home_url( '/contact/' );
}
