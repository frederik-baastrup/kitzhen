<?php
/**
 * Ny købsguide (30. nov. 2026) ud fra søgeordet "dybe tallerkener". Fakta kun fra butikkernes produktdata og generel købsrådgivning.
 * Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-dybe-tallerkener',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'dybe tallerkener',
	'title'    => 'Dybe tallerkener: Vores bud på de 5 bedste dybe tallerkener',
	'excerpt'  => 'Her er vores bud på de 5 bedste dybe tallerkener fra de butikker, vi samarbejder med: til suppe, pasta og hverdagsmad. Plus en guide til størrelse, rumfang og materiale.',
	'more_cat' => 'servering',
	'intro'    => <<<'HTML'
<p>Den dybe tallerken er arbejdshesten i køkkenet. Den bruges til suppe, pasta, gryderetter, morgenmad og ris med karry – alt det, der ikke ligger pænt på en flad tallerken. Derfor er det værd at vælge den med omtanke: Hvor dyb skal den være, og hvilken diameter er bedst?</p>
<p>Her er vores bud på de 5 bedste dybe tallerkener lige nu. Vi har valgt dem, så de dækker forskellige behov: en billig stentøjstallerken, en stor model med plads til 1,12 liter, en tallerken der tåler ovn og opvask, en pastatallerken og en designklassiker fra Sverige. Nederst i guiden gennemgår vi, hvad du skal kigge efter, når du køber.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4012436515382',
			'price'   => 106,
			'name'    => 'Rosenthal Thomas Loft dyb tallerken, 24 cm',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Stor dyb tallerken på 24 cm med en kapacitet på 1,12 liter.',
			'why'     => <<<'HTML'
<p>Rosenthal Thomas Loft er en dyb tallerken på 24 cm med en kapacitet på 1,12 liter. Det er en stor tallerken, der kan rumme en rigelig portion suppe, pasta med sauce eller en stor skål morgenmad. Den bløde grå nuance giver et elegant og moderne udtryk.</p>
<p>Den passer sammen med andre dele fra Loft-serien, så du kan bygge videre, hvis du bliver glad for den. Det er et valg til dig, der foretrækker store portioner, og som vil have en tallerken, der kan bruges til det meste.</p>
HTML,
			'good'    => [ 'Dig, der spiser store portioner', 'Dig, der vil have en alsidig tallerken' ],
			'less'    => [ 'Dig, der vil have en lille, let tallerken' ],
		],
		[
			'ean'     => '5709554883439',
			'price'   => 36,
			'name'    => 'Aida Groovy dyb tallerken, 23 cm',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Rustik dyb tallerken i stentøj med fine riller, til en meget lav pris.',
			'why'     => <<<'HTML'
<p>Aida Groovy er en dyb tallerken i rustikt stentøj på 23 cm. Overfladen er udstyret med fine riller, der matcher resten af Groovy-kollektionen og giver tallerkenen et elegant udtryk med bløde linjer.</p>
<p>Prisen er lav, så du kan købe flere uden at tænke over det. Det er et oplagt valg til første bolig, til børnefamilien og til dem, der bare skal have noget solidt til hverdagens suppe og pasta.</p>
HTML,
			'good'    => [ 'Det første køkken', 'Familier, der skal have mange tallerkener' ],
			'less'    => [ 'Dig, der vil have glat porcelæn' ],
		],
		[
			'ean'     => '3050910290715',
			'price'   => 139,
			'name'    => 'Pillivuyt Basket dyb tallerken, 23 cm',
			'role'    => 'Bedst til ovn og opvask',
			'reviews' => [],
			'verdict' => 'Fransk dyb tallerken på 23 cm og 60 cl, der tåler ovn, mikroovn og opvaskemaskine.',
			'why'     => <<<'HTML'
<p>Pillivuyt er en fransk producent, og Basket-tallerkenen på 23 cm og 60 cl har en dekoration inspireret af klassisk kurvefletning. Tallerkenerne er holdbare og tåler både ovn, mikroovn og opvaskemaskine.</p>
<p>Det gør den til en praktisk allrounder: du kan opvarme maden i mikroovnen, bage en lille portion gratin i ovnen og stille den i opvaskemaskinen bagefter. Den er hvid og enkel i formen, og passer til de fleste borddækninger.</p>
HTML,
			'good'    => [ 'Dig, der vil have en tallerken til ovn og mikroovn', 'Travle hverdage med opvaskemaskine' ],
			'less'    => [ 'Dig, der vil have en meget stor tallerken' ],
		],
		[
			'ean'     => '5711507012292',
			'price'   => 165,
			'name'    => 'Lyngby Porcelæn Rhombe pastatallerken, 24,5 cm',
			'role'    => 'Bedst til pasta',
			'reviews' => [],
			'verdict' => 'Pastatallerken på 24,5 cm med dybeform, der passer til retter med sauce.',
			'why'     => <<<'HTML'
<p>Rhombe-pastatallerkenen fra Lyngby er lavet til retter med sauce og andre flydende elementer. Den dybe form holder på saucen og gør det nemt at få det hele med på gaflen. Tallerkenen måler 24,5 cm og er prydet med seriens klassiske relief.</p>
<p>Ud over pasta fungerer den også til suppe, risotto og gryderetter. Hvis du allerede har Rhombe-serien, passer den direkte ind i dit stel.</p>
HTML,
			'good'    => [ 'Pasta- og risottoelskere', 'Dig, der har Rhombe-serien' ],
			'less'    => [ 'Dig, der vil have en lille suppetallerken' ],
		],
		[
			'ean'     => '7320062025456',
			'eans'    => [ '7320062025456', '7320062104045', '7320062103611', '7320062025487', '7320062025463' ],
			'price'   => 121,
			'name'    => 'Rörstrand Swedish Grace dyb tallerken, 25 cm',
			'role'    => 'Bedst som klassiker',
			'reviews' => [],
			'verdict' => 'Dyb porcelænstallerken på 25 cm, designet af Louise Adelborg i 1930’erne.',
			'why'     => <<<'HTML'
<p>Swedish Grace er en svensk designklassiker, som Louise Adelborg tegnede første gang i 1930’erne til en messe i Stockholm. Den dybe tallerken har en diameter på 25 cm og er lavet i porcelæn.</p>
<p>Den kan vaskes i opvaskemaskine og bruges i mikroovn, så den er også praktisk i en travl hverdag. Det er et godt valg, hvis du vil have en tallerken med historie og et tidløst udtryk.</p>
HTML,
			'good'    => [ 'Designelskere', 'Dig, der vil have en klassiker til hverdagen' ],
			'less'    => [ 'Dig, der leder efter den billigste mulighed' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du de rigtige dybe tallerkener</h2>
<p>Dybe tallerkener bruges til alt, der har sauce, bouillon eller andet flydende. Her er det vigtigste at overveje, før du køber.</p>
<h3>Størrelse og rumfang</h3>
<p>De fleste dybe tallerkener er 19–25 cm i diameter. 19–21 cm er en klassisk suppetallerken til en mindre portion. 23–25 cm er bedre til pasta, risotto og store portioner. Kig efter rumfang i cl eller liter, hvis det er oplyst, så du ved, om den kan rumme en hel middagsportion.</p>
<h3>Dybde og kant</h3>
<p>En bred kant giver en klassisk restaurantstil og gør det nemt at holde i tallerkenen. En smal eller ingen kant giver mere plads til maden og ligner en skål. Vælg efter, om du helst spiser med ske eller gaffel.</p>
<h3>Materiale</h3>
<p>Porcelæn er let, fint og holder på varmen. Stentøj er mere rustikt og kan have en håndlavet fornemmelse. Tjek, om tallerkenen tåler ovn, mikroovn og opvaskemaskine, hvis du vil bruge den til flere ting.</p>
<h3>Passer den til resten af stellet?</h3>
<p>Vælg gerne en dyb tallerken fra samme serie som dine middagstallerkener, så du undgår at skulle blande stilarter. Ellers er en hvid dyb tallerken et sikkert valg, der passer til de fleste.</p>
<h3>Antal</h3>
<p>Køb mindst én pr. person i husstanden og et par ekstra til gæster. Bruger du dem også til morgenmad, kan du have brug for flere.</p>
<p>Se også vores guide til <a href="/bedste-middagstallerken/">middagstallerkener</a> og <a href="/bedste-italiensk-pastatallerken/">italienske pastatallerkener</a>, og find mere under <a href="/servering/">servering</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvor stor skal en dyb tallerken være?', '19–21 cm passer til suppe i små portioner, mens 23–25 cm er bedre til pasta og store portioner. Vælg efter, hvad du bruger den til til daglig.' ],
		[ 'Hvad er forskellen på en dyb tallerken og en pastatallerken?', 'En pastatallerken er ofte lidt større og bredere, så pastaen har plads til at ligge. En dyb tallerken er mere alsidig og bruges til både suppe og pasta.' ],
		[ 'Hvor meget kan en dyb tallerken rumme?', 'Det varierer meget. Små suppetallerkener rummer cirka et halvt til et helt glas, mens store modeller kan rumme over en liter. Tjek rumfanget i produktbeskrivelsen.' ],
		[ 'Kan dybe tallerkener bruges i ovn og mikroovn?', 'Det afhænger af modellen. Nogle tåler både ovn og mikroovn, mens andre kun må bruges i mikroovn, så tjek altid producentens anvisning.' ],
		[ 'Er stentøj eller porcelæn bedst til dybe tallerkener?', 'Begge dele fungerer fint. Porcelæn er lettere og finere, mens stentøj har et mere rustikt look. Vælg efter stil.' ],
		[ 'Skal dybe tallerkener matche middagstallerkenerne?', 'Det er ikke et krav, men det ser roligere ud. En serie med begge dele er nem at bygge videre på.' ],
		[ 'Kan jeg bruge en dyb tallerken til morgenmad?', 'Ja, en dyb tallerken er velegnet til havregryn, müsli og yoghurt. Den er også nem at spise suppe af.' ],
		[ 'Hvor mange dybe tallerkener skal jeg have?', 'Mindst én pr. person og gerne et par ekstra til gæster. Bruger du dem både til morgenmad og middag, så køb lidt flere.' ],
		[ 'Hvad skal jeg se efter i en god dyb tallerken?', 'Kig efter stabil bund, passende rumfang og et materiale, der tåler dit brug. En bred kant er rar at holde i.' ],
		[ 'Kan dybe tallerkener komme i opvaskemaskinen?', 'De fleste kan, men tjek altid producentens anvisning. Dekorationer og særlige glasurer kan klare sig bedst med håndvask.' ],
	],
];
