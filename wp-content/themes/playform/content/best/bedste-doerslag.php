<?php
/**
 * Ny købsguide (30. nov. 2026) ud fra søgeordet "dørslag". Fakta kun fra butikkernes produktdata og generel købsrådgivning.
 * Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-doerslag',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'dørslag',
	'title'    => 'Dørslag: Vores bud på de 5 bedste dørslag',
	'excerpt'  => 'Dørslag til pasta, kartofler og grønt: her er vores bud på de 5 bedste dørslag fra de butikker, vi samarbejder med, samt en guide til størrelse, hulstørrelse og stabil base.',
	'more_cat' => 'doerslag',
	'intro'    => <<<'HTML'
<p>Et dørslag bruger du hver gang, du hælder kogende pasta af, skyller salat eller dræner kartofler. Det lyder enkelt, men et dårligt dørslag kan være både farligt og irriterende: det vipper, når det er fyldt, hullerne er for store til linser og ris, og håndtagene bliver varme. Et godt dørslag står stabilt, dræner hurtigt og fylder lidt i skabet.</p>
<p>Her er vores bud på de 5 bedste dørslag lige nu. Vi har valgt dem, så de dækker de vigtigste behov: et robust dørslag på fod, to dørslag der stables i skabet, et fint dørslag til linser og pasta, en stor model i rustfrit stål og et sammenklappeligt valg til små køkkener og sommerhuse. Nederst finder du en købsguide, der hjælper dig med størrelse, hulstørrelse og materiale.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7350101113653',
			'price'   => 169,
			'name'    => 'Mareld dørslag på fod',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Robust dørslag på fod med popnittede håndtag, drænhuller i foden og en hulprofil på 2,5 mm.',
			'why'     => <<<'HTML'
<p>Mareld er et robust og holdbart dørslag, der står på en fod. Håndtagene er popnittede, så de kan holde til hårdt brug i mange år, og der er drænhuller i foden, så vandet løber væk efter brug og opvask.</p>
<p>Foden gør, at dørslaget står stabilt i vasken, mens du hælder pasta eller kartofler i, og du har begge hænder fri. Hulprofilen på 2,5 mm er et godt kompromis: hullerne er store nok til hurtig drænning, men små nok til almindelig pasta. Det er det dørslag, de fleste får mest glæde af i et hverdagskøkken.</p>
HTML,
			'good'    => [ 'Pasta og kartofler hver uge', 'Dig, der vil have stabilt og solidt' ],
			'less'    => [ 'Meget små køkkener uden plads til et højt dørslag' ],
		],
		[
			'ean'     => '5028420400946',
			'price'   => 108,
			'name'    => 'Joseph Joseph Nest dørslag, 2 stk.',
			'role'    => 'Bedst til lille plads',
			'reviews' => [],
			'verdict' => 'To dørslag i forskellige størrelser, der kan stables i skabet – praktiske til at vaske og dræne.',
			'why'     => <<<'HTML'
<p>Joseph Joseph Nest er to dørslag i forskellige størrelser, der nemt kan stables og dermed spare dig plads i skabet eller skuffen. Det er en klog løsning, hvis du både har brug for et lille dørslag til bær og et større til pasta.</p>
<p>Du får to størrelser til en lav pris, og de er praktiske både til at vaske frugt og grønt og til at dræne vand af kogte råvarer. Sættet er et godt valg til første køkken, kollegieværelset og alle, der vil have flere størrelser uden at fylde skabet.</p>
HTML,
			'good'    => [ 'Små skabe og skuffer', 'Bær, grønt og pasta i hver sin størrelse' ],
			'less'    => [ 'Meget store portioner til selskaber' ],
		],
		[
			'ean'     => '7392753588281',
			'price'   => 124,
			'name'    => 'Dorre Dara dørslag 28,5 cm',
			'role'    => 'Bedst til fine råvarer',
			'reviews' => [],
			'verdict' => 'Dørslag i rustfrit stål med fine, små huller, så pasta, linser og ris ikke løber igennem.',
			'why'     => <<<'HTML'
<p>Dorre Dara har fine små huller, så du nemt kan si vand fra pasta, linser og lignende, uden at maden løber gennem hullerne. Sien er lavet af rustfrit stål, som er hygiejnisk og nemt at holde ren.</p>
<p>Modellen på 28,5 cm er stor nok til en hel gryde pasta, og den findes også i en mindre størrelse på 22,5 cm. Det er et godt valg, hvis du ofte laver linser, quinoa eller små pastatyper, hvor et dørslag med grove huller ikke fungerer.</p>
HTML,
			'good'    => [ 'Linser, quinoa og små pastaformer', 'Dig, der vil have rustfrit stål' ],
			'less'    => [ 'Dig, der vil have fod eller stabiliserende greb' ],
		],
		[
			'ean'     => '0840097701981',
			'price'   => 283,
			'name'    => 'Oxo dørslag i rustfrit stål 2,8 liter',
			'role'    => 'Bedst til store portioner',
			'reviews' => [],
			'verdict' => 'Rummeligt dørslag i rustfrit stål med en kapacitet på 2,8 liter, designet til sikker brug.',
			'why'     => <<<'HTML'
<p>Oxo-dørslaget er praktisk og elegant i rustfrit stål og er ideelt til at dræne både grøntsager og pasta. Det kan rumme ret meget mad, med en kapacitet på 2,8 liter, så det er rigeligt til en hel familiemiddag.</p>
<p>Dørslaget er designet til at være sikkert at bruge, så du kan hælde kogende vand af uden at være nervøs. Det er dyrere end plastik og simple modeller, men er et solidt valg for dig, der laver meget mad, og som vil købe et dørslag, der kan holde i mange år.</p>
HTML,
			'good'    => [ 'Familier og store portioner', 'Dig, der vil købe ét og bruge det længe' ],
			'less'    => [ 'Dig, der leder efter noget billigt og lille' ],
		],
		[
			'ean'     => '4004094212277',
			'price'   => 84,
			'name'    => 'Westmark sammenklappeligt dørslag 29,5 x 24 cm',
			'role'    => 'Bedst til sommerhus og camping',
			'reviews' => [],
			'verdict' => 'Sammenklappeligt dørslag i plastik, der tåler opvaskemaskine og fylder lidt i det lille køkken.',
			'why'     => <<<'HTML'
<p>Westmark er et sammenklappeligt dørslag til dig, der har begrænset plads. Det er lavet til compact living, for eksempel i det mindre køkken, sommerhuset eller autocamperen, og det kan foldes sammen, når det ikke er i brug.</p>
<p>Dørslaget er lavet af plastik og kan opvaskes i opvaskemaskine, og det fås i to størrelser. Plastik tåler ikke de samme belastninger som stål, men til lejlighedsbrug og små køkkener er det et smart og billigt valg.</p>
HTML,
			'good'    => [ 'Sommerhus, camping og små køkkener', 'Dig, der vil have det billigt og nemt' ],
			'less'    => [ 'Daglig brug med meget kogende vand i store mængder' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du det rigtige dørslag</h2>
<p>Et dørslag skal være stabilt, og hullerne skal passe til det, du dræner. Her er de vigtigste ting at tænke på.</p>
<h3>Størrelse</h3>
<p>Til en familie på fire er et dørslag på 24–28 cm i diameter et godt udgangspunkt. Til én eller to personer og til bær og små mængder er 16–20 cm nok. Mange har glæde af to størrelser: et stort til pasta og et lille til skylning af bær og grønt.</p>
<h3>Hulstørrelse</h3>
<p>Fine huller giver mulighed for at dræne linser, ris, quinoa og små pastaformer. Større huller dræner hurtigere og passer til almindelig pasta og kartofler. Er du i tvivl, så vælg små til mellemstore huller, så fungerer dørslaget til det meste.</p>
<h3>Fod, håndtag og stabilitet</h3>
<p>Et dørslag på fod står stabilt i vasken og over en gryde, og du har begge hænder frie. Håndtag, der sidder fast i konstruktionen, holder længere end lette plastikgreb. Vælg håndtag, der ikke bliver for varme, når du hælder kogende vand af.</p>
<h3>Rustfrit stål eller plastik</h3>
<p>Rustfrit stål er holdbart, hygiejnisk og tåler kogende vand og opvaskemaskine. Plastik er billigere og lettere, og sammenklappelige modeller i silikone eller plastik fylder meget lidt. De tåler dog ikke altid lige så meget som stål, så tjek producentens anvisning.</p>
<h3>Skyl og tørr af</h3>
<p>Skyl dørslaget efter brug, så rester af pasta og ris ikke sætter sig fast i hullerne. Rustfrit stål kan tørres af med det samme for at undgå kalkpletter.</p>
<p>Står du og mangler det rette udstyr til pasta, så se vores guide til <a href="/bedste-pastamaskine/">pastamaskine</a>, og til gryden er <a href="/bedste-suppegryde/">suppegryde</a> et godt sted at starte. Se alle <a href="/knive-redskaber/doerslag/">dørslag</a> med aktuelle priser i kategorien.</p>
HTML,
	'faq'      => [
		[ 'Hvilken størrelse dørslag skal jeg vælge?', 'Til en familie på fire passer et dørslag på 24–28 cm. Til én eller to personer og bær er 16–20 cm nok.' ],
		[ 'Skal et dørslag være i stål eller plastik?', 'Rustfrit stål er mest holdbart og tåler kogende vand og opvaskemaskine. Plastik er billigere og lettere, og passer godt til lejlighedsbrug og sommerhus.' ],
		[ 'Hvad er forskellen på et dørslag og en si?', 'Et dørslag er større og bruges til at dræne pasta, kartofler og grøntsager. En si har finere net og bruges til mel, fine væsker og små mængder.' ],
		[ 'Hvor store skal hullerne i et dørslag være?', 'Til almindelig pasta og kartofler passer mellemstore huller. Til linser, ris og quinoa skal du vælge fine huller, så maden ikke løber igennem.' ],
		[ 'Er et dørslag på fod bedre end et uden fod?', 'Ja, et dørslag på fod står stabilt i vasken, så du har begge hænder fri. Det er især en fordel, når du hælder kogende vand af store mængder.' ],
		[ 'Kan et dørslag komme i opvaskemaskinen?', 'Rustfrit stål kan som regel. Plastik og sammenklappelige modeller kan ofte også, men tjek producentens anvisning for sikkerheds skyld.' ],
		[ 'Kan man bruge et dørslag til at skylle salat?', 'Ja, et dørslag er oplagt til at skylle salat, bær og grønt. Brug et lille dørslag med fine huller, så små blade ikke slipper igennem.' ],
		[ 'Hvordan opbevarer jeg et dørslag, så det ikke fylder?', 'Vælg et sammenklappeligt dørslag eller to, der kan stables. De fylder meget lidt i skabet og er praktiske i små køkkener.' ],
		[ 'Hvordan undgår jeg at skolde mig, når jeg hælder pasta af?', 'Placér dørslaget stabilt i vasken, før du hælder, og hæld langsomt væk fra dig selv. Et dørslag på fod og solide håndtag gør det mere sikkert.' ],
		[ 'Hvor længe holder et dørslag?', 'Et dørslag i rustfrit stål kan holde mange år. Plastik og silikone slides hurtigere, især ved varmt vand og hård brug.' ],
	],
];
