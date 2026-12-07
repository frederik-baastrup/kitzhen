<?php
/**
 * Ny købsguide (30. nov. 2026) ud fra søgeordet "cocktailshaker". Fakta kun fra butikkernes produktdata og generel købsrådgivning.
 * Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-cocktailshaker',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'cocktailshaker',
	'title'    => 'Cocktailshaker: Vores bud på de 5 bedste cocktailshakere',
	'excerpt'  => 'Fra den billige Boston shaker til designklassikeren af Arne Jacobsen: her er vores bud på de 5 bedste cocktailshakere fra de butikker, vi samarbejder med, samt en guide til Boston, 3-delt og barsæt.',
	'more_cat' => 'kaffe-drikke',
	'intro'    => <<<'HTML'
<p>En cocktailshaker er hjertet i hjemmebaren. Med den kan du afkøle og blande alt fra sours og daiquiri til whiskey sour og margarita, så drinken bliver kold, luftig og velblandet. Men hvilken type skal du vælge? Og skal du have en shaker alene eller et helt barsæt?</p>
<p>Her er vores bud på de 5 bedste cocktailshakere lige nu. Vi har valgt dem, så de dækker begge de store typer, Boston og 3-delt, og forskellige budgetter: en billig Boston shaker, en 3-delt shaker til begyndere, en shaker med silikonepakninger, et komplet barsæt og en designklassiker. Nederst finder du en guide til de forskellige typer, materialer og størrelser.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7090050980042',
			'price'   => 191,
			'name'    => 'Cocktail Club shaker, 3 dele',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Tredelt shaker i rustfrit stål med kop, låg og si – alt du skal bruge til drinks, der skal rystes.',
			'why'     => <<<'HTML'
<p>Cocktail Club-shakeren er en 3-delt model i rustfrit stål af høj kvalitet. Den består af en kop, et låg og en si, så du har alt i ét: du ryster, og når du hælder, holder sien is og frugt tilbage.</p>
<p>Den tredelte opbygning er let at bruge, også hvis du aldrig har lavet cocktails før. Det er et godt grundvalg til hjemmebaren, og det er netop den slags shaker, mange starter med.</p>
HTML,
			'good'    => [ 'Begynderen i hjemmebaren', 'Dig, der vil have det hele i én' ],
			'less'    => [ 'Dig, der vil ryste mange drinks hurtigt' ],
		],
		[
			'ean'     => '8711369596395',
			'eans'    => [ '8711369596395', '8711369593042' ],
			'price'   => 85,
			'name'    => 'Hendi Boston shaker 800 ml',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Klassisk Boston shaker i rustfrit stål med 0,8 liters kapacitet – til en meget lav pris.',
			'why'     => <<<'HTML'
<p>Hendi Boston shakeren er en klassisk Boston i robust rustfrit stål med en kapacitet på 0,8 liter. Den består af to dele, der sættes sammen, og er et favoritredskab for dem, der vil lave drinks hurtigt og i større portioner.</p>
<p>Prisen er lav, og den er lavet i robust rustfrit stål. Du skal bruge en separat si, når du hælder drinken af – men det er netop sådan, de professionelle gør. Det er et oplagt valg, hvis du gerne vil prøve Boston-stilen uden at bruge mange penge.</p>
HTML,
			'good'    => [ 'Dig, der vil prøve Boston shaker', 'Dig, der vil have en billig, solid shaker' ],
			'less'    => [ 'Dig, der vil have si indbygget' ],
		],
		[
			'ean'     => '0840097780863',
			'price'   => 262,
			'name'    => 'Oxo cocktailshaker i stål',
			'role'    => 'Bedst til tæt lukning',
			'reviews' => [],
			'verdict' => 'Stilfuld shaker i rustfrit stål på 530 ml med to silikonepakninger.',
			'why'     => <<<'HTML'
<p>Oxo-shakeren er stilfuld og praktisk i rustfrit stål. Den har en kapacitet på 530 ml og er cirka 24,1 cm høj, så den ligger godt i hånden. To silikonepakninger gør, at låget sidder tæt, når du ryster.</p>
<p>Den er lavet til at gøre cocktailblanding både enkel og pæn, og den passer godt til en hjemmebar, hvor shakeren skal stå fremme. Størrelsen er god til to drinks ad gangen.</p>
HTML,
			'good'    => [ 'Dig, der vil have en pæn shaker til hjemmebaren', 'Cocktails til to' ],
			'less'    => [ 'Større selskaber, hvor du skal lave mange drinks på én gang' ],
		],
		[
			'ean'     => '7350101112854',
			'price'   => 199,
			'name'    => 'Mareld Boston shaker barsæt, 6 dele',
			'role'    => 'Bedst som barsæt',
			'reviews' => [],
			'verdict' => 'Barsæt i 6 dele med Boston shaker – et nemt udgangspunkt til cocktails derhjemme.',
			'why'     => <<<'HTML'
<p>Mareld Boston-barsættet er til dig, der gerne vil have mere end bare en shaker. Sættet har 6 dele med en Boston shaker og redskaber, så du kan begynde at lave drinks med det samme uden at skulle købe ekstra.</p>
<p>Det er også en fin gave til en, du holder af, og et nemt valg, hvis du ikke ved, hvilke redskaber der hører til. Du får et samlet sæt, der er sat sammen til formålet.</p>
HTML,
			'good'    => [ 'Gaven til cocktailelskeren', 'Dig, der vil starte hjemmebaren på en gang' ],
			'less'    => [ 'Dig, der allerede har barredskaber' ],
		],
		[
			'ean'     => '5709846000193',
			'price'   => 999,
			'name'    => 'Stelton AJ Cylinda-line cocktailshaker 0,75 liter',
			'role'    => 'Bedst til designet',
			'reviews' => [],
			'verdict' => 'Ikonisk stålshaker designet af Arne Jacobsen i 1969 med plads til 0,75 liter.',
			'why'     => <<<'HTML'
<p>Cylinda-line-shakeren fra Stelton er designet af Arne Jacobsen i 1969 og har det stilfulde cylinda-look, der giver baren et eksklusivt pust. Den er i stål og rummer 0,75 liter.</p>
<p>Låget glider nemt på plads, så du hurtigt og ubesværet kan lave din favoritdrink. Det er en shaker, der er lige så flot at stille frem som at bruge, og derfor et naturligt valg til den, der vil have designklassikere i køkkenet eller på barvognen.</p>
HTML,
			'good'    => [ 'Designelskere', 'Gaven, der skal imponere' ],
			'less'    => [ 'Dig, der vil have den billigste shaker' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige cocktailshaker</h2>
<p>Der findes tre hovedtyper af shakere, og valget handler mest om, hvor erfaren du er, og hvor mange drinks du laver ad gangen.</p>
<h3>Boston shaker</h3>
<p>Boston-shakeren består af to dele, der sættes sammen – ofte to stålkopper, nogle gange en i stål og en i glas. Den er hurtig at bruge, rummer meget og er favorit blandt professionelle. Til gengæld skal du bruge en separat si til at holde isen tilbage, og det kræver lidt øvelse at åbne den, når den er kold.</p>
<h3>3-delt shaker (cobbler)</h3>
<p>Den 3-delte shaker har kop, si og låg i ét. Den er nemmest for begyndere, fordi du ikke skal bruge ekstra redskaber, og den er god til en eller to drinks ad gangen. Den kan til gengæld sidde fast, når stålet bliver koldt, og er sjældent så stor som en Boston.</p>
<h3>Fransk shaker</h3>
<p>Den franske eller parisiske shaker er to dele med en glat form og uden indbygget si. Den er elegant og bruges af mange bartendere, men kræver også en separat si.</p>
<h3>Materiale og størrelse</h3>
<p>Rustfrit stål er det mest holdbare og bedst til at afkøle drinken hurtigt. Glas kan vise drinkens farve, men er skrøbeligt. Til to drinks er 500–750 ml nok. Skal du lave til flere, er 800 ml eller større bedre.</p>
<h3>Barsæt eller enkelt shaker</h3>
<p>Et barsæt giver dig shaker, si, målebæger og ofte andre redskaber i ét, og er et godt valg til nybegynderen eller gavegiveren. Har du allerede redskaber, er en enkelt shaker billigere.</p>
<p>Til drinks hører is, så se også vores guide til <a href="/bedste-isterningmaskine/">isterningmaskine</a>, og find alt til baren under <a href="/kaffe-drikke/">kaffe og drikke</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvilken cocktailshaker er bedst til begyndere?', 'En 3-delt shaker er nemmest, fordi den har si og låg i ét. Du skal ikke bruge ekstra redskaber, og den er nem at åbne og rengøre.' ],
		[ 'Hvad er forskellen på en Boston shaker og en 3-delt shaker?', 'Boston shakeren er to dele, der sættes sammen, og kræver en separat si. Den 3-delte har kop, si og låg i ét og er lettere for begyndere.' ],
		[ 'Hvad skal en cocktailshaker være lavet af?', 'Rustfrit stål er mest holdbart og afkøler hurtigt. Glas er pænt, men skrøbeligt. De fleste vælger stål til hverdag.' ],
		[ 'Hvor stor skal en shaker være?', '500–750 ml er nok til to drinks. Skal du lave mange drinks ad gangen, er en shaker på 800 ml eller mere bedre.' ],
		[ 'Hvordan åbner jeg en shaker, der sidder fast?', 'Det sker, når stålet bliver koldt og trækker sig sammen. Slå let på siden med håndfladen, eller hold shakeren under lunkent vand et øjeblik.' ],
		[ 'Skal jeg bruge en si, når jeg bruger en Boston shaker?', 'Ja, en Boston shaker har ikke si indbygget, så du bruger en separat si, når du hælder drinken af. Det holder is og frugt tilbage.' ],
		[ 'Hvor længe skal man ryste en cocktail?', 'Typisk 10–15 sekunder, til shakeren er iskold udenpå. Så er drinken afkølet og lidt fortyndet af isen.' ],
		[ 'Kan en shaker komme i opvaskemaskinen?', 'Mange stålshakere kan, men tjek altid producentens anvisning. Skyl dem gerne efter brug, især efter drinks med sukker eller æggehvide.' ],
		[ 'Skal jeg købe et barsæt eller en enkelt shaker?', 'Et barsæt er smart, hvis du starter fra bunden. Har du allerede målebæger, si og barske, er en enkelt shaker billigere.' ],
		[ 'Kan man lave andet end cocktails i en shaker?', 'Ja, du kan blande iskaffe, mocktails og dressing. Rengør shakeren grundigt bagefter, så smagen ikke sidder i.' ],
	],
];
