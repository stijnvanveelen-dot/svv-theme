---
title: ChatGPT Ads-productfeeds importeer je via CSV, URL of SFTP, en producten verlopen na twee weken
slug: chatgpt-ads-productfeed-importeren-en-verlopen
excerpt: OpenAI heeft onlangs de handleiding voor productfeedcampagnes bijgewerkt, met drie importmethodes en een houdbaarheid van twee weken per product.
bron_naam: OpenAI Help Center – Create Campaigns from Product Feeds
bron_url: https://help.openai.com/en/articles/20001268-create-campaigns-from-product-feeds
---
OpenAI heeft de handleiding voor productfeedcampagnes in Ads Manager deze maand bijgewerkt. Daarin staat hoe je een feed aanmaakt en vult, en dat geüploade producten na twee weken verlopen. Wie met een eenmalige upload werkt, ziet zijn producten dus vanzelf uit de campagne verdwijnen.

## Wat verandert er?

Een feed maak je aan via het tabblad **Tools**, onder **Feeds** en **Create Feed**. Daarna kies je in het menu van die feed hoe de producten binnenkomen:

- **CSV of TXT uploaden**, volgens OpenAI geschikt om te beginnen of voor af en toe een handmatige update.
- **Hosted URL**, een vast HTTPS-adres waar je feed staat.
- **SFTP**, bedoeld voor teams die uploads van server naar server automatiseren.

Na het importeren kan de verwerking een paar minuten tot een paar uur duren. Fouten zie je terug in de uploadgeschiedenis. Vervolgens kies je bij een nieuwe campagne het type "Product feed", koppel je de feed aan een advertentiegroep en stel je filters en een advertentietemplate in.

Belangrijk is de houdbaarheid: producten verlopen na twee weken. OpenAI raadt daarom een hosted URL of geautomatiseerde SFTP-uploads aan. Verder blijft gelden dat feedproducten tijdens de bèta alleen in advertenties verschijnen en niet in gewone ChatGPT-antwoorden.

OpenAI noemt in dit artikel geen landen. Of alle importmethodes al voor Nederlandse accounts openstaan, staat er niet bij.

## Wat moet je nu doen?

- Draai je productfeedcampagnes op een handmatige CSV-upload, zet dan een terugkerende herinnering of stap over op een hosted URL.
- Check na elke import de uploadgeschiedenis op afgekeurde regels.
- Gebruik het veld `ads_metadata` om producten te groeperen, bijvoorbeeld op productlijn, zodat je per advertentiegroep gerichter kunt filteren.
- Houd er rekening mee dat het tabblad Products leeg kan lijken tot de levering start. Rapportage kan tot zeven uur achterlopen.

Lees de volledige stappen in de [handleiding van OpenAI](https://help.openai.com/en/articles/20001268-create-campaigns-from-product-feeds).
