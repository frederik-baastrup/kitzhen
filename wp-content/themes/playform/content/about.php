<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-os',
	'excerpt' => 'Kitzhen er et opslagsværk over køkkenudstyr fra danske webshops med købsguides og priser. Læs, hvem der driver siden, og hvad du kan forvente af den.',
	'labels'  => [ 'more' => 'Se profil og artikler', 'owner' => 'Ejer', 'editor' => 'Ansvarlig redaktør', 'shops' => 'Butikker, vi samarbejder med', 'shops_url' => '/vores-butikker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">Kitzhen er et sted for alle, der holder af at lave mad. Vi samler køkkenudstyr fra flere danske webshops og hjælper dig med at finde det, der passer til dit køkken.</p>

<h2>Hvad er Kitzhen?</h2>
<p>Forestil dig en køkkenbutik, hvor hylderne er fyldt af mange forskellige forhandlere. På Kitzhen kan du gå på opdagelse i gryder, pander, knive, køkkenmaskiner, kaffeudstyr, grill og service og se, hvad tingene koster hos <a href="/vores-butikker/">de webshops, vi samarbejder med</a>.</p>
<p>Leder du efter noget bestemt, kan du sortere og filtrere dig frem. Vil du bare lade dig inspirere, er kategorierne et godt sted at begynde. Vi henter nye priser og lagertal hver dag.</p>

<h2>Købsguider til køkkenet</h2>
<p>Godt udstyr gør madlavningen sjovere, men det kan være svært at gennemskue forskellen på to pander, der ligner hinanden. Derfor skriver vi <a href="/koebsguide/">købsguider</a>, der forklarer materialer, størrelser og funktioner i et sprog, alle kan følge, og viser vores bud på de bedste valg.</p>

<h2>Historien og manden bag</h2>
{WHO}
<p>Kitzhen begyndte som en blog om køkkenudstyr. I 2026 blev siden bygget om, så guiderne og butikkernes varer nu hænger sammen. Frederik Jensen er redaktør og driver Kitzhen gennem sin virksomhed, Mondae.</p>

<h2>Når du vil købe</h2>
<p>Du handler altid direkte hos butikken, som også sørger for betaling og levering. Det koster ikke noget at bruge Kitzhen. Butikken giver os en provision, når et køb starter her på siden. Du kan læse, <a href="/saadan-vaelger-vi-produkter/">hvordan produkterne bliver valgt til guiderne</a>, og <a href="/saadan-tjener-vi-penge/">hvordan siden tjener penge</a>.</p>

<h2>Sig hej</h2>
<p>Savner du en guide, eller har du fundet noget, vi skal rette? Send en mail til {MAIL}.</p>
{FACTS}
HTML,
];
