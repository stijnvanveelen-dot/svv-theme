<?php
/**
 * Landingspagina gratis Google Bedrijfsprofiel-check (/google-check/).
 * Bestemmings-URL voor de Google Ads-campagne. Formulier: svv_form( 'gbpcheck' ), zie inc/google-check.php.
 */
defined( 'ABSPATH' ) || exit;
get_header();

$img   = get_template_directory_uri() . '/assets/img/';
$check = '<svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l4 4 10-10"/></svg>';
$items = array(
	array( 'Je plek in Google Maps', 'Op de zoekwoorden van jouw klanten, in jouw plaats, naast je naaste concurrenten.' ),
	array( 'Reviews', 'Hoeveel, hoe recent en of je reageert. Google weegt dat zwaarder mee dan veel ondernemers denken.' ),
	array( 'Categorie, diensten en foto\'s', 'De instellingen die bepalen voor welke zoekopdrachten je überhaupt in beeld komt.' ),
	array( 'Openingstijden en contact', 'Kloppen ze, en kan een klant vanuit Google meteen bellen of een afspraak maken.' ),
);
$faqs = array(
	array( 'Wat kost de check?', 'Niets. Wil je daarna hulp bij het verbeteren, dan hoor je vooraf wat dat kost.' ),
	array( 'Heb je mijn wachtwoord nodig?', 'Nee. Voor de check gebruik ik alleen wat iedereen in Google kan zien.' ),
	array( 'Hoe snel hoor ik iets?', 'Binnen twee werkdagen, per mail en daarna even telefonisch.' ),
);
?>

<section class="svv-hero svv-gbp-hero">
	<span class="svv-gbp-hero__dot" aria-hidden="true"></span>
	<div class="svv-container svv-gbp-hero__in">
		<div class="svv-gbp-hero__text">
			<p class="svv-gbp-pill">Gratis profielcheck</p>
			<h1 class="svv-display svv-display--md">Jouw Google Bedrijfsprofiel wordt steeds belangrijker. <span class="svv-gbp-blue">Laat hem daarom gratis checken.</span></h1>
			<p class="svv-lead">Heel veel mensen zoeken dagelijks in Google Maps. Jij vast ook? Verschijnt jouw bedrijf daar niet tijdens hun zoektocht, dan gaat de klant naar de buren. En sinds november kun je Maps in Nederland zelfs gewoon vragen waar je moet zijn. Laten we samen kijken hoe je profiel beter kan.</p>
			<ul class="svv-gbp-usps">
				<li><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput ?>Kost niets</li>
				<li><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput ?>Geen inloggegevens nodig</li>
				<li><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput ?>Met de hand bekeken</li>
			</ul>
		</div>
		<div class="svv-gbp-formcard" id="check">
			<h2>Vraag je check aan</h2>
			<?php echo svv_form( 'gbpcheck' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</div>
</section>

<section class="svv-section">
	<div class="svv-container svv-gbp-split">
		<div>
			<h2 class="svv-h2">Wat er in de check zit.</h2>
			<ol class="svv-gbp-steps">
				<?php foreach ( $items as $i => $it ) : ?>
					<li><span><?php echo (int) $i + 1; ?></span><div><strong><?php echo esc_html( $it[0] ); ?></strong><p><?php echo esc_html( $it[1] ); ?></p></div></li>
				<?php endforeach; ?>
			</ol>
		</div>
		<div class="svv-gbp-result" aria-label="Voorbeeld van de uitkomst">
			<p class="svv-gbp-result__label">Voorbeeld van de uitkomst</p>
			<h3>Garage De Vries · Lelystad</h3>
			<p class="svv-gbp-result__score"><strong>64</strong><span>/ 100</span></p>
			<dl>
				<div><dt>Positie in Maps op "apk lelystad"</dt><dd>7</dd></div>
				<div><dt>Reviews (laatste 12 maanden)</dt><dd>9</dd></div>
				<div><dt>Gereageerd op reviews</dt><dd>20%</dd></div>
				<div class="is-key"><dt>Belangrijkste verbeterpunt</dt><dd>Hoofdcategorie</dd></div>
			</dl>
			<p class="svv-gbp-result__note">Fictief voorbeeld.</p>
		</div>
	</div>
</section>

<section class="svv-section svv-section--stone" id="over">
	<div class="svv-container svv-gbp-about">
		<span class="svv-gbp-about__img"><span class="svv-gbp-about__circle" aria-hidden="true"></span><span class="svv-gbp-about__mask"><img src="<?php echo esc_url( $img . 'stijn-portret.webp' ); ?>" alt="Stijn van Veelen" width="330" height="319" loading="lazy"></span></span>
		<div>
			<h2 class="svv-h2">Over mij.</h2>
			<p class="svv-lead">Vijftien jaar digital marketing, sales en commerciële leiding. Mijn eigen platforms, zoals <?php echo svv_platform_links(); // phpcs:ignore WordPress.Security.EscapeOutput ?>, zijn mijn proeftuin: wat daar in Google werkt, pas ik toe bij klanten.</p>
		</div>
	</div>
</section>

<section class="svv-section" id="vragen">
	<div class="svv-container svv-gbp-faq">
		<h2 class="svv-h2">Vragen.</h2>
		<?php foreach ( $faqs as $f ) : ?>
			<div class="svv-gbp-faq__item"><strong><?php echo esc_html( $f[0] ); ?></strong><p><?php echo esc_html( $f[1] ); ?></p></div>
		<?php endforeach; ?>
		<a class="svv-btn svv-btn--lg" href="#check">Naar het formulier</a>
	</div>
</section>

<?php
get_footer();
