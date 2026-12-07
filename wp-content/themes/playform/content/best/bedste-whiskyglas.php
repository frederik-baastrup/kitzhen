<?php
/**
 * Ny købsguide (30. nov. 2026) ud fra søgeordet "whiskyglas". Fakta kun fra butikkernes produktdata og generel købsrådgivning.
 * Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-whiskyglas',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'whiskyglas',
	'title'    => 'Whiskyglas: Vores bud på de 5 bedste whiskyglas',
	'excerpt'  => 'Her er vores bud på de 5 bedste whiskyglas fra de butikker, vi samarbejder med: fra et enkelt tumblerglas til et komplet whiskysæt med karaffel. Plus en guide til form, størrelse og materiale.',
	'more_cat' => 'servering',
	'intro'    => <<<'HTML'
<p>En god whisky fortjener et glas, der passer til den. Form, vægt og åbning har betydning for, hvordan du holder på glasset, og hvordan duften kommer op til næsen. Men skal du vælge et klassisk tumblerglas, et stilkfrit glas eller et helt sæt med karaffel? Og hvor meget skal et whiskyglas egentlig koste?</p>
<p>Her er vores bud på de 5 bedste whiskyglas lige nu. Vi har samlet et udvalg, der dækker forskellige budgetter og stilarter: et prisvenligt enkeltglas, en pakke med fire tumblere, stilkfri glas fra Riedel, et designglas til lowball-drinks og et sæt med karaffel, der også fungerer som gave. Nederst i guiden gennemgår vi, hvad du bør tænke over, før du køber: form, størrelse, materiale og vedligehold.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4003762245463',
			'price'   => 265,
			'name'    => 'Nachtmann Highland tumblerglas, 4 stk.',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Fire lave, brede tumblere fra Highland-serien, hvor hvert glas har sit eget mønster.',
			'why'     => <<<'HTML'
<p>Nachtmann Highland er et sæt på fire tumblerglas, der kan bruges til alt fra vand til whisky. Det gør dem til et oplagt valg, hvis du vil have ét sæt glas, der dækker både hverdagen og den stille aften med en dram. Tumblere er lave og brede, så de ligger solidt i hånden og er nemme at fylde med is, hvis du ønsker det.</p>
<p>Det særlige ved serien er, at alle fire glas har hvert sit mønster. Det giver bordet liv, og gæsterne kan nemt kende deres eget glas fra hinanden. Fire glas i ét sæt er også rart, når der kommer besøg.</p>
HTML,
			'good'    => [ 'Dig, der vil have glas til både whisky og hverdag', 'Husstande, hvor flere drikker whisky' ],
			'less'    => [ 'Dig, der leder efter et glas med særlig duftform' ],
		],
		[
			'ean'     => '4003762246231',
			'price'   => 49,
			'name'    => 'Nachtmann Highland whiskyglas med diamantmønster, 345 ml',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Enkeltglas på 345 ml med dybt diamantmønster i bunden, til en lav pris.',
			'why'     => <<<'HTML'
<p>Dette Nachtmann-glas fra Highland-serien rummer 345 ml og har et dybt, geometrisk diamantmønster i den nederste del. Det giver glasset et markant udtryk og et godt greb, og lyset brydes flot, når whiskyen står i det.</p>
<p>Prisen er lav, og du køber ét glas ad gangen. Det gør det nemt at starte småt eller supplere et eksisterende sæt, hvis der er kommet en gæst mere. Skal du bare have et ordentligt whiskyglas uden at bruge mange penge, er det her et godt sted at begynde.</p>
HTML,
			'good'    => [ 'Dig, der vil prøve et rigtigt whiskyglas', 'Dig, der vil supplere et sæt med et enkelt glas' ],
			'less'    => [ 'Dig, der vil have et helt sæt i samme æske' ],
		],
		[
			'ean'     => '9006206513116',
			'price'   => 185,
			'name'    => 'Riedel Tumbler O whiskeyglas, 2 stk.',
			'role'    => 'Bedst stilkfri',
			'reviews' => [],
			'verdict' => 'To stilkfri whiskeyglas fra Riedels O-serie, designet til nydelse uden stilk.',
			'why'     => <<<'HTML'
<p>Riedel Tumbler O Whiskey er to stilkfri glas fra den O-serie, der ændrede måden, mange serverer drikkevarer på: stilken er fjernet, så glasset er enklere at holde i og mindre skrøbeligt at stille i skabet. Udtrykket er moderne og rent.</p>
<p>Riedel er kendt for glas, der er tænkt ned i detaljen, og netop dette glas er lavet specifikt til whisky. Du får to i pakken, så det passer til dig og en at dele flasken med.</p>
HTML,
			'good'    => [ 'Dig, der går op i form og funktion', 'To personer, der gerne vil nyde whisky sammen' ],
			'less'    => [ 'Dig, der vil have glas med klassisk, tung bund' ],
		],
		[
			'ean'     => '5722003320989',
			'price'   => 249,
			'name'    => 'Zone Rocks lowballglas, 22 cl, 2 stk.',
			'role'    => 'Bedst til designet',
			'reviews' => [],
			'verdict' => 'To lowballglas fra Zones Rocks-serie, tegnet af designerduoen Mavro/Léfevre.',
			'why'     => <<<'HTML'
<p>Zone Rocks-serien er designet af duoen Mavro/Léfevre, og lowballglasset på 22 cl har en elegant og enkel form. Lowballglas er lave og brede og bruges ofte til whisky, som skal nydes enten ren eller på is.</p>
<p>Glassene kommer to i en pakke og har et nordisk, tilbagelænet udtryk, som passer godt på et bord i et moderne hjem. Hvis du allerede kender serien, kan du bygge videre med flere former fra samme kollektion.</p>
HTML,
			'good'    => [ 'Designelskere', 'Dig, der vil have glas, der også er pæne at stille frem' ],
			'less'    => [ 'Dig, der leder efter den billigste løsning' ],
		],
		[
			'ean'     => '4003762228510',
			'price'   => 599,
			'name'    => 'Nachtmann Aspen whiskeysæt',
			'role'    => 'Bedst som gave',
			'reviews' => [],
			'verdict' => 'Whiskeysæt med karaffel og to matchende tumblere i et geometrisk design.',
			'why'     => <<<'HTML'
<p>Nachtmann Aspen er et komplet sæt med en markant karaffel og to matchende tumblere. Det geometriske udtryk går igen i alle tre dele, så sættet ser sammenhængende ud, hvad enten det står på en bakke eller på reolen.</p>
<p>Fordelen ved et sæt er, at du får det hele i ét køb: karaflen til at servere fra og glassene til at drikke af. Derfor er det også et naturligt valg som gave til en whiskyven, en jubilar eller til dig selv, når samlingen skal løftes.</p>
HTML,
			'good'    => [ 'Gaven til whiskyvennen', 'Dig, der vil starte en hjemmebar med stil' ],
			'less'    => [ 'Dig, der kun skal bruge ét glas' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du det rigtige whiskyglas</h2>
<p>Whisky kan nydes i mange slags glas, og der findes ikke ét rigtigt svar. Det afhænger af, om du drikker den ren, på is eller i en drink, og hvor meget du vil lægge vægt på duften.</p>
<h3>Tumbler, lowball og old fashioned</h3>
<p>De lave, brede glas kaldes tumbler, lowball, rocks eller old fashioned. De har tung bund og stor åbning og er gode til whisky på is og til drinks som old fashioned. De er også de mest hverdagsvenlige, fordi de kan bruges til både vand, juice og spiritus.</p>
<h3>Stilkfri glas og glas med smal top</h3>
<p>Vil du lægge mærke til duften, er et glas, der snævrer ind mod toppen, ofte en fordel. Det samler aromaerne og leder dem mod næsen. Stilkfri glas som Riedels O-serie giver samme fornemmelse af kvalitet som vinglas, men uden stilken, der kan knække.</p>
<h3>Størrelse</h3>
<p>Et whiskyglas på 20–35 cl er det mest almindelige. Skal der is i, er det en fordel med lidt ekstra plads, så glasset ikke bliver for fuldt. Skænker du kun en lille dram, kan et mindre glas se bedre ud.</p>
<h3>Glas, krystal og vægt</h3>
<p>Krystalglas er ofte tyndere og klarere end almindeligt glas og giver mere lysbrydning. Tykbundede glas føles solide og isolerer hånden mod kulden fra isen. Vælg efter, hvad der føles godt i din hånd.</p>
<h3>Enkeltglas, sæt eller gave</h3>
<p>Enkeltglas er billigt og fleksibelt. Et sæt giver ensartethed, og et whiskysæt med karaffel er et godt gavevalg. Tjek altid, om glassene tåler opvaskemaskine, før du lægger dem derind, da krystal og mønstre kan blive matte.</p>
<p>Skal der også serveres andet i baren, kan du læse vores guide til <a href="/bedste-karaffel/">karaffel</a> og <a href="/bedste-oelglas/">ølglas</a>, og du finder meget mere under <a href="/servering/">servering</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvilket glas er bedst til whisky?', 'Et lavt tumbler- eller lowballglas er et godt valg til hverdag og til whisky på is. Vil du lægge vægt på duften, er et glas med smallere top en fordel.' ],
		[ 'Skal man drikke whisky af et tumblerglas?', 'Nej, det er ikke et krav, men tumblere er klassiske og praktiske. De ligger godt i hånden og har plads til is, hvis du ønsker det.' ],
		[ 'Hvor stort skal et whiskyglas være?', '20–35 cl er almindeligt. Drikker du whisky på is, er et lidt større glas rart, så der er plads til både is og drik.' ],
		[ 'Hvad er forskellen på et whiskyglas og et old fashioned-glas?', 'Der er næsten ingen forskel. Old fashioned er navnet på både drinken og den type lave, brede glas, som også bruges til whisky.' ],
		[ 'Er krystalglas bedre til whisky?', 'Krystalglas er ofte tyndere og klarere og bryder lyset flot. Almindeligt glas er mere robust og som regel billigere, så det handler om smag og budget.' ],
		[ 'Hvorfor har nogle whiskyglas mønstre i bunden?', 'Mønstre giver glasset et markant udtryk og et bedre greb. De fanger lyset og gør glasset mere spændende at se på, når der er whisky i.' ],
		[ 'Kan whiskyglas komme i opvaskemaskinen?', 'Mange kan, men tjek altid producentens anvisning. Krystal og glas med mønstre klarer sig ofte bedst med håndvask.' ],
		[ 'Skal jeg købe whiskyglas i sæt?', 'Et sæt giver ensartethed og er smart, hvis I er flere. Enkeltglas er billigere, og du kan købe løbende, hvis du vil starte småt.' ],
		[ 'Hvad er et stilkfrit whiskyglas?', 'Et stilkfrit glas har ingen fod og stilk, men står direkte på bordet. Det er mindre skrøbeligt og nemmere at opbevare end et glas med stilk.' ],
		[ 'Hvilken whiskyglas-gave er et sikkert valg?', 'Et sæt med karaffel og to glas er et sikkert gavevalg. Det ser fint ud, og modtageren får både noget at servere fra og noget at drikke af.' ],
	],
];
