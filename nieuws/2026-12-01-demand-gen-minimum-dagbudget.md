---
title: Demand Gen-campagnes vereisen ook in Google Ads zelf een dagbudget van minimaal 5 dollar
slug: demand-gen-minimum-dagbudget
excerpt: Google Ads blokkeert nu ook in de interface nieuwe Demand Gen-campagnes en budgetwijzigingen onder een gemiddeld dagbudget van 5 dollar, na de API-regel van 1 april 2026.
bron_naam: Google Ads Help – Create a Demand Gen campaign
bron_url: https://support.google.com/google-ads/answer/13695389?hl=en
---
Demand Gen-campagnes met een gemiddeld dagbudget onder 5 dollar kun je niet meer publiceren of aanpassen in Google Ads. Sinds 1 april 2026 gold die ondergrens al voor wie via de Google Ads API werkt. De Google Ads Help-pagina over het aanmaken van een Demand Gen-campagne meldt nu dat de grens ook in de gewone interface wordt afgedwongen. Een datum waarop dat inging, staat er niet bij.

## Wat verandert er?

Volgens de helppagina hanteert Demand Gen een minimum van 5 dollar als gemiddeld dagbudget. Vul je minder in, dan kun je een nieuw campagneconcept niet publiceren. Bij een bestaande campagne kun je een budgetwijziging onder die grens niet opslaan.

In de aankondiging voor de API uit februari schreef Google dat het om 5 dollar gaat **of het equivalent in lokale valuta**. Een bedrag in euro noemt Google niet. Daarnaast meldde Google toen dat bestaande campagnes onder het minimum gewoon blijven draaien. De controle volgt pas zodra je het budget, de startdatum of de einddatum wijzigt. Ook campagnes met een totaalbudget over een vaste periode vallen eronder, omdat het gaat om het gemiddelde per dag.

**Geldt dit voor Nederland?** Google noemt geen landen en geen uitzonderingen. De regel staat in de algemene handleiding zonder beperking tot een markt, maar een expliciete bevestiging voor Nederland ontbreekt.

## Wat moet je nu doen?

- Loop je Demand Gen-campagnes na op dagbudgetten onder ongeveer 5 dollar in euro. Die blijven lopen, maar bij de eerstvolgende aanpassing moet het budget omhoog.
- Bij campagnes met een totaalbudget: deel het budget door het aantal dagen. Een korte looptijd verlengen kan het daggemiddelde onder de grens duwen.
- Testte je Demand Gen met kleine bedragen, neem de hogere ondergrens dan mee in je planning voor 2027.
- Werk je met scripts of tools die budgetten via de API aanpassen, vang dan de foutmelding `BUDGET_BELOW_DAILY_MINIMUM` af.

Meer details over de API-kant staan in de [aankondiging op de Google Ads Developer Blog](https://developers.google.com/ads/blog/posts/2026/02/minimum-budget-requirement-for-demand).
