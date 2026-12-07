<?php
/**
 * Omskrevet fra det gamle kitzhen.dk (/bedste-bagemaskine/). Fakta kun fra butikkernes produktdata. Ingen påstand om egne test.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-bagemaskine',
	'date'     => '2023-08-21 07:45:18',
	'title'    => 'Bagemaskine: Vores bud på de 3 bedste',
	'excerpt'  => 'En bagemaskine ælter, hæver og bager brødet for dig – du vågner op til friskbagt brød. Her er vores bud på de 3 bedste bagemaskiner fra de butikker, vi samarbejder med.',
	'more_cat' => 'broedmaskine',
	'intro'    => <<<'HTML'
<p>En bagemaskine – eller brødmaskine – klarer hele arbejdet: du kommer ingredienserne i, vælger et program, og maskinen ælter, hæver og bager brødet. Med en timer kan du vågne op til friskbagt brød. Mange kan også lave dej til boller og pizza, kage og marmelade.</p>
<p>Herunder er vores bud på de 3 bedste bagemaskiner hos de butikker, vi samarbejder med, lige nu.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8721325404213',
			'price'   => 1144,
			'name'    => 'Fornello Supremo bagemaskine',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Bager brød på op til 1000 g, har timer og et glutenfrit program – og bageformen har keramisk belægning.',
			'why'     => <<<'HTML'
<p>Fornello Supremo er bagemaskinen til husstanden, der spiser meget brød. Den kan bage brød på helt op til 1000 g, så et brød rækker til hele familien – eller til både morgenmad og madpakker.</p>
<p>Med timeren kan du fylde den om aftenen og have brødet klar, når du står op. Der er også et glutenfrit program, hvis nogen i familien skal undgå gluten. Bageformen har en keramisk belægning i stedet for klassisk nonstick, og maskinen kommer med 2 års garanti.</p>
HTML,
			'good'    => [ 'Familier – brød op til 1000 g', 'Glutenfrit brød', 'Morgenbrød klar, når du står op' ],
			'less'    => [ 'Dig, der kun bager små brød til én' ],
		],
		[
			'ean'     => '4011833001269',
			'price'   => 979,
			'name'    => 'Steba BM2 bagemaskine',
			'role'    => 'Bedst i stål',
			'reviews' => [],
			'verdict' => 'Bagemaskine i stål fra Steba, der klarer brød, kage og marmelade, uden at du selv skal ælte eller stå ved gryden.',
			'why'     => <<<'HTML'
<p>Steba BM2 er til dig, der kan lide hjemmebag, men ikke har tid til at ælte og passe dejen. Du kommer ingredienserne i, og maskinen ælter, hæver og bager. Den kan også bruges til kage og marmelade, så den ikke kun står fremme på brøddage.</p>
<p>Forskellen til Steba BM3 længere nede er især udseendet: BM2 har et ydre i stål, mens BM3 er hvid og billigere. Vælg BM2, hvis maskinen skal stå fremme ved siden af andre apparater i stål. Tjek brødstørrelser og programmer i produktbeskrivelsen, før du bestiller – især hvis I er mange, der skal mættes.</p>
HTML,
			'good'    => [ 'Køkkenet med apparater i stål', 'Brød, kage og marmelade i én maskine' ],
			'less'    => [ 'Dig, der vil have det størst mulige brød' ],
		],
		[
			'ean'     => '4011833001283',
			'price'   => 729,
			'name'    => 'Steba BM3',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Kompakt bagemaskine med touch-display, 12 programmer og forskudt start på op til 13 timer.',
			'why'     => <<<'HTML'
<p>Steba BM3 er en kompakt bagemaskine til den mindre husstand. Du kommer ingredienserne i, og den klarer resten – brød, kage og marmelade. Den bager brød på 500 eller 750 g, så du får friskt brød uden at have rester, der bliver tørre.</p>
<p>Du betjener den via et touch-display og vælger mellem 12 programmer og tre skorpefarver: lys, mellem og mørk. Med forskudt start på op til 13 timer kan brødet stå klar, når du kommer hjem fra arbejde, og det holdes varmt i op til en time efter bagning. Gennem det lille vindue i låget kan du holde øje med brødet.</p>
<p>Med 24 cm i bredden og en vægt på 4,65 kg tager den ikke meget plads på bordet. Bageskålen har nonstick, og målebæger, måleske og opskrifter følger med.</p>
HTML,
			'good'    => [ 'Singler og par', 'Små køkkener med begrænset plads', 'Friskt brød, når du kommer hjem' ],
			'less'    => [ 'Store familier – største brød er 750 g' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en bagemaskine</h2>
<h3>Brødstørrelse</h3>
<p>Bagemaskiner angives i gram. 750–1000 g passer til de fleste familier. Mange kan bage flere størrelser.</p>
<h3>Programmer</h3>
<p>Kig efter programmer til fuldkorn, glutenfri, dej og hurtigbagning – og en timer, så brødet er klar om morgenen.</p>
<h3>Ingrediensdispenser</h3>
<p>En automatisk dispenser tilsætter nødder og frø på det rigtige tidspunkt, så de ikke bliver knust.</p>
<p>Se alle <a href="/pizza-bagning/broedmaskine/">bagemaskiner</a>, eller ælt dejen i en <a href="/bedste-roeremaskine/">røremaskine</a> og bag den på et <a href="/bedste-bagestaal/">bagestål</a>.</p>
HTML,
	'faq'      => [
		[ 'Kan man bage rugbrød i en bagemaskine?', 'Nogle maskiner har et program til det, men rugbrød bliver ofte bedst i ovnen.' ],
		[ 'Hvorfor har brødet et hul i bunden?', 'Det er fra æltekrogen. Nogle maskiner har en krog, der folder sig ind før bagning.' ],
		[ 'Kan man lave pizzadej i en bagemaskine?', 'Ja, de fleste har et dejprogram, der ælter og hæver dejen.' ],
	],
];
