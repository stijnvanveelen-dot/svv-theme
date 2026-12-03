<?php
/**
 * Gratis Google Bedrijfsprofiel-check (/google-check/), dec 2026.
 *
 * - Pagina wordt één keer aangemaakt (slug google-check); inhoud in page-google-check.php.
 * - Formulier = svv_form( 'gbpcheck' ): aanvraag komt in wp-admin → Aanvragen + mail aan de beheerder.
 * - Aanvrager krijgt een bevestigingsmail.
 * - Status per aanvraag (open / afgehandeld) in de lijst Aanvragen, met knop "Afgehandeld".
 * - Elke werkdag rond 08:00 een herinnering met alle open Google-checks, met deadline (2 werkdagen).
 */

defined( 'ABSPATH' ) || exit;

define( 'SVV_GBP_SLUG', 'google-check' );

/* ---------- Pagina ---------- */

add_action( 'init', function () {
	if ( get_option( 'svv_gbp_page' ) ) {
		return;
	}
	$page = get_page_by_path( SVV_GBP_SLUG );
	$id   = $page ? $page->ID : wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Gratis Google Bedrijfsprofiel-check',
		'post_name'    => SVV_GBP_SLUG,
		'post_content' => '',
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		update_option( 'svv_gbp_page', (int) $id, false );
	}
}, 20 );

function svv_is_gbp() {
	return is_page( SVV_GBP_SLUG );
}
function svv_gbp_title() {
	return 'Gratis Google Bedrijfsprofiel-check – Stijn van Veelen';
}
function svv_gbp_desc() {
	return 'Laat je Google Bedrijfsprofiel gratis checken: je plek in Google Maps, reviews, categorie en contactgegevens. Binnen twee werkdagen de uitkomst, persoonlijk bekeken.';
}
add_filter( 'pre_get_document_title', function ( $title ) {
	return svv_is_gbp() ? svv_gbp_title() : $title;
}, 26 );
foreach ( array( 'wpseo_title', 'wpseo_opengraph_title' ) as $svv_hook ) {
	add_filter( $svv_hook, function ( $title ) {
		return svv_is_gbp() ? svv_gbp_title() : $title;
	}, 26 );
}
foreach ( array( 'wpseo_metadesc', 'wpseo_opengraph_desc' ) as $svv_hook ) {
	add_filter( $svv_hook, function ( $desc ) {
		return svv_is_gbp() ? svv_gbp_desc() : $desc;
	}, 26 );
}

/* ---------- Werkdagen ---------- */

/** Datum (d-m-Y) over $n werkdagen vanaf nu (of vanaf $from), weekenden overgeslagen. */
function svv_workdays_from_now( $n, $from = null ) {
	$tz = wp_timezone();
	$d  = $from ? new DateTime( $from, $tz ) : new DateTime( 'now', $tz );
	while ( $n > 0 ) {
		$d->modify( '+1 day' );
		if ( (int) $d->format( 'N' ) < 6 ) {
			--$n;
		}
	}
	return $d->format( 'd-m-Y' );
}

/* ---------- Bevestiging aan de aanvrager ---------- */

add_action( 'svv_lead_created', function ( $lead_id, $data ) {
	if ( 'gbpcheck' !== ( $data['type'] ?? '' ) || ! is_email( $data['email'] ?? '' ) ) {
		return;
	}
	$to   = get_option( 'admin_email' );
	$body = "Hoi,\n\nDank je voor je aanvraag. Het Google Bedrijfsprofiel van {$data['org']} in {$data['city']} staat op de lijst. Binnen twee werkdagen, uiterlijk " . svv_workdays_from_now( 2 ) . ", krijg je de uitkomst per mail. Daarna bel ik je even om hem door te lopen.\n\nInloggegevens zijn niet nodig: voor de check gebruik ik alleen wat iedereen in Google kan zien.\n\nGroet,\nStijn van Veelen\nstijnvanveelen.nl";
	wp_mail( $data['email'], 'Je Google-check is aangevraagd', $body, array( 'Reply-To: ' . $to ) );
}, 10, 2 );

/* ---------- Status in wp-admin ---------- */

add_filter( 'manage_svv_lead_posts_columns', function ( $cols ) {
	$cols['svv_status'] = 'Status';
	return $cols;
} );
add_action( 'manage_svv_lead_posts_custom_column', function ( $col, $id ) {
	if ( 'svv_status' !== $col ) {
		return;
	}
	$st   = get_post_meta( $id, 'svv_status', true );
	$done = 'done' === $st;
	if ( '' === $st ) {
		echo '–';
		return;
	}
	echo $done ? '<span style="color:#1E7A46">Afgehandeld</span>' : '<strong>Open</strong>';
	if ( 'gbpcheck' === get_post_meta( $id, 'svv_type', true ) && ! $done ) {
		echo '<br><small>uiterlijk ' . esc_html( svv_workdays_from_now( 2, get_post_field( 'post_date', $id ) ) ) . '</small>';
	}
}, 10, 2 );

add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( 'svv_lead' !== $post->post_type ) {
		return $actions;
	}
	$done = 'done' === get_post_meta( $post->ID, 'svv_status', true );
	$url  = wp_nonce_url( admin_url( 'admin-post.php?action=svv_lead_status&id=' . $post->ID . '&to=' . ( $done ? 'open' : 'done' ) ), 'svv_lead_status_' . $post->ID );
	$actions['svv_status'] = '<a href="' . esc_url( $url ) . '">' . ( $done ? 'Weer open zetten' : 'Afgehandeld' ) . '</a>';
	return $actions;
}, 10, 2 );

add_action( 'admin_post_svv_lead_status', function () {
	$id = (int) ( $_GET['id'] ?? 0 );
	if ( ! $id || ! current_user_can( 'edit_post', $id ) || ! wp_verify_nonce( (string) ( $_GET['_wpnonce'] ?? '' ), 'svv_lead_status_' . $id ) ) {
		wp_die( 'Geen toegang.' );
	}
	$to = 'done' === ( $_GET['to'] ?? '' ) ? 'done' : 'open';
	update_post_meta( $id, 'svv_status', $to );
	if ( 'done' === $to ) {
		update_post_meta( $id, 'svv_done_at', current_time( 'mysql' ) );
	}
	wp_safe_redirect( wp_get_referer() ?: admin_url( 'edit.php?post_type=svv_lead' ) );
	exit;
} );

/* ---------- Dagelijkse herinnering ---------- */

add_action( 'init', function () {
	if ( wp_next_scheduled( 'svv_gbp_reminder' ) ) {
		return;
	}
	$next = new DateTime( 'tomorrow 08:00', wp_timezone() );
	wp_schedule_event( $next->getTimestamp(), 'daily', 'svv_gbp_reminder' );
} );

function svv_gbp_open_leads() {
	return get_posts( array(
		'post_type'   => 'svv_lead',
		'post_status' => 'any',
		'numberposts' => 50,
		'orderby'     => 'date',
		'order'       => 'ASC',
		'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array( 'key' => 'svv_type', 'value' => 'gbpcheck' ),
			array( 'key' => 'svv_status', 'value' => 'open' ),
		),
	) );
}

add_action( 'svv_gbp_reminder', function () {
	if ( (int) wp_date( 'N' ) > 5 ) {
		return; // Geen herinnering in het weekend.
	}
	$leads = svv_gbp_open_leads();
	if ( ! $leads ) {
		return;
	}
	$today = wp_date( 'Y-m-d' );
	$lines = array();
	foreach ( $leads as $l ) {
		$due   = svv_workdays_from_now( 2, $l->post_date );
		$late  = DateTime::createFromFormat( 'd-m-Y', $due, wp_timezone() )->format( 'Y-m-d' ) < $today;
		$lines[] = ( $late ? 'TE LAAT – ' : '' ) . get_post_meta( $l->ID, 'svv_org', true ) . ' (' . get_post_meta( $l->ID, 'svv_city', true ) . ')'
			. ' · uiterlijk ' . $due
			. ' · ' . get_post_meta( $l->ID, 'svv_email', true )
			. ( get_post_meta( $l->ID, 'svv_phone', true ) ? ' · ' . get_post_meta( $l->ID, 'svv_phone', true ) : '' );
	}
	$body = 'Open Google-checks (' . count( $leads ) . "):\n\n- " . implode( "\n- ", $lines ) . "\n\nAfhandelen: " . admin_url( 'edit.php?post_type=svv_lead' ) . "\nKlik bij een aanvraag op \"Afgehandeld\", dan verdwijnt hij uit deze herinnering.";
	wp_mail( get_option( 'admin_email' ), '[stijnvanveelen.nl] Herinnering: ' . count( $leads ) . ' open Google-check' . ( count( $leads ) > 1 ? 's' : '' ), $body );
} );
