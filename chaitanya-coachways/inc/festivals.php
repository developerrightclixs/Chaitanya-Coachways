<?php
/**
 * Festival coach schedule — the data behind the Festival Coaches page
 * (content/festivals.php).
 *
 * EDIT HERE each season. Every festival has:
 *  - events    One entry per festival date, once the host temple publishes it:
 *              start / end as YYYY-MM-DD, name, and an optional note (hours).
 *              Events drop off the calendar by themselves the day after they
 *              end. With no upcoming event the page shows "Date to be announced".
 *  - typical   When it usually falls, shown until a date is set.
 *  - depart    Departure point and time, e.g. "Calgary · Thu 25 March, 6:00 a.m.".
 *  - return    Return time, e.g. "Calgary · Tue 30 March, evening".
 *  - coaches   What is running, e.g. "2 × 56-seat Prevost luxury coaches".
 *  - status    open | limited | full | interest
 *  - seats     Seats still free (shown when status is open or limited), or ''.
 *
 * The 2027 dates were taken from the organisers' own pages in December 2026:
 * festivalofcolorsusa.com, newvrindaban.com and the New Raman Reti 2027
 * calendar on alachuatemple.com. Check them again before selling seats.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

/**
 * Upcoming festivals, in calendar order.
 *
 * @return array[]
 */
function cc_festivals() {
	$festivals = array(
		array(
			'slug'    => 'holi-spanish-fork',
			'city'    => 'Spanish Fork',
			'title'   => 'Festival of Colors — Holi',
			'place'   => 'Sri Sri Radha Krishna Temple, Spanish Fork, Utah',
			'typical' => 'Usually late March or early April',
			'events'  => array(
				array( 'start' => '2027-03-27', 'end' => '2027-03-28', 'name' => 'Festival of Colors — Holi', 'note' => 'Sat 10 a.m. – 5 p.m., Sun 11 a.m. – 4 p.m.' ),
			),
			'depart'  => '',
			'return'  => '',
			'coaches' => '56-seat Prevost luxury coach',
			'status'  => 'interest',
			'seats'   => '',
			'text'    => 'One of North America’s largest Holi celebrations. Colour, kirtan and thousands welcoming spring together.',
			'img'     => 'fest-holi.jpg',
			'a'       => '#F6B93B',
			'b'       => '#E0547C',
		),
		array(
			'slug'    => 'rathayatra-san-francisco',
			'city'    => 'San Francisco',
			'title'   => 'Rathayatra — Festival of Chariots',
			'place'   => 'Golden Gate Park, San Francisco, California',
			'typical' => 'Usually a Sunday in July or August',
			'events'  => array(),
			'depart'  => '',
			'return'  => '',
			'coaches' => '56-seat Prevost luxury coach',
			'status'  => 'interest',
			'seats'   => '',
			'text'    => 'The chariot procession and free feast in the city where Rathayatra was first held outside India, in 1967 — with Pacific-coast sightseeing on the way.',
			'img'     => 'fest-rathayatra.jpg',
			'a'       => '#FFD28A',
			'b'       => '#E8795B',
		),
		array(
			'slug'    => 'new-vrindaban',
			'city'    => 'New Vrindaban',
			'title'   => 'New Vrindaban Festivals',
			'place'   => 'Palace of Gold, Moundsville, West Virginia',
			'typical' => 'Several festivals, spring to autumn',
			'events'  => array(
				array( 'start' => '2027-03-22', 'end' => '2027-03-22', 'name' => 'Gaura Purnima', 'note' => '' ),
				array( 'start' => '2027-03-27', 'end' => '2027-03-29', 'name' => 'Gaura Prema Festival', 'note' => '' ),
				array( 'start' => '2027-04-14', 'end' => '2027-04-14', 'name' => 'Rama Navami', 'note' => '' ),
				array( 'start' => '2027-05-19', 'end' => '2027-05-19', 'name' => 'Nrsimha Chaturdasi', 'note' => '' ),
			),
			'depart'  => '',
			'return'  => '',
			'coaches' => '56-seat Prevost luxury coach',
			'status'  => 'interest',
			'seats'   => '',
			'text'    => 'Festival of Colors, 24-hour kirtan, Janmashtami and Rathayatra in the West Virginia hills. Overnight legs, with stops planned around the programme.',
			'img'     => 'fest-new-vrindaban.jpg',
			'a'       => '#FBC65A',
			'b'       => '#C9731B',
		),
		array(
			'slug'    => 'kirtan-festivals',
			'city'    => '',
			'title'   => 'Kirtan Festivals',
			'place'   => 'Temples across North America',
			'typical' => 'Different temples through the year',
			'events'  => array(),
			'depart'  => '',
			'return'  => '',
			'coaches' => '56-seat Prevost luxury coach',
			'status'  => 'interest',
			'seats'   => '',
			'text'    => 'Days and nights of devotional chanting, with a flexible return and a rested driver — not one waiting on the clock.',
			'img'     => 'fest-kirtan-group.jpg',
			'a'       => '#F6B93B',
			'b'       => '#DD8F03',
		),
		array(
			'slug'    => 'alachua',
			'city'    => 'Alachua',
			'title'   => 'Alachua Festivals',
			'place'   => 'New Raman Reti, Alachua, Florida',
			'typical' => 'Several festivals through the year',
			'events'  => array(
				array( 'start' => '2027-08-25', 'end' => '2027-08-25', 'name' => 'Sri Krishna Janmashtami', 'note' => '' ),
				array( 'start' => '2027-11-26', 'end' => '2027-11-27', 'name' => 'Festival of the Holy Name', 'note' => '' ),
			),
			'depart'  => '',
			'return'  => '',
			'coaches' => '56-seat Prevost luxury coach',
			'status'  => 'interest',
			'seats'   => '',
			'text'    => 'Janmashtami in late summer and the Festival of the Holy Name in late November — a natural pairing with a longer southern sightseeing route.',
			'img'     => 'fest-alachua.jpg',
			'a'       => '#A8D5B5',
			'b'       => '#5E9E73',
		),
	);

	/**
	 * Filter the festival schedule.
	 *
	 * @param array[] $festivals Festivals.
	 */
	return (array) apply_filters( 'cc_festivals', $festivals );
}

/**
 * Human label for a festival's booking status.
 *
 * @param array $fest Festival.
 * @return string
 */
function cc_festival_status_label( $fest ) {
	switch ( $fest['status'] ) {
		case 'open':
			return $fest['seats'] ? sprintf( '%s seats available', $fest['seats'] ) : 'Seats available';
		case 'limited':
			return $fest['seats'] ? sprintf( 'Only %s seats left', $fest['seats'] ) : 'Limited seats';
		case 'full':
			return 'Coach full — join the waitlist';
		default:
			return 'Registering interest';
	}
}

/**
 * A festival's events that have not finished yet, soonest first.
 *
 * @param array $fest Festival.
 * @return array[]
 */
function cc_festival_events( $fest ) {
	$today  = wp_date( 'Y-m-d' );
	$events = array();
	foreach ( isset( $fest['events'] ) ? (array) $fest['events'] : array() as $event ) {
		if ( empty( $event['start'] ) ) {
			continue;
		}
		$event['end'] = empty( $event['end'] ) ? $event['start'] : $event['end'];
		if ( $event['end'] >= $today ) {
			$events[] = $event + array( 'name' => $fest['title'], 'note' => '' );
		}
	}
	usort( $events, 'cc_festival_sort' );
	return $events;
}

/**
 * Sort callback: by start date, then by end date.
 *
 * @param array $a Event.
 * @param array $b Event.
 * @return int
 */
function cc_festival_sort( $a, $b ) {
	return strcmp( $a['start'] . $a['end'], $b['start'] . $b['end'] );
}

/**
 * Format one date part without shifting it between time zones.
 *
 * @param string $format Date format.
 * @param string $date   YYYY-MM-DD.
 * @return string
 */
function cc_festival_day( $format, $date ) {
	$utc = new DateTimeZone( 'UTC' );
	return wp_date( $format, ( new DateTimeImmutable( $date, $utc ) )->getTimestamp(), $utc );
}

/**
 * "Sat 27 – Sun 28 March 2027", or "Mon 22 March 2027" for a single day.
 *
 * @param array $event Event.
 * @return string
 */
function cc_festival_range( $event ) {
	$last = cc_festival_day( 'D j F Y', $event['end'] );
	if ( $event['start'] === $event['end'] ) {
		return $last;
	}
	$same = substr( $event['start'], 0, 7 ) === substr( $event['end'], 0, 7 );
	return cc_festival_day( $same ? 'D j' : 'D j F', $event['start'] ) . ' – ' . $last;
}

/**
 * The calendar: every upcoming event in date order, then the festivals whose
 * next date has not been announced.
 *
 * @return array[] Each with key, fest and event (event is null when unannounced).
 */
function cc_festival_calendar() {
	$dated = array();
	$later = array();
	foreach ( cc_festivals() as $fest ) {
		$events = cc_festival_events( $fest );
		foreach ( $events as $event ) {
			$dated[] = array(
				'key'   => $fest['slug'] . ':' . $event['start'],
				'fest'  => $fest,
				'event' => $event,
			);
		}
		if ( ! $events ) {
			$later[] = array(
				'key'   => $fest['slug'],
				'fest'  => $fest,
				'event' => null,
			);
		}
	}
	usort(
		$dated,
		function ( $a, $b ) {
			return cc_festival_sort( $a['event'], $b['event'] );
		}
	);
	return array_merge( $dated, $later );
}

/**
 * The booking form's value for a festival's next event.
 *
 * @param array $fest Festival.
 * @return string
 */
function cc_festival_key( $fest ) {
	$events = cc_festival_events( $fest );
	return $events ? $fest['slug'] . ':' . $events[0]['start'] : $fest['slug'];
}

/**
 * Print a festival's next date.
 *
 * @param string $slug Festival slug.
 */
function cc_the_festival_date( $slug ) {
	foreach ( cc_festivals() as $fest ) {
		if ( $fest['slug'] !== $slug ) {
			continue;
		}
		$events = cc_festival_events( $fest );
		echo esc_html( $events ? 'Next: ' . $events[0]['name'] . ', ' . cc_festival_range( $events[0] ) : 'Next date to be announced' );
	}
}

/**
 * Name and city of a calendar entry, e.g. "Gaura Purnima, New Vrindaban".
 *
 * @param array $entry Entry from cc_festival_calendar().
 * @return string
 */
function cc_festival_label( $entry ) {
	$name = $entry['event'] ? $entry['event']['name'] : $entry['fest']['title'];
	return $name . ( $entry['fest']['city'] ? ', ' . $entry['fest']['city'] : '' );
}

/**
 * Print the contact form's event options. main.js copies data-start into the
 * travel date and shows data-when underneath the dropdown.
 */
function cc_the_event_options() {
	echo '<option value="">Choose an event (optional)</option>';
	foreach ( cc_festival_calendar() as $entry ) {
		printf(
			'<option value="%1$s" data-start="%2$s" data-when="%3$s">%4$s</option>',
			esc_attr( $entry['key'] ),
			esc_attr( $entry['event'] ? $entry['event']['start'] : '' ),
			esc_attr( $entry['event'] ? 'Event date: ' . cc_festival_range( $entry['event'] ) : 'Date to be announced. ' . $entry['fest']['typical'] . '.' ),
			esc_html( cc_festival_label( $entry ) )
		);
	}
}
