<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-os',
	'excerpt' => 'Kitzhen er et opslagsværk over køkkenudstyr fra danske webshops med købsguides og priser. Læs, hvem der driver siden, og hvad du kan forvente af den.',
	'labels'  => [ 'more' => 'Se profil og artikler', 'owner' => 'Ejer', 'editor' => 'Ansvarlig redaktør', 'shops' => 'Butikker, vi samarbejder med', 'shops_url' => '/vores-butikker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">Skal gryden have tyk bund? Er den dyre kniv bedre end den til det halve? Kitzhen er til dig, der hellere vil købe køkkenudstyr én gang end tre.</p>

<h2>Hvad finder du på Kitzhen?</h2>
<p>Siden er delt i to. Den ene del er et katalog med gryder, knive, køkkenmaskiner, grill og service fra <a href="/vores-butikker/">vores partnerbutikker</a>, hvor pris og lager følger butikkernes egne tal. Den anden del er <a href="/koebsguide/">købsguider</a>, der hjælper dig fra "jeg mangler en stegepande" til en kort liste med navngivne modeller.</p>
<p>Selve handlen sker altid i butikken. Vi viser vejen, men pakker ikke noget ned.</p>

<h2>Personen bag siden</h2>
{WHO}
<p>Kitzhen begyndte som en blog om køkkenudstyr. I 2026 byggede Frederik Jensen den om, så guiderne og butikkernes varer nu hænger sammen. Han er redaktør og driver siden gennem sin virksomhed Mondae.</p>

<h2>Tre ting, vi gerne vil være ærlige om</h2>
<p><strong>Vi har ikke stået med udstyret i hånden.</strong> Valgene i guiderne bygger på produktdata, pris og andres anmeldelser, når de findes. Metoden er beskrevet under <a href="/saadan-vaelger-vi-produkter/">Sådan vælger vi produkter</a>.</p>
<p><strong>Vi får provision.</strong> Klikker du videre og handler, betaler butikken os en andel. Prisen for dig er den samme. Det kan du læse mere om i <a href="/saadan-tjener-vi-penge/">Sådan tjener vi penge</a>.</p>
<p><strong>AI skriver med.</strong> Den laver udkast til guider og produkttekster ud fra butikkernes oplysninger. Frederik Jensen er ansvarlig for indholdet.</p>

<h2>Skriv til os</h2>
<p>Vi vil gerne høre fra dig, hvis noget er forkert eller mangler. Adressen er {MAIL}. Spørgsmål til en pakke eller en reklamation skal sendes til den butik, du har købt hos.</p>
{FACTS}
HTML,
];
