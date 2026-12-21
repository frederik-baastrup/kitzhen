<?php
/**
 * Omskrevet fra det gamle kitzhen.dk (/bedste-kaffekvaern/). Fakta kun fra butikkernes produktdata. Ingen påstand om egne test.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-kaffekvaern',
	'date'     => '2023-07-27 07:54:26',
	'title'    => 'Kaffekværn: Vores bud på de 5 bedste',
	'excerpt'  => 'Friskmalede bønner er det største løft, du kan give din kaffe. Her er vores bud på de 5 bedste kaffekværne fra de butikker, vi samarbejder med – elektriske og manuelle.',
	'more_cat' => 'kaffekvaern',
	'intro'    => <<<'HTML'
<p>Kaffe mister aroma meget hurtigt, når den er malet. Derfor er en kaffekværn den bedste investering, du kan gøre for din kaffe – uanset om du brygger filterkaffe, stempelkande, mokkakande eller espresso. Det vigtigste er, at kværnen maler ensartet, og at du kan indstille formalingen til din bryggemetode.</p>
<p>Herunder er vores bud på de 5 bedste kaffekværne fra de butikker, vi samarbejder med.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8017709339883',
			'price'   => 1495,
			'name'    => 'Smeg CGF02 kaffekværn',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Smegs elegante kværn med præcis formaling fra espresso til filterkaffe – og to års garanti.',
			'why'     => <<<'HTML'
<p>Smeg CGF02 er kaffekværnen til dig, der vil have friskmalet kaffe og et apparat, der pynter på køkkenbordet. Det stilrene design i sølv passer fint sammen med Smegs øvrige køkkenmaskiner, og betjeningen er så enkel, at både nybegyndere og erfarne hjemmebaristaer hurtigt er med.</p>
<p>Med de præcise indstillinger for formaling finder du nemt den rette grovhed, uanset om du laver espresso eller filterkaffe. Når bønnerne males lige før bryggning, får du mere aroma og en fyldigere kop.</p>
<p>Kværnen er bygget solidt i stål og Tritan og vejer 4,3 kg, så den står stabilt. Den måler 15 cm i bredden og 34,5 cm i højden, og der er to års garanti.</p>
HTML,
			'good'    => [ 'Dig, der skifter mellem espresso og filterkaffe', 'Køkkener med andre Smeg-apparater', 'Nem betjening' ],
			'less'    => [ 'Dig, der vil have en lille og let kværn' ],
		],
		[
			'ean'     => '4006950013196',
			'price'   => 837,
			'name'    => 'Peugeot Nostalgie kaffekværn',
			'role'    => 'Bedst manuel',
			'reviews' => [],
			'verdict' => 'Firkantet håndkværn med håndsving og en indbygget skuffe, der samler den friskmalede kaffe op.',
			'why'     => <<<'HTML'
<p>Peugeot Nostalgie er for dig, der godt kan lide, at kaffen tager et øjeblik. Du drejer selv håndsvinget – helt uden ledning og motorstøj, så den også kan bruges tidligt om morgenen uden at vække nogen. Den malede kaffe falder ned i en indbygget skuffe, som du trækker ud, når du skal hælde den i filteret eller kanden.</p>
<p>Grovheden indstiller du ved svinget: drej den ene vej for groftmalet kaffe til stempelkanden og den anden vej for finere kaffe. Den firkantede, klassiske form gør, at den lige så godt kan stå fremme på hylden som gemmes væk i et skab.</p>
HTML,
			'good'    => [ 'Dig, der vil have en stille kværn', 'Filterkaffe og stempelkande', 'Klassisk udseende i køkkenet' ],
			'less'    => [ 'Store mængder kaffe hver morgen – den drejes med hånden', 'Dig, der skal have en kværn med på tur' ],
		],
		[
			'ean'     => '5722000336525',
			'price'   => 469,
			'name'    => 'Nordic Sense kaffekværn 200 W',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Billig elektrisk kværn med konisk kværn og indstillinger fra espresso til stempelkande.',
			'why'     => <<<'HTML'
<p>Nordic Sense er et godt sted at starte, hvis du vil have friskmalet kaffe uden at bruge mange penge. Den maler med en konisk kværn i stedet for roterende knive, og det er netop den type, der giver en mere ensartet formaling – også i den billige ende.</p>
<p>Du indstiller grovheden efter bryggemetoden, så den kan bruges til alt fra espresso til stempelkande. Motoren er på 200 W, og bønnebeholderen tager op til 150 gram hele bønner, hvilket rækker til flere kander ad gangen.</p>
HTML,
			'good'    => [ 'Lavt budget', 'Dig, der brygger på flere måder' ],
			'less'    => [ 'Dig, der vil finjustere til espresso helt ned i detaljen' ],
		],
		[
			'ean'     => '9355973007398',
			'eans'    => [ '9355973007398', '9312432029797' ],
			'price'   => 1984,
			'name'    => 'Sage Smart Grinder Pro BCG820',
			'role'    => 'Bedst med display',
			'reviews' => [],
			'verdict' => 'Konisk stålkværn med 25 indstillinger, display og IQ-teknologi, der hjælper dig med at ramme den rette dosis.',
			'why'     => <<<'HTML'
<p>Sage Smart Grinder Pro er til dig, der vil have styr på detaljerne. Displayet viser dig overskueligt, hvad kværnen er i gang med, og Sages IQ-teknologi sørger for, at doseringen rammer rigtigt hver gang. Så bliver kaffen ens fra kop til kop.</p>
<p>Den koniske kværn i stål giver dig 25 forskellige indstillinger, så du kan gå fra fin espresso til grovere filterkaffe. Bønnebeholderen rummer 450 gram, så du skal ikke fylde på hver morgen, og der følger en beholder med til den malede filterkaffe.</p>
<p>Kabinettet er i stål, motoren yder 165 watt, og kværnen slukker selv, når den er færdig.</p>
HTML,
			'good'    => [ 'Espresso og filterkaffe', 'Dig, der vil have præcis dosering', 'Store bønnebeholdere' ],
			'less'    => [ 'Dig, der vil have en lille kværn' ],
		],
		[
			'ean'     => '8712072495128',
			'eans'    => [ '8712072495128', '8712072495104', '8712072495111' ],
			'price'   => 1899,
			'name'    => 'Moccamaster KM5 Burr kaffekværn',
			'role'    => 'Bedst design',
			'reviews' => [],
			'verdict' => 'Håndlavet kværn med 50 mm flade stålskiver og trinløs justering – 60 gram kaffe på under 30 sekunder.',
			'why'     => <<<'HTML'
<p>Moccamaster KM5 er kværnen til dig, der allerede har en Moccamaster på bordet – eller bare vil have en kværn, der ser lige så godt ud. Den er håndlavet i Holland af europæiske materialer og har det samme markante design som Moccamasters kaffemaskiner.</p>
<p>De flade stålskiver på 50 mm maler bønnerne til en ensartet størrelse, og du justerer formalingen trinløst. Derfor passer den til mange bryggemetoder. Den kraftige motor arbejder lydsvagt og maler 60 gram kaffe på under 30 sekunder. Tuden er formet, så den mindsker spild og statisk elektricitet i den malede kaffe.</p>
<p>Kværnen er godkendt af European Coffee Brewing Centre, og Moccamaster giver 5 års garanti.</p>
HTML,
			'good'    => [ 'Moccamaster-ejere', 'Filterkaffe og andre bryggemetoder', 'Dig, der vil have lang garanti' ],
			'less'    => [ 'Små køkkener – den vejer 5 kg' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en kaffekværn</h2>
<h3>Kværnhjul eller knive?</h3>
<p>En kværn med kværnhjul (burr) maler bønnerne ensartet. Billige kværne med roterende knive hakker bønnerne i forskellige størrelser og giver en ujævn kaffe. Vælg kværnhjul.</p>
<h3>Formaling til bryggemetoden</h3>
<p>Espresso kræver meget fin og præcis formaling. Mokkakande lidt grovere, filterkaffe mellem, og stempelkande groft. Tjek, at kværnen kan indstilles til det, du brygger.</p>
<h3>Elektrisk eller manuel?</h3>
<p>En elektrisk kværn er hurtig. En håndkværn er stille, billigere for samme kvalitet og kan tages med.</p>
<p>Se alle <a href="/kaffe-drikke/kaffekvaern/">kaffekværne</a>, og find bryggeren i guiderne til <a href="/bedste-espressomaskine/">espressomaskiner</a>, <a href="/bedste-mokkakande/">mokkakander</a> og <a href="/bedste-stempelkande/">stempelkander</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvorfor skal man male kaffen selv?', 'Malet kaffe mister aroma hurtigt. Friskmalede bønner giver en mere aromatisk kop.' ],
		[ 'Hvad er en burr-kværn?', 'En kværn med to kværnhjul, der knuser bønnerne til en ensartet størrelse.' ],
		[ 'Hvor fint skal kaffen males?', 'Fint til espresso, mellem til filterkaffe og groft til stempelkande.' ],
	],
];
