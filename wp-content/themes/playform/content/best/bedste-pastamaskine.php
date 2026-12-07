<?php
/**
 * Omskrevet fra det gamle kitzhen.dk (/bedste-pastamaskine/). Fakta kun fra butikkernes produktdata. Ingen påstand om egne test.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-pastamaskine',
	'date'     => '2023-06-20 07:57:40',
	'title'    => 'Pastamaskine: Vores bud på de 5 bedste',
	'excerpt'  => 'Med en pastamaskine laver du frisk pasta som i Italien. Her er vores bud på de 5 bedste pastamaskiner fra de butikker, vi samarbejder med – med håndsving og med motor.',
	'more_cat' => 'pastamaskine',
	'intro'    => <<<'HTML'
<p>Frisk pasta smager anderledes end tørret – blødere, mere æggende og med en dejlig bid. Med en pastamaskine ruller du dejen tynd og skærer den i tagliatelle, spaghetti eller plader til lasagne og ravioli. Dejen er bare mel, æg og lidt salt.</p>
<p>Herunder er vores bud på de 5 bedste pastamaskiner fra de butikker, vi samarbejder med.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8000011010090',
			'eans'    => [ '8000011010090', '8000011010120', '8000011010106', '8000011010144', '8000011010083' ],
			'price'   => 929,
			'name'    => 'Marcato Atlas 150+',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Klassisk italiensk pastamaskine med håndsving og 10 tykkelser – kan bygges ud med flere pastatyper.',
			'why'     => <<<'HTML'
<p>Marcato Atlas 150+ er den klassiske, manuelle pastamaskine, der passer både til dig, der skal lave frisk pasta for første gang, og til dig, der gerne nørder med dejen. Du drejer selv på håndsvinget og har fuld kontrol hele vejen fra den første udrulning til de færdige pastastrimler.</p>
<p>Med 10 indstillinger ruller du dejen præcis så tynd, som opskriften kræver. Derefter laver du lasagneplader og to slags pasta direkte i maskinen, og pastaen holder formen, når den koger. Vil du prøve flere slags pasta, kan maskinen bygges ud med tilbehør, så den vokser med dine ambitioner.</p>
<p>Den er lavet i Italien i stål og aluminium, vejer 2,6 kg og sidder fast på bordet med den medfølgende bordklemme. Den skal ikke i opvaskemaskinen.</p>
HTML,
			'good'    => [ 'Lasagneplader og frisk pasta fra bunden', 'Både nybegyndere og erfarne', 'Dig, der vil kunne udbygge med tilbehør' ],
			'less'    => [ 'Store mængder alene – det er rart at have en hjælper' ],
		],
		[
			'ean'     => '8000011010151',
			'price'   => 1524,
			'name'    => 'Marcato Atlasmotor+',
			'role'    => 'Bedst med motor',
			'reviews' => [],
			'verdict' => 'Atlas med indbygget motor: begge hænder fri, 10 tykkelser og lasagne, fettuccine og tagliolini.',
			'why'     => <<<'HTML'
<p>Marcato Atlasmotor+ er den klassiske Atlas med en indbygget motor. Du skal ikke dreje på et håndsving, så du har begge hænder fri til at føre dejen ind og tage imod pastapladerne. Det gør det langt nemmere at lave pasta alene – og hurtigere, når der skal laves flere portioner.</p>
<p>Med 10 tykkelser ruller du alt fra kraftige plader til helt tynde, og motoren giver et jævnt flow og et ensartet resultat hver gang. Valserne er op til 150 mm brede, og du kan lave lasagneplader, fettuccine og tagliolini direkte. Med tilbehør kan du lave endnu flere slags pasta.</p>
<p>Maskinen står på enhver plan flade uden bordklemme, men kan også bruges med klemme og håndsving, hvis du vil. Den er lavet i Italien og må ikke i opvaskemaskinen.</p>
HTML,
			'good'    => [ 'Dig, der laver pasta alene', 'Store portioner', 'Dig, der vil have mindre arbejde med armen' ],
			'less'    => [ 'Dig, der vil holde prisen nede' ],
		],
		[
			'ean'     => '8003705116085',
			'price'   => 705,
			'name'    => 'Ariete Pasta maker',
			'role'    => 'Nem at komme i gang med',
			'reviews' => [],
			'verdict' => 'Enkel pastamaskine med 10 indstillinger og 9 tykkelser – nem at gå til, også første gang.',
			'why'     => <<<'HTML'
<p>Ariete Pasta maker er til dig, der vil i gang med frisk pasta uden at skulle lære en masse først. Maskinen er nem at betjene, så alle i familien kan være med til at lave pasta, som var den hentet i Italien.</p>
<p>Den har 10 indstillinger, der giver dig 9 forskellige tykkelser. Det betyder, at du kan skifte mellem tynde og lidt kraftigere plader og lave forskellige slags pasta efter, hvad du har lyst til den dag.</p>
<p>Maskinen er 23,5 cm lang og 16,5 cm bred, så den tager ikke meget plads på køkkenbordet eller i skabet.</p>
HTML,
			'good'    => [ 'Begyndere', 'Dig, der vil have det nemt', 'Familier, der vil lave pasta sammen' ],
			'less'    => [ 'Dig, der vil have den klassiske Atlas' ],
		],
		[
			'ean'     => '4006664284004',
			'price'   => 399,
			'name'    => 'Gefu Perfetta pastamaskine',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Manuel pastamaskine i stål til lasagne, tagliatelle og tagliolini – med skridsikker base og 5 års garanti.',
			'why'     => <<<'HTML'
<p>Gefu Perfetta er den oplagte pastamaskine, hvis du vil prøve kræfter med frisk pasta uden at bruge mange penge. Den ruller plader til lasagne og skærer tagliatelle og de tynde tagliolini, så du har de vigtigste italienske klassikere dækket.</p>
<p>Maskinen er i stål, har et moderne udseende og er nem at gå til. Den skridsikre base holder den stabilt på bordet, mens du drejer, så du har styr på dejen. Her er den i stål, men den findes også i flere farver.</p>
<p>Den skal ikke i opvaskemaskinen – børst dejrester af, når de er tørre. Gefu giver 5 års garanti.</p>
HTML,
			'good'    => [ 'Dig, der vil prøve at lave pasta', 'Lasagne, tagliatelle og tagliolini', 'Lavt budget' ],
			'less'    => [ 'Opvaskemaskine – den skal rengøres tørt' ],
		],
		[
			'ean'     => '3800139284008',
			'price'   => 549,
			'name'    => 'Luigi Ferrero italiensk pastamaskine med tilbehør',
			'role'    => 'Flest valser med i kassen',
			'reviews' => [],
			'verdict' => 'Kraftig pastamaskine med tre slags valser – plader til lasagne og ravioli, tagliatelle og tynd pasta.',
			'why'     => <<<'HTML'
<p>Luigi Ferrero er en klassisk italiensk pastamaskine, der kommer med mere i kassen end de fleste. Du får tre forskellige valser, så du kan rulle plader til lasagne og ravioli og skære både tagliatelle og en tyndere pasta uden at købe ekstra tilbehør.</p>
<p>Maskinen er bygget solidt, og det mærkes, når dejen skal igennem valserne flere gange. Den er et godt valg, hvis du vil have flere pastatyper fra starten til en pris, der ligger under Atlas-maskinerne i guiden.</p>
HTML,
			'good'    => [ 'Lasagne, ravioli og tagliatelle', 'Dig, der vil have tilbehøret med fra start' ],
			'less'    => [ 'Dig, der vil lave mange andre pastaformer end de tre' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger og bruger du en pastamaskine</h2>
<h3>Manuel, med motor eller tilbehør?</h3>
<p>En manuel pastamaskine er billig og holder i mange år, men kræver en ekstra hånd. En maskine med motor giver begge hænder fri. Har du en KitchenAid-røremaskine, kan du også købe pastavalser som tilbehør.</p>
<h3>Sådan laver du pastadej</h3>
<p>Brug 100 g tipo 00-mel pr. æg. Ælt dejen glat i 8–10 minutter, og lad den hvile i en halv time. Rul den gennem maskinen fra den bredeste til den tyndeste indstilling.</p>
<h3>Rengøring</h3>
<p>En pastamaskine må aldrig vaskes i vand. Lad dejrester tørre, og børst dem af med en tør pensel.</p>
<p>Se alle <a href="/pizza-bagning/pastamaskine/">pastamaskiner</a>, og find tallerkenerne i guiden til <a href="/bedste-italiensk-pastatallerken/">italienske pastatallerkener</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvilket mel skal man bruge til pasta?', 'Italiensk tipo 00-mel giver en fin og smidig dej. Durumhvedemel bruges ofte til pasta uden æg.' ],
		[ 'Kan man vaske en pastamaskine?', 'Nej. Vand får den til at ruste. Børst dejrester af med en tør pensel, når de er tørre.' ],
		[ 'Hvor længe holder frisk pasta?', 'Et par dage i køleskabet, eller du kan tørre eller fryse den.' ],
	],
];
