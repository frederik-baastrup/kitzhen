<?php
/**
 * Omskrevet fra det gamle kitzhen.dk (/bedste-stavblender/). Fakta kun fra butikkernes produktdata. Ingen påstand om egne test.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-stavblender',
	'date'     => '2023-06-20 08:57:26',
	'title'    => 'Stavblender: Vores bud på de 5 bedste',
	'excerpt'  => 'En stavblender blender suppe direkte i gryden og laver mayonnaise, pesto og smoothies. Her er vores bud på de 5 bedste stavblendere fra de butikker, vi samarbejder med.',
	'more_cat' => 'stavblender',
	'intro'    => <<<'HTML'
<p>Stavblenderen er et af de mest alsidige apparater i køkkenet. Du blender suppen direkte i gryden, laver mayonnaise på et minut, pisker flødeskum og blender smoothies – og den fylder næsten intet i skuffen. Mange leveres med en hakkeskål og et piskeris, så den også kan erstatte en minihakker og en håndmixer.</p>
<p>Herunder er vores bud på de 5 bedste stavblendere fra de butikker, vi samarbejder med.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4242005340583',
			'price'   => 799,
			'name'    => 'Bosch Serie 6 ErgoMaster MSM6M810 1200 W',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Kraftig stavblender på 1200 W i rustfrit stål med ergonomisk greb og nem hastighedskontrol.',
			'why'     => <<<'HTML'
<p>Bosch ErgoMaster Serie 6 MSM6M810 er en stavblender til hverdagen, der også kan tage fat, når det bliver hårdt. Motoren på 1200 W er beregnet til at klare hårde ingredienser, så den ikke kun er til suppe, men også til nødder, rodfrugter og tykke puréer.</p>
<p>Grebet er formet, så det ligger godt i hånden, og hastigheden styres enkelt, så du kan starte roligt og skrue op, når der er brug for det. Skaftet er i rustfrit stål, som er robust og nemt at skylle af efter brug. Det er et solidt valg til en fornuftig pris, hvis du bruger stavblenderen tit.</p>
HTML,
			'good'    => [ 'Dig, der bruger stavblenderen flere gange om ugen', 'Hårde råvarer og tykke puréer' ],
			'less'    => [ 'Dig, der vil have mange tilbehørsdele med i købet' ],
		],
		[
			'ean'     => '7610497620020',
			'price'   => 1199,
			'name'    => 'Bamix Classic 140 W',
			'role'    => 'Bedst til holdbarhed',
			'reviews' => [],
			'verdict' => 'Den schweiziske klassiker med AC-motor – til alt fra suppe til luftig flødeskum.',
			'why'     => <<<'HTML'
<p>Bamix er en schweizisk klassiker, der bruges i mange professionelle køkkener. Classic er en pålidelig og kraftfuld stavblender med en 140 W AC-motor, der klarer alt fra supper til luftig flødeskum. Watt-tallet ser lavt ud, men Bamix er kendt for at holde i mange år.</p>
HTML,
			'good'    => [ 'Dig, der vil have en stavblender for livet', 'Flødeskum og saucer' ],
			'less'    => [ 'Dig, der vil have mange tilbehørsdele' ],
		],
		[
			'ean'     => '4009839678356',
			'price'   => 730,
			'name'    => 'Zwilling XTEND trådløs',
			'role'    => 'Bedst trådløs',
			'reviews' => [],
			'verdict' => 'Trådløs stavblender med kraftig og støjsvag BLDC-motor – uden ledning i vejen.',
			'why'     => <<<'HTML'
<p>Zwilling XTEND kører på batteri. Den kraftige BLDC-motor giver høj ydeevne med jævn hastighed og støjsvag drift, og den er ideel til smoothies, supper og puréer. Uden ledning kan du blende ved komfuret uden at lede efter en stikkontakt. Batteriet sælges i en startpakke – tjek, hvad der følger med.</p>
HTML,
			'good'    => [ 'Køkkener med få stikkontakter', 'Dig, der har andre XTEND-produkter' ],
			'less'    => [ 'Lange opgaver som store mængder mos' ],
		],
		[
			'ean'     => '8021098001306',
			'price'   => 729,
			'name'    => 'Braun MultiQuick 7 MQ7035IWH',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Stavblender på 1000 W med trinløs hastighed, som du styrer med ét tryk på knappen.',
			'why'     => <<<'HTML'
<p>Braun MultiQuick 7 MQ7035IWH giver meget stavblender for pengene. Motoren på 1000 W har kræfter nok til hverdagens suppe, mos, dressinger og smoothies.</p>
<p>Hastigheden er trinløs og styres med knappen på håndtaget. Det gør det nemt at starte blødt, så det ikke sprøjter, og så give mere fart, når der er klumper tilbage.</p>
HTML,
			'good'    => [ 'Suppe og mos', 'Dig, der vil styre farten med én hånd' ],
			'less'    => [ 'Dig, der vil have mange tilbehørsdele' ],
		],
		[
			'ean'     => '8003299446735',
			'price'   => 559,
			'name'    => 'Alessi Plissé MDL10 stavblender',
			'role'    => 'Bedst design',
			'reviews' => [],
			'verdict' => 'Stavblender på 500 W med Michele De Lucchis plisserede design – fås i fire farver.',
			'why'     => <<<'HTML'
<p>Alessi Plissé er stavblenderen til dig, der vil have et apparat, der også ser godt ud. Den er tegnet af Michele De Lucchi, og den plisserede form blev hurtigt et hit. Den fås i fire farver, så du kan matche den med dit køkken.</p>
<p>Under designet gemmer sig en motor på 500 W, som du kører ved normal eller høj hastighed. Det er nok til hverdagens suppe, mos, saucer og smoothies.</p>
<p>Kabinettet er i termoplast og er let at gøre rent, og der er 2 års garanti.</p>
HTML,
			'good'    => [ 'Dig, der går op i design', 'Hverdagens suppe og mos', 'Gave til den designglade' ],
			'less'    => [ 'Dig, der vil have meget tilbehør', 'Dig, der vil have turboknap' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en stavblender</h2>
<h3>Effekt og hastigheder</h3>
<p>Mere effekt blender hurtigere og klarer hårdere ting. Flere hastigheder eller en trinløs regulering gør det nemmere at styre, så det ikke sprøjter.</p>
<h3>Fod i metal eller plast</h3>
<p>En fod i metal kan bruges direkte i den varme gryde og holder længere. Plast kan blive misfarvet og tåler ikke altid høje temperaturer.</p>
<h3>Tilbehør</h3>
<p>Hakkeskål, piskeris og blenderbæger gør stavblenderen mere alsidig. Har du ikke brug for det, kan du spare penge ved at vælge en model uden.</p>
<p>Se alle <a href="/koekkenmaskiner/stavblender/">stavblendere</a>, eller se vores guides til <a href="/bedste-blender/">blendere</a> og <a href="/bedste-mini-foodprocessor/">mini-foodprocessorer</a>.</p>
HTML,
	'faq'      => [
		[ 'Kan man blende varm suppe med en stavblender?', 'Ja, det er en af de største fordele. Tag gryden af varmen, og hold foden helt nede i suppen, så det ikke sprøjter.' ],
		[ 'Kan en stavblender lave flødeskum?', 'Ja, med et piskeris eller en særlig piskeskive. Mange stavblendere leveres med et.' ],
		[ 'Hvor mange watt skal en stavblender have?', 'Til suppe og mos er 600–1000 W rigeligt. Watt-tallet afhænger dog også af motortypen.' ],
	],
];
