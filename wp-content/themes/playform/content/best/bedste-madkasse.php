<?php
/**
 * Ny købsguide (30. nov. 2026) ud fra søgeordet "madkasse". Fakta kun fra butikkernes produktdata og generel købsrådgivning.
 * Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-madkasse',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'madkasse',
	'title'    => 'Madkasse: Vores bud på de 5 bedste madkasser',
	'excerpt'  => 'Madpakken fortjener en ordentlig madkasse. Her er vores bud på de 5 bedste madkasser fra de butikker, vi samarbejder med – til arbejde, skole og udflugt, i plast, glas og stål.',
	'more_cat' => 'knive-redskaber',
	'intro'    => <<<'HTML'
<p>En god madkasse er det, der gør madpakken til noget, du faktisk glæder dig til. Den skal lukke tæt, så saucen ikke ender i tasken, være nem at vaske og have den rigtige størrelse til din frokost. Og så skal den helst holde i mange år, så du slipper for at skifte den ud hver sæson.</p>
<p>Her er vores bud på de 5 bedste madkasser lige nu. Vi har valgt dem, så du kan finde en til hver situation: en enkel hverdagsmadkasse, en lille til børnene, en i glas, der kan varmes op, en tæt i rustfrit stål og en termomadkasse til varm mad. Nederst i guiden gennemgår vi, hvordan du vælger materiale, størrelse og lukning.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8710755202520',
			'price'   => 63,
			'name'    => 'Brabantia Make & Take madkasse medium',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Genanvendelig madkasse i medium fra Brabantia til sandwiches, wraps og dagens frokost.',
			'why'     => <<<'HTML'
<p>Brabantia Make & Take i størrelsen medium er en slidstærk madkasse, der kan erstatte engangsemballage i hverdagen. Den rummer nemt sandwiches og wraps, så den passer til den klassiske frokost, du tager med på arbejde, i skole eller på udflugt.</p>
<p>Serien findes i flere størrelser og farver, så du kan vælge den, der passer til din frokost. Den er enkel, let og billig, og derfor er den et nemt sted at starte, hvis du ikke har en god madkasse i forvejen.</p>
HTML,
			'good'    => [ 'Daglig frokost på arbejde eller i skole', 'Dig, der vil have en enkel og billig madkasse' ],
			'less'    => [ 'Dig, der vil varme maden op i selve kassen' ],
		],
		[
			'ean'     => '8720294032243',
			'price'   => 100,
			'name'    => 'Mepal Campus madkasse 300 ml',
			'role'    => 'Bedst til børn',
			'reviews' => [],
			'verdict' => 'Lille madkasse på 300 ml med medfølgende gaffel – til frugt, grønt, nødder og andre snacks.',
			'why'     => <<<'HTML'
<p>Mepal Campus er en tæt og funktionel madkasse på 300 ml, der er lavet til udskåret frugt, grøntsager, nødder og andre snacks. Det praktiske design og den medfølgende gaffel gør den god til børn, uanset om de tager den med i skole eller børnehave.</p>
<p>Størrelsen er netop rigtig til mellemmåltiderne, så du kan pakke frugt eller grønt, uden at kassen fylder i tasken. Den fås i flere motiver, så barnet selv kan være med til at vælge.</p>
HTML,
			'good'    => [ 'Børn i børnehave og skole', 'Snacks og mellemmåltider' ],
			'less'    => [ 'Dig, der skal bruge en stor kasse til hele frokosten' ],
		],
		[
			'ean'     => '3426470275057',
			'price'   => 102,
			'name'    => 'Pyrex Cook&Go madkasse 800 ml',
			'role'    => 'Bedst til opvarmning',
			'reviews' => [],
			'verdict' => 'Glasmadkasse på 800 ml til at opbevare, transportere og varme maden op.',
			'why'     => <<<'HTML'
<p>Pyrex Cook&Go er en madkasse i glas, der er nem at bruge på mange måder: du kan opbevare rester, tage dem med på arbejde og varme dem op i samme beholder. Det sparer dig for at komme maden over i en tallerken, og det sparer opvasken.</p>
<p>Størrelsen på 800 ml passer til en solid ret som pasta, gryderet eller risret. Glas optager hverken farve eller lugt fra maden, så kassen ser pæn ud, selv efter mange måneders brug.</p>
HTML,
			'good'    => [ 'Dig, der vil varme maden op på arbejdet', 'Rester fra aftensmaden' ],
			'less'    => [ 'Dig, der ofte skal bære kassen langt, da glas er tungere end plast' ],
		],
		[
			'ean'     => '4019889141984',
			'price'   => 259,
			'name'    => 'Lurch madkasse med snaplåg 1200 ml',
			'role'    => 'Bedst til tæt lukning',
			'reviews' => [],
			'verdict' => 'Madkasse i rustfrit stål på 1200 ml med dobbelte metalspænder og silikoneliste.',
			'why'     => <<<'HTML'
<p>Lurch madkassen på 1200 ml er til dig, der vil have en tæt og pålidelig løsning til frokost eller mellemmåltid. Låget lukkes med dobbelte metalspænder, og en tætsluttende silikoneliste på indersiden holder låget sikkert på plads og mindsker risikoen for spild i tasken.</p>
<p>Rustfrit stål er robust og optager ikke lugt, og størrelsen rummer en rigtig frokost med plads til både hovedret og tilbehør. Det er en robust kasse til dig, der pakker madpakke hver dag.</p>
HTML,
			'good'    => [ 'Dig, der pakker supper og retter med sauce', 'Dig, der vil have en holdbar kasse' ],
			'less'    => [ 'Dig, der vil varme maden op i mikroovnen' ],
		],
		[
			'ean'     => '5706631221122',
			'price'   => 269,
			'name'    => 'Eva Solo To Go termo madkasse 640 ml',
			'role'    => 'Bedst til varm mad',
			'reviews' => [],
			'verdict' => 'Termomadkasse i stål og sort med 640 ml – til rester fra i går og andre varme retter.',
			'why'     => <<<'HTML'
<p>Eva Solo To Go er en termomadkasse i stål og sort, der gør det nemt at tage gårsdagens rester med og begrænse forbruget af alufolie og engangsplast. Kassen rummer 640 ml.</p>
<p>Den er lavet til dig, der vil have en nærende og varm frokost på farten og gerne vil løse frokostspørgsmålet uden at være afhængig af mikroovnen på arbejdet. Størrelsen passer til en portion af en suppe, en ret med ris eller en gryderet.</p>
HTML,
			'good'    => [ 'Dig, der gerne vil have varm mad uden mikroovn', 'Arbejdspladser og lange dage' ],
			'less'    => [ 'Dig, der leder efter den billigste løsning' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige madkasse</h2>
<p>Den bedste madkasse er den, der passer til det, du pakker, og dér, hvor du spiser det. Her er de vigtigste ting at tænke over.</p>
<h3>Materiale: plast, glas eller stål</h3>
<p>Plast er let og billig og rigtig god til børn og daglig brug. Glas kan tåle varme og optager hverken farve eller lugt, men er tungere og kan gå i stykker. Rustfrit stål er robust og holdbart og passer til dig, der vil have en madkasse, der skal holde i mange år. Termomadkasser holder maden varm i en periode og er gode til supper og retter med sauce.</p>
<h3>Størrelse</h3>
<p>Til snacks og frugt er 300–500 ml nok. En almindelig frokost fylder ofte 600–1000 ml, mens større portioner og hele måltider kræver 1,2 liter eller mere. Vælg hellere lidt for stor end for lille, så maden ikke bliver presset sammen.</p>
<h3>Lukning og tæthed</h3>
<p>Kig efter låg med silikoneliste og spænder eller klik, der lukker helt. Har du supper, salat med dressing eller gryderetter i tasken, skal kassen være lækagesikker. Til tørre sandwiches og frugt er en simpel lukning ofte nok.</p>
<h3>Rum og bento</h3>
<p>Madkasser med flere rum holder maden adskilt, så knækbrød ikke bliver blødt af frugtsaft. Bento-kasser er især gode til børn og til dig, der gerne vil have variation i frokosten.</p>
<h3>Opvask og mikroovn</h3>
<p>Tjek, om kassen tåler opvaskemaskine og mikroovn. Glas klarer ofte begge, mens stål ikke må i mikroovn, og plast skal ofte uden låg. Følg altid producentens anvisning.</p>
<p>Se også flere køkkenredskaber og opbevaring under <a href="/knive-redskaber/">knive og redskaber</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvilken madkasse er bedst til arbejde?', 'En tæt madkasse i medium til stor størrelse er bedst til de fleste. Skal maden varmes op, er glas praktisk, mens en termomadkasse er god til varm mad uden mikroovn.' ],
		[ 'Hvilket materiale er bedst til en madkasse?', 'Det afhænger af brugen. Plast er let og billig, glas kan varmes op og optager ikke lugt, og rustfrit stål er meget holdbart. Vælg efter, hvad du pakker og hvor du spiser.' ],
		[ 'Hvor stor skal en madkasse være?', 'Til en almindelig frokost er 600–1000 ml en god størrelse. Til snacks er 300–500 ml nok, og til store portioner skal du vælge 1,2 liter eller mere.' ],
		[ 'Kan man varme mad i en madkasse i mikroovnen?', 'Kun hvis producenten skriver, at kassen tåler mikroovn. Glas klarer det ofte, mens rustfrit stål aldrig må i mikroovn.' ],
		[ 'Hvad betyder lækagesikker madkasse?', 'En lækagesikker madkasse har tætsluttende låg, ofte med silikoneliste og lukning, så væske ikke løber ud. Den er vigtig, når du pakker supper eller sauce.' ],
		[ 'Hvordan vælger jeg madkasse til børn?', 'Vælg en lille, let kasse, der er nem at åbne selv. Rum og en medfølgende gaffel gør det nemmere at pakke frugt og grønt.' ],
		[ 'Kan madkasser komme i opvaskemaskinen?', 'Mange kan, men tjek altid producentens anvisning. Placér låg og kasse, så de ikke deformeres, og tag silikonelisten af, hvis den kan.' ],
		[ 'Hvordan får jeg lugt ud af en madkasse?', 'Vask kassen med varmt vand og sæbe, og lad den lufttørre med låget af. En blanding af vand og natron kan hjælpe mod vedvarende lugt.' ],
		[ 'Hvor længe kan mad holde sig i en madkasse?', 'Det afhænger af maden og temperaturen. Hold kold mad kold med et køleelement og spis den samme dag, og spis varm mad inden for få timer.' ],
		[ 'Hvad er forskellen på madkasse og bento?', 'En bento er en madkasse med flere rum, så maden holdes adskilt. En almindelig madkasse har ét stort rum og er bedre til supper og blandede retter.' ],
	],
];
