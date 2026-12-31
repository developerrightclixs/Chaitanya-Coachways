<?php
/**
 * LocalBusiness structured data.
 *
 * Built from the Customizer business details so the markup can never drift
 * from what the footer and contact page display.
 *
 * Note on ratings: the static build hard-coded "4.9 from 128 reviews" into the
 * JSON-LD. Publishing an unverified aggregateRating is a real risk — Google
 * treats it as a review-snippet violation when it cannot be corroborated — so
 * the rating is OFF by default here and must be filled in deliberately under
 * Appearance → Customize → Business details → Rating.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

/**
 * Output LocalBusiness JSON-LD on the front page.
 */
function cc_local_business_schema() {
	if ( ! is_front_page() ) {
		return;
	}

	/**
	 * Allow an SEO plugin to own the schema instead.
	 *
	 * Rank Math and Yoast both emit their own LocalBusiness block; returning
	 * false here avoids shipping two competing graphs on one page.
	 *
	 * @param bool $output Whether to output the theme's schema.
	 */
	if ( ! apply_filters( 'cc_output_schema', ! cc_seo_plugin_active() ) ) {
		return;
	}

	$schema = array(
		'@context'     => 'https://schema.org',
		'@type'        => 'LocalBusiness',
		'name'         => get_bloginfo( 'name' ),
		'description'  => get_bloginfo( 'description' ),
		'url'          => home_url( '/' ),
		'telephone'    => cc_detail( 'phone' ),
		'email'        => cc_detail( 'email' ),
		'foundingDate' => '1994',
		'address'      => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => cc_detail( 'street' ),
			'addressLocality' => 'Calgary',
			'addressRegion'   => 'AB',
			'addressCountry'  => 'CA',
		),
		'openingHours' => 'Mo-Su 00:00-23:59',
		'areaServed'   => array(
			array(
				'@type' => 'Country',
				'name'  => 'Canada',
			),
			array(
				'@type' => 'Country',
				'name'  => 'United States',
			),
		),
	);

	if ( cc_slogan() ) {
		$schema['slogan'] = cc_slogan();
	}

	$logo = get_theme_mod( 'custom_logo' );
	if ( $logo ) {
		$src = wp_get_attachment_image_src( (int) $logo, 'full' );
		if ( $src ) {
			$schema['logo']  = $src[0];
			$schema['image'] = $src[0];
		}
	}

	// Only emitted once the client confirms real figures.
	$rating = (float) get_theme_mod( 'cc_rating_value', 0 );
	$count  = (int) get_theme_mod( 'cc_rating_count', 0 );

	if ( $rating > 0 && $count > 0 ) {
		$schema['aggregateRating'] = array(
			'@type'       => 'AggregateRating',
			'ratingValue' => (string) $rating,
			'bestRating'  => '5',
			'ratingCount' => (string) $count,
		);
	}

	/**
	 * Filter the full schema array before output.
	 *
	 * @param array $schema Schema graph.
	 */
	$schema = apply_filters( 'cc_local_business_schema', $schema );

	echo "\n<script type=\"application/ld+json\">" .
		wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) .
		"</script>\n";
}
add_action( 'wp_head', 'cc_local_business_schema', 30 );

/**
 * Is a schema-emitting SEO plugin active?
 *
 * @return bool
 */
function cc_seo_plugin_active() {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/**
 * Rating controls, kept beside the other business details.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function cc_customize_rating( $wp_customize ) {
	$wp_customize->add_setting(
		'cc_rating_value',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'cc_rating_value',
		array(
			'label'       => __( 'Average rating (e.g. 4.9)', 'chaitanya-coachways' ),
			'description' => __( 'Leave empty unless the figure is verifiable from a public review profile. An unverifiable rating in structured data can trigger a Google manual action.', 'chaitanya-coachways' ),
			'section'     => 'cc_business',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'cc_rating_count',
		array(
			'default'           => '',
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'cc_rating_count',
		array(
			'label'   => __( 'Number of reviews', 'chaitanya-coachways' ),
			'section' => 'cc_business',
			'type'    => 'number',
		)
	);
}
add_action( 'customize_register', 'cc_customize_rating', 20 );
