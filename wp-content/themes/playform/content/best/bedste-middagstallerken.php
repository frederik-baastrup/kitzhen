<?php
/**
 * Ny købsguide (30. nov. 2026) ud fra søgeordet "middagstallerken". Fakta kun fra butikkernes produktdata og generel købsrådgivning.
 * Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-middagstallerken',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'middagstallerken',
	'title'    => 'Middagstallerken: Vores bud på de 5 bedste middagstallerkener',
	'excerpt'  => 'Her er vores bud på de 5 bedste middagstallerkener fra de butikker, vi samarbejder med: fra billigt stentøj til designklassikere i porcelæn. Plus en guide til størrelse, materiale og opvask.',
	'more_cat' => 'servering',
	'intro'    => <<<'HTML'
<p>Middagstallerkenen er den, du bruger mest. Den skal kunne klare fredagstacoen, søndagsstegen og den hurtige hverdagsmiddag, og den skal se pæn ud på bordet. Men hvilken størrelse skal du vælge? Er porcelæn bedre end stentøj? Og skal du købe fire, seks eller flere?</p>
<p>Her er vores bud på de 5 bedste middagstallerkener lige nu. Vi har valgt dem, så de dækker forskellige behov og budgetter: en billig stentøjstallerken, en hvid svensk klassiker, et stort sæt til hele familien, en designklassiker og en farverig serie. Nederst i guiden gennemgår vi, hvad du skal tænke over, inden du køber: størrelse, materiale, farve og vedligehold.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7320061191008',
			'price'   => 148,
			'name'    => 'Rörstrand Swedish Grace middagstallerken, 27 cm, hvid',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Hvid middagstallerken på 27 cm med Louise Adelborgs enkle mønster fra 1930 – en klassiker, der passer til det meste.',
			'why'     => <<<'HTML'
<p>Swedish Grace blev skabt af Louise Adelborg i 1930, og serien har siden fundet vej til rigtig mange hjem. Middagstallerkenen på 27 cm har et enkelt mønster, som giver den lidt liv uden at tage opmærksomheden fra maden.</p>
<p>Den hvide udgave er et sikkert valg, fordi den passer lige godt til hverdagsmaden og pænere middage. Serien rummer også dybe tallerkener, skåle og krus, så du kan bygge et stel op over tid i stedet for at købe det hele på én gang.</p>
HTML,
			'good'    => [ 'Dig, der vil have en tidløs hvid tallerken', 'Dig, der vil bygge et stel op over tid' ],
			'less'    => [ 'Dig, der vil have farver og mønstre' ],
		],
		[
			'ean'     => '5709554883422',
			'price'   => 46,
			'name'    => 'Aida Groovy middagstallerken, 27 cm',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Glaseret stentøj med fine riller langs kanten og en lav pris.',
			'why'     => <<<'HTML'
<p>Aida Groovy er en middagstallerken i glaseret stentøj på 27 cm. Hele kanten er pyntet med fine riller, der giver tallerkenen et elegant udtryk og et lille ekstra liv, selv når den er tom.</p>
<p>Prisen gør den til et oplagt valg, hvis du skal dække op til mange, skal have ekstra tallerkener til gæster, eller hvis du er i gang med at indrette dit første køkken. Serien findes også i flere andre former, så du kan udvide, når du får lyst.</p>
HTML,
			'good'    => [ 'Det første køkken', 'Dig, der skal have mange tallerkener billigt' ],
			'less'    => [ 'Dig, der vil have porcelæn med klassisk finish' ],
		],
		[
			'ean'     => '5709554149665',
			'eans'    => [ '5709554149665', '5709554149962', '5709554157776', '5709554144967' ],
			'price'   => 749,
			'name'    => 'Aida RAW middagstallerkener, 28 cm, 6 stk.',
			'role'    => 'Bedst som sæt',
			'reviews' => [],
			'verdict' => 'Seks middagstallerkener på 28 cm i RAW-serien, klar til hele bordet.',
			'why'     => <<<'HTML'
<p>Aida RAW-sættet indeholder seks middagstallerkener, der hver måler 28 cm. Det er en generøs størrelse, der giver god plads til både kød, kartofler og grønt, uden at maden vælter ud over kanten.</p>
<p>Køber du et sæt, får du ens tallerkener på én gang og slipper for at samle dem enkeltvis. Det er smart, når du skal dække op til hele familien eller til et selskab. RAW-serien har et råt, naturligt udtryk og findes i flere former, så den kan udvides med skåle og dybe tallerkener.</p>
HTML,
			'good'    => [ 'Familier på fire til seks personer', 'Dig, der vil have ens tallerkener i ét køb' ],
			'less'    => [ 'Dig, der kun skal bruge få tallerkener' ],
		],
		[
			'ean'     => '5713275243618',
			'price'   => 270,
			'name'    => 'Georg Jensen Koppel middagstallerken, 27 cm',
			'role'    => 'Bedst til designet',
			'reviews' => [],
			'verdict' => 'Hvid porcelænstallerken tegnet af Henning Koppel i 1960’erne.',
			'why'     => <<<'HTML'
<p>Koppel-tallerkenen fra Georg Jensen har et enkelt, elegant og funktionelt design i hvidt porcelæn. Den blev tegnet i 1960’erne af den anerkendte designer Henning Koppel, og den hører til en serie, der stadig har sin plads i danske hjem.</p>
<p>Den hvide farve og de rene linjer gør, at den passer til hverdag og til de festlige anledninger. Det er et valg for dig, der vil have en tallerken med en historie, og som kan stå frem på bordet i mange år.</p>
HTML,
			'good'    => [ 'Designelskere', 'Dig, der vil have en tallerken til både hverdag og fest' ],
			'less'    => [ 'Dig, der vil spare penge' ],
		],
		[
			'ean'     => '5713959020078',
			'price'   => 135,
			'name'    => 'Knabstrup Colorit middagstallerken, 27 cm',
			'role'    => 'Bedst til farver',
			'reviews' => [],
			'verdict' => 'Farverig middagstallerken fra Knabstrup, søsterserie til det klassiske stel fra 1960’erne.',
			'why'     => <<<'HTML'
<p>Knabstrup Colorit er en farverig søsterserie til Knabstrups klassiske service fra 1960’erne. Tallerkenerne har et enkelt og stilrent udtryk, og farverne giver bordet liv. Størrelsen er 27 cm, som er en god middagstallerken til de fleste retter.</p>
<p>Serien findes i flere farver, så du kan blande dem på bordet eller vælge én nuance, der matcher dit køkken. Det er et godt valg, hvis du synes, hvide tallerkener bliver for stille.</p>
HTML,
			'good'    => [ 'Dig, der vil have farver på bordet', 'Dig, der kan lide at blande nuancer' ],
			'less'    => [ 'Dig, der foretrækker rent hvidt' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige middagstallerken</h2>
<p>Tallerkener er noget, du skal leve med i mange år. Derfor er det værd at tænke over størrelse, materiale og udtryk, før du vælger.</p>
<h3>Størrelse</h3>
<p>De fleste middagstallerkener er 25–28 cm i diameter. 26–27 cm er et godt hverdagsmål, mens 28 cm og derover giver mere plads til store portioner og er populært i restaurantstil. Små tallerkener på 24–25 cm passer til mindre appetitter og til at holde portionerne i ro.</p>
<h3>Porcelæn eller stentøj</h3>
<p>Porcelæn er finere og lettere i udtrykket og passer ofte til både hverdag og fest. Stentøj er mere rustikt og kan have et mere håndlavet look. Begge dele kan være glaserede og holdbare, men tjek altid producentens anvisning for opvask og mikroovn.</p>
<h3>Farve og stil</h3>
<p>Hvide tallerkener er sikre og lader maden stå i centrum. Farvede og mønstrede tallerkener giver personlighed, men kan blive trættende over tid. En god mellemvej er hvidt som base og farver til de små tallerkener og skåle.</p>
<h3>Antal og serie</h3>
<p>Køb mindst så mange tallerkener, som der er personer i husstanden, og gerne et par ekstra til gæster. Vælg helst en serie, der også har dybe tallerkener, så du kan bygge videre. Mange vælger sæt i 4 eller 6 for at få ens tallerkener med det samme.</p>
<h3>Vedligehold</h3>
<p>De fleste tallerkener kan i opvaskemaskinen, men tjek altid anvisningen, især hvis tallerkenen har guld, metal eller en særlig glasur.</p>
<p>Læs også vores guide til <a href="/bedste-dybe-tallerkener/">dybe tallerkener</a> og <a href="/bedste-bestiksaet/">bestiksæt</a>, og find mere under <a href="/servering/">servering</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvor stor er en middagstallerken?', 'De fleste er mellem 25 og 28 cm i diameter. 26–27 cm er det mest almindelige mål til hverdagsbrug.' ],
		[ 'Hvad er forskellen på en middagstallerken og en frokosttallerken?', 'En middagstallerken er større, typisk 25–28 cm, mens en frokosttallerken ofte er 20–23 cm. Frokosttallerkenen bruges til lettere måltider og som mellemstørrelse.' ],
		[ 'Er porcelæn eller stentøj bedst til tallerkener?', 'Begge dele fungerer fint i hverdagen. Porcelæn er finere og lettere, mens stentøj har et mere rustikt udtryk, så det handler om stil.' ],
		[ 'Kan middagstallerkener komme i opvaskemaskinen?', 'De fleste kan, men tjek altid producentens anvisning. Tallerkener med guld eller metal er ofte bedst med håndvask.' ],
		[ 'Hvor mange middagstallerkener skal jeg købe?', 'Mindst én pr. person i husstanden og gerne et par ekstra til gæster. Et sæt på 4 eller 6 er et godt udgangspunkt.' ],
		[ 'Hvilken farve middagstallerken er bedst?', 'Hvid er det sikre valg, fordi den passer til alt og lader maden stå i centrum. Farver giver personlighed, men er mere en smagssag.' ],
		[ 'Er store tallerkener et problem i skabet?', 'De fylder mere, så mål hylden, før du køber. Har du lidt plads, kan du vælge 26–27 cm i stedet for 28 cm eller mere.' ],
		[ 'Kan jeg blande forskellige tallerkener?', 'Ja, mange blander gerne farver og serier. Hold dig til samme størrelse og et gennemgående tema, så bordet ser roligt ud.' ],
		[ 'Tåler tallerkener mikroovn?', 'Mange gør, men det afhænger af materiale og dekoration. Tjek producentens anvisning, før du varmer mad op.' ],
		[ 'Hvad er den bedste middagstallerken til et nyt køkken?', 'En enkel hvid eller neutral tallerken i en serie, du kan udvide. Så kan du tilføje dybe tallerkener og skåle, efterhånden som du får brug for dem.' ],
	],
];
