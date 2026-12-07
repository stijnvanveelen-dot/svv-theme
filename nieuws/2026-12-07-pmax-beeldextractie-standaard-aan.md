---
title: Nieuwe Performance Max-campagnes halen sinds 4 december standaard afbeeldingen van je website
slug: pmax-beeldextractie-standaard-aan
excerpt: Sinds 4 december 2026 staat beeldextractie aan in elke nieuwe Performance Max-campagne, ook als dynamische afbeeldingen op accountniveau uit staan.
bron_naam: Google Ads Developer Blog
bron_url: https://developers.google.com/ads/blog/posts/2026/10/upcoming-changes-to-image-extraction-in
---
Google heeft de standaardinstelling voor beeldextractie in Performance Max omgezet. Elke Performance Max-campagne die je sinds 4 december 2026 aanmaakt, mag automatisch afbeeldingen van je landingspagina's gebruiken in advertenties. Dat geldt voor campagnes die je via de interface, Google Ads Editor of de API aanmaakt. Google kondigde dit op 21 oktober aan op het blog voor API-ontwikkelaars en noemt geen landen, dus de wijziging raakt ook Nederlandse accounts.

## Wat verandert er?

Tot nu toe volgde een nieuwe campagne de accountinstelling voor dynamische afbeeldingen. Stond die uit, dan werden er ook in nieuwe campagnes geen afbeeldingen van je site gehaald. Dat verband is weg. Een nieuwe Performance Max-campagne krijgt nu op campagneniveau de status "opted in" voor beeldextractie, los van wat je op accountniveau hebt ingesteld.

Google scant daarbij je landingspagina's op afbeeldingen in hoge resolutie en zet die in op onder meer Zoeken, YouTube, Display, Discover, Gmail en Maps. Campagnes die al bestonden houden hun huidige instelling.

## Wat moet je nu doen?

Heb je dynamische afbeeldingen ooit bewust uitgezet, bijvoorbeeld vanwege merkrichtlijnen of beeldrechten, controleer dan elke Performance Max-campagne die je na 4 december hebt aangemaakt. Zet beeldextractie daar per campagne uit als je dat wilt. Doe dat ook bij elke nieuwe campagne die je vanaf nu opzet, want de accountinstelling beschermt je niet meer.

Werk je met de API of scripts, dan zit de instelling in asset_automation_settings met het type GENERATE_IMAGE_EXTRACTION en status OPTED_OUT. Let op: dat veld is een lijst die bij een update in zijn geheel wordt vervangen. Neem dus ook de andere automatiseringen mee, zoals tekstautomatisering, anders vallen die weg.

Laat je de extractie wel aan, kijk dan welke foto's van je site in aanmerking komen. Google raadt aan te controleren of je de rechten hebt op de afbeeldingen op je landingspagina's. Een verouderde productfoto of een stockbeeld zonder licentie kan zo ineens in een advertentie belanden.
