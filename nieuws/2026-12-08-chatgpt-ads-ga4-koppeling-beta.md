---
title: ChatGPT Ads Manager kan nu GA4-data inlezen (beta)
slug: chatgpt-ads-ga4-koppeling-beta
excerpt: OpenAI test een koppeling tussen Google Analytics 4 en Ads Manager; toegang loopt via je accountmanager en conversies blijven uit de Pixel en Conversions API komen.
bron_naam: OpenAI Help Center
bron_url: https://help.openai.com/en/articles/20001562-connect-google-analytics-4-to-openai-ads-manager
---
OpenAI heeft een helpartikel gepubliceerd over een nieuwe koppeling tussen Google Analytics 4 en OpenAI Ads Manager. De functie staat in beta en is alleen op aanvraag beschikbaar. Het artikel is onlangs bijgewerkt en noemt geen landen, dus of Nederlandse adverteerders al mee kunnen doen, is niet duidelijk.

## Wat verandert er?

Je kunt één GA4-property aan je Ads Manager-account koppelen. OpenAI krijgt daarmee alleen-lezen toegang tot geaggregeerde rapporten uit die property: datums, eventnamen en aantallen, bron/medium, campagnenamen, aantallen key events en aankoopomzet. Bij het koppelen worden de laatste 30 volledige dagen ingelezen, daarna komt er dagelijks nieuwe data bij.

OpenAI gebruikt die gegevens om attributie te vergelijken en, waar je account daarvoor in aanmerking komt, voor campagne-optimalisatie. Belangrijk om te weten: de GA4-totalen gaan over al je verkeersbronnen, niet alleen over ChatGPT-advertenties. OpenAI schrijft letterlijk dat deze cijfers "aren't campaign conversion counts or ROAS". Campagneconversies blijven dus komen uit de OpenAI Pixel en de Conversions API.

Verder gelden een paar voorwaarden:
- per advertentieaccount één GA4-koppeling met één property;
- het Google-account waarmee je koppelt heeft minimaal Viewer-rechten op de property nodig;
- door te koppelen geef je OpenAI toestemming onder de Advertising Terms en bevestig je dat je de benodigde meldingen, toestemmingen en rechtsgronden hebt.

## Wat moet je nu doen?

Wil je meedoen, vraag dan je accountmanager bij OpenAI om early access. Het helpartikel noemt geen andere manier om toegang te krijgen.

Ga je koppelen, check dan eerst je privacyverklaring en cookiebanner. Je deelt GA4-data met een nieuwe partij, en die verantwoordelijkheid legt OpenAI expliciet bij jou als adverteerder.

Laat de Pixel en Conversions API gewoon staan. De GA4-koppeling is een extra vergelijkingsbron en vervangt de conversiemeting niet. Gebruik de GA4-cijfers vooral om te zien hoe ChatGPT-verkeer zich verhoudt tot je andere kanalen, en stuur je biedingen op de conversies die Ads Manager zelf meet.
