<?php
/**
 * Ny købsguide (30. nov. 2026) ud fra søgeordet "vandglas". Fakta kun fra butikkernes produktdata og generel købsrådgivning.
 * Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-vandglas',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'vandglas',
	'title'    => 'Vandglas: Vores bud på de 5 bedste vandglas',
	'excerpt'  => 'Her er vores bud på de 5 bedste vandglas fra de butikker, vi samarbejder med: fra stabile hverdagsglas til mundblæste designglas og klassiske glas med mønster. Plus en guide til størrelse, materiale og holdbarhed.',
	'more_cat' => 'servering',
	'intro'    => <<<'HTML'
<p>Vandglas er noget af det, du bruger hver eneste dag: til vand ved middagen, saft til børnene, juice om morgenen og sodavand i weekenden. Alligevel får de sjældent den opmærksomhed, de fortjener. Et godt glas ligger rart i hånden, kan tåle opvaskemaskinen og ser pænt ud på bordet.</p>
<p>Her er vores bud på de 5 bedste vandglas lige nu. Vi har valgt dem, så de dækker forskellige behov: et robust billigt glas, et sæt med seks hærdede glas, stabelbare glas til et lille skab, et mundblæst designglas og klassiske glas med mønster til de fine lejligheder. Nederst i guiden hjælper vi dig med at vælge størrelse, materiale og antal.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5709513353430',
			'price'   => 99,
			'name'    => 'Rosendahl Grand Cru vandglas, 6 stk.',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Seks vandglas på 22 cl i hærdet glas, der kan bruges til både kolde og varme drikke.',
			'why'     => <<<'HTML'
<p>Rosendahl Grand Cru-vandglassene kommer i en pakke med seks og rummer hver 22 cl. De er lavet af hærdet glas, og det betyder, at de kan bruges til både kolde og varme drikke. Det gør dem til et sikkert hverdagsvalg, der kan klare både saft, vand og en kop te.</p>
<p>Designet er enkelt og tidløst, med et godt greb og en praktisk størrelse. De er nemme at kombinere med andet stel og bestik, uanset om du dækker op til en almindelig hverdag eller til et selskab. Seks glas er desuden et godt udgangspunkt for en familie.</p>
HTML,
			'good'    => [ 'Familier, der har brug for flere glas', 'Dig, der vil have et enkelt og tidløst udtryk' ],
			'less'    => [ 'Dig, der vil have et sjældent designglas' ],
		],
		[
			'ean'     => '6942469400264',
			'price'   => 29,
			'name'    => 'Libbey Gibraltar drikkeglas, 35 cl',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Facetslebet glas på 35 cl til varme og kolde drikke, til en meget lav pris.',
			'why'     => <<<'HTML'
<p>Libbey Gibraltar er et klassisk drikkeglas med en facetslebet profil, der ligger stabilt og behageligt i hånden. Det rummer 35 cl, er cirka 14,9 cm højt og er lavet til både varme og kolde drikke.</p>
<p>Glasset bruges både i barer, caféer og hjemme, og prisen gør det let at købe flere ad gangen. Det er et oplagt valg til dig, der skal fylde skabet op, eller til sommerhuset, hvor glassene må tåle at blive brugt flittigt.</p>
HTML,
			'good'    => [ 'Sommerhuset og det første hjem', 'Dig, der har brug for mange glas billigt' ],
			'less'    => [ 'Dig, der vil have eksklusivt design' ],
		],
		[
			'ean'     => '5709846025325',
			'price'   => 149,
			'name'    => 'Stelton Pilastro drikkeglas, 24 cl, 6 stk.',
			'role'    => 'Bedst til lille skab',
			'reviews' => [],
			'verdict' => 'Seks koniske glas fra Stelton, der er designet til at kunne stables.',
			'why'     => <<<'HTML'
<p>Stelton Pilastro er tegnet af Francis Cayouette. Glassene er koniske i formen, så de kan stables, og det betyder, at de fylder mindre i køkkenskabet. Det er en klar fordel i et lille køkken, hvor hver hylde tæller.</p>
<p>De er lavet til både hverdag og fest, og med seks glas i pakken kan du dække op til hele familien. Du får et funktionelt og moderne udtryk, som passer til både stel i hvid og i farver.</p>
HTML,
			'good'    => [ 'Små køkkener med lidt skabsplads', 'Dig, der vil have stabelbare glas' ],
			'less'    => [ 'Dig, der vil have tykke, tunge glas' ],
		],
		[
			'ean'     => '5706422105563',
			'price'   => 105,
			'name'    => 'Holmegaard Flow vandglas, 35 cl',
			'role'    => 'Bedst til designet',
			'reviews' => [],
			'verdict' => 'Mundblæst vandglas inspireret af vands bevægelser, i flere farver.',
			'why'     => <<<'HTML'
<p>Holmegaard Flow er inspireret af vands flydende bevægelser, og når lyset rammer glasset, spreder det sig som ringe i vandet. Det er mundblæst, og det kan ses på det organiske udtryk. Glasset rummer 35 cl og fås i en klar variant og i flere farver.</p>
<p>Det er et glas, der gør vand til en lille oplevelse, og det klæder bordet. Vælg det, hvis du vil have et glas, der også er pynt, og som kan samles i flere farver efterhånden.</p>
HTML,
			'good'    => [ 'Dig, der går op i design', 'Dig, der vil samle glas i forskellige farver' ],
			'less'    => [ 'Dig, der skal bruge mange glas på et stramt budget' ],
		],
		[
			'ean'     => '5722000362395',
			'price'   => 271,
			'name'    => 'Lyngby Glas Eaton vandglas 30 cl, 2 stk.',
			'role'    => 'Bedst til festbordet',
			'reviews' => [],
			'verdict' => 'To vandglas på 30 cl med diamantmønster, inspireret af Lyngby Glas’ Eaton-glas fra 1960’erne.',
			'why'     => <<<'HTML'
<p>Eaton-serien fra Lyngby Glas bygger på et glas, som firmaet lavede i 1960’erne, og det kan ses på det diamantformede mønster, der dækker glasset. Mønstret fanger lyset, så selv et glas isvand ser lidt festligt ud på den dækkede middag.</p>
<p>Glassene rummer 30 cl, hvilket er en god størrelse til vand, saft og sodavand. De sælges to og to, så du kan starte med et par og bygge sættet op, så det passer til antallet om bordet. Det er et oplagt valg, hvis du vil have noget ekstra til weekender og højtider.</p>
HTML,
			'good'    => [ 'Weekender og selskaber', 'Dig, der kan lide klassisk dansk glasdesign' ],
			'less'    => [ 'Dig, der skal bruge mange glas på én gang' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du de rigtige vandglas</h2>
<p>Vandglas er et af de mest brugte stykker i køkkenet, så det kan betale sig at vælge dem med omhu. Her er de vigtigste ting at overveje.</p>
<h3>Størrelse</h3>
<p>Et almindeligt vandglas rummer 20–35 cl. Små glas på 20–25 cl er gode til børn, saft og vand ved bordet. 30–40 cl er et mere generøst hverdagsglas, som også fungerer til sodavand og juice. Vil du bruge dem til longdrinks, er højere glas på 40 cl og derover rart.</p>
<h3>Materiale</h3>
<p>Almindeligt glas er robust og billigt. Hærdet glas er designet til at tåle mere og kan bruges til både kolde og varme drikke. Krystalglas er tyndere og klarere og giver et finere udtryk, men skal håndteres med lidt mere omtanke. Mundblæst glas er håndlavet og har derfor små, charmerende forskelle fra glas til glas.</p>
<h3>Form og stabling</h3>
<p>Rette og koniske glas er nemme at stable og rydde væk. Glas med tykkere bund står stabilt og er mindre tilbøjelige til at vælte, hvilket er en fordel med børn i huset. Er pladsen trang i skabet, så kig efter stabelbare glas.</p>
<h3>Antal og sæt</h3>
<p>Regn med mindst ét glas pr. person i husstanden plus nogle ekstra til gæster og dem, der går i stykker. Sæt på 4 eller 6 er et godt udgangspunkt. Vælger du en serie, kan du købe flere senere, hvis det passer til dit stel.</p>
<h3>Rengøring</h3>
<p>Tjek altid, om glassene tåler opvaskemaskine. Krystal og mundblæst glas er ofte bedst med håndvask, så de bevarer glansen.</p>
<p>Skal du også have noget at hælde fra, så se vores guide til <a href="/bedste-karaffel/">karaffel</a>, og vælg vin i vores guide til <a href="/bedste-roedvinsglas/">rødvinsglas</a>. Alt til bordet finder du under <a href="/servering/">servering</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvor stort skal et vandglas være?', '20–35 cl er det mest almindelige. Til hverdagsbrug er 30 cl et godt mål, mens børn og saft ofte klarer sig fint med 20–25 cl.' ],
		[ 'Hvilket materiale er bedst til vandglas?', 'Almindeligt eller hærdet glas er mest robust og passer til hverdagen. Krystal er finere og klarere, men kræver lidt mere omtanke.' ],
		[ 'Kan vandglas bruges til varme drikke?', 'Kun, hvis producenten har lavet dem til det. Hærdet glas er ofte lavet til både kolde og varme drikke, mens tyndt krystalglas kan revne af varme.' ],
		[ 'Hvor mange vandglas skal jeg have?', 'Mindst ét pr. person og gerne nogle ekstra til gæster. Et sæt på 6 er et godt udgangspunkt for en familie.' ],
		[ 'Hvad er forskellen på et vandglas og et drikkeglas?', 'I praksis er der næsten ingen forskel. Begge bruges til vand, saft og sodavand, og navnene bruges ofte i flæng.' ],
		[ 'Er mundblæste glas værd at betale for?', 'Hvis du sætter pris på håndværk og design, ja. Mundblæste glas er håndlavede og har små variationer, som giver dem karakter.' ],
		[ 'Kan vandglas komme i opvaskemaskinen?', 'Mange kan det, men tjek producentens anvisning. Krystal og mundblæst glas er ofte bedst med håndvask.' ],
		[ 'Hvorfor er stabelbare glas smarte?', 'Stabelbare glas fylder mindre i skabet, fordi de kan stå i hinanden. Det er en fordel i små køkkener og til større sæt.' ],
		[ 'Hvad gør et vandglas robust?', 'Tykkere væg og bund, hærdet glas og en lav, bred form gør glasset mere stødsikkert. Det er en fordel, hvis der er børn i huset.' ],
		[ 'Skal alle glas i huset matche?', 'Nej. Mange blander gerne, men en ensartet serie gør bordet roligere, og det er nemt at købe ekstra glas, hvis ét går i stykker.' ],
	],
];
