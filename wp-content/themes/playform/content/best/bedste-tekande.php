<?php
/**
 * Ny købsguide (30. nov. 2026) ud fra søgeordet "tekande". Fakta kun fra butikkernes produktdata og generel købsrådgivning.
 * Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-tekande',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'tekande',
	'title'    => 'Tekande: Vores bud på de 5 bedste tekander',
	'excerpt'  => 'Løse teblade fortjener en ordentlig kande. Her er vores bud på de 5 bedste tekander fra de butikker, vi samarbejder med – i glas, stål, stentøj og emaljeret støbejern.',
	'more_cat' => 'kaffe-drikke',
	'intro'    => <<<'HTML'
<p>En god kop te begynder med en god kande. Teen skal have plads til at folde sig ud, vandet skal holde varmen, og kanden skal være let at hælde fra og nem at rengøre. En tekande er ikke bare et serveringskar – den er med til at bestemme, hvordan teen smager.</p>
<p>Her er vores bud på de 5 bedste tekander lige nu. Vi har valgt kander i forskellige materialer og prisklasser: en klassisk hvid kande, der tåler opvaskemaskine, en stor kande til selskabet, en elegant kande med bambushåndtag, en prisvenlig glaskande og en emaljeret kande, der holder godt på varmen. Til sidst får du en købsguide, der hjælper dig med at vælge materiale, størrelse og filter.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '6411800184953',
			'price'   => 397,
			'name'    => 'Iittala Teema tekande 1 liter',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Hvid tekande på 1 liter fra Iittalas Teema-serie, der tåler opvaskemaskine, mikrobølgeovn og fryser.',
			'why'     => <<<'HTML'
<p>Iittala Teema er en enkel, hvid kande, der passer ind på næsten ethvert bord, både til morgenteen i hverdagen og når der kommer gæster. Den rummer 1 liter, hvilket rækker til to-tre store krus eller fire mindre kopper.</p>
<p>Det praktiske er, at kanden tåler både opvaskemaskine, mikrobølgeovn og fryser, så du ikke skal tænke over, hvordan den bliver gjort ren. Teema er en stor serie med kopper, skåle og tallerkener i mange størrelser og farver, så kanden er nem at kombinere med det service, du måske allerede har. Brug en tesi eller teposer, hvis du drikker løs te.</p>
HTML,
			'good'    => [ 'Dig, der drikker te hver dag', 'Dig, der vil kunne vaske kanden i maskinen' ],
			'less'    => [ 'Dig, der vil have en indbygget presse til løse teblade' ],
		],
		[
			'ean'     => '0699965181154',
			'price'   => 429,
			'name'    => 'Bodum Columbia tekande 1,5 liter',
			'role'    => 'Bedst til selskabet',
			'reviews' => [],
			'verdict' => 'Stor enkeltvægget tekande i krom, der rummer 1,5 liter.',
			'why'     => <<<'HTML'
<p>Bodum Columbia er til dig, der laver te til flere. Kanden har plads til 1,5 liter, så du kan servere til en hel familie eller til gæsterne ved bordet. Brugen er enkel: hæld te og varmt vand i kanden, rør rundt, sæt låget på, og lad teen trække.</p>
<p>Designet er stilrent i krom, og kanden er enkeltvægget. Det betyder, at den ikke holder varmen lige så længe som en dobbeltvægget kande, så den passer bedst, når teen drikkes inden for en rimelig tid.</p>
HTML,
			'good'    => [ 'Familien og gæsterne', 'Dig, der vil have en stor kande' ],
			'less'    => [ 'Dig, der vil have en lille kande til én person' ],
		],
		[
			'ean'     => '5709846025103',
			'price'   => 549,
			'name'    => 'Stelton Theo tekande 1,25 liter',
			'role'    => 'Bedst til designet',
			'reviews' => [],
			'verdict' => 'Tekande i sand fra Stelton med råt udtryk og håndtag i bambus.',
			'why'     => <<<'HTML'
<p>Stelton Theo kommer fra en te-serie, der kombinerer skandinavisk design og japansk te-kultur. Kanden har et råt, naturligt ydre og et elegant håndtag i bæredygtig, asiatisk bambus, som giver et flot finish.</p>
<p>Den rummer 1,25 liter, så den passer til en lille gruppe eller til en hel eftermiddag, hvor du skænker flere gange. Kanden er et pænt syn på spisebordet og i køkkenet – og et godt gavevalg til en, der elsker te.</p>
HTML,
			'good'    => [ 'Dig, der går op i udseende', 'Gaven til tedrikkeren' ],
			'less'    => [ 'Dig, der leder efter den billigste kande' ],
		],
		[
			'ean'     => '7332481078920',
			'price'   => 202,
			'name'    => 'Ernst tekande i glas 18 cm',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Prisvenlig tekande i glas, der er lige så fin til hverdagen som til brunchen.',
			'why'     => <<<'HTML'
<p>Ernst-tekanden i glas har et stilfuldt og praktisk design, der gør det til en fornøjelse at servere te. Den er lavet til en stille kop til morgenmaden, men ser også pæn ud på bordet til brunch eller et lille teselskab med vennerne.</p>
<p>Glas gør det let at se, hvor langt teen er kommet, og det optager hverken lugt eller smag fra tidligere kopper. Det er et godt valg, hvis du vil have en pæn kande, uden at bruge en stor del af budgettet.</p>
HTML,
			'good'    => [ 'Dit første skridt ind i løs te', 'Dig, der vil have en pæn kande til en lav pris' ],
			'less'    => [ 'Dig, der vil holde teen varm i længere tid' ],
		],
		[
			'ean'     => '3272346500231',
			'price'   => 1169,
			'name'    => 'Staub tekande i sort',
			'role'    => 'Bedst til at holde varmen',
			'reviews' => [],
			'verdict' => 'Minimalistisk tekande i emaljeret støbejern, der holder godt på varmen.',
			'why'     => <<<'HTML'
<p>Staub-kanden er elegant og minimalistisk og lavet af emaljeret støbejern. Materialet holder godt på varmen, så teen holder sig varm, mens du skænker flere gange. Kanden kan også bruges til at koge vand og trække te i.</p>
<p>Du kan desuden bruge den til andre ting, for eksempel til at servere suppe. Det er den dyreste kande i guiden, men også den, der er bygget i det mest robuste materiale – til dig, der gerne vil have en kande, der skal bruges i mange år.</p>
HTML,
			'good'    => [ 'Dig, der drikker te langsomt', 'Dig, der vil have kvalitet, der holder' ],
			'less'    => [ 'Dig, der leder efter en let kande' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige tekande</h2>
<p>En tekande skal passe til den måde, du drikker te på. Drikker du løse blade eller teposer? Er du alene eller flere? Og skal kanden primært stå på bordet eller holde teen varm?</p>
<h3>Materiale</h3>
<p>Glas er flot og neutralt: du kan se teen trække, og materialet optager ikke smag. Stentøj og porcelæn er klassiske og holder bedre på varmen end tyndt glas. Rustfrit stål er robust og praktisk. Emaljeret støbejern holder længst på varmen, men er tungere og dyrere.</p>
<h3>Filter eller si</h3>
<p>Drikker du løs te, skal kanden have et filter, en si eller en presse, så du kan fjerne bladene, når teen er trukket færdig. Kanden skal give bladene plads til at folde sig ud, så teen får fuld smag. Teposer kan lægges direkte i alle kander.</p>
<h3>Størrelse</h3>
<p>En kande på 0,5 liter passer til en eller to kopper. En kande på 1 liter rækker til to-tre store krus, mens 1,5 liter er bedst til selskaber. Husk, at kanden skal fyldes med vand til bladene, så vælg lidt større, end du tror.</p>
<h3>Hældning og låg</h3>
<p>En god tud hælder uden at dryppe, og låget skal sidde fast, så det ikke falder af, når du skænker. Et låg i samme materiale holder desuden på varmen, mens teen trækker.</p>
<h3>Rengøring</h3>
<p>Glas og porcelæn kan ofte tåle opvaskemaskine, men tjek altid producentens anvisning. Emaljeret støbejern vaskes bedst i hånden. Tøm kanden efter brug, så tebelægninger ikke sætter sig.</p>
<p>Brygger du også kaffe? Så se vores guide til <a href="/bedste-stempelkande/">stempelkande</a>, og find flere kander, kedler og meget andet under <a href="/kaffe-drikke/">kaffe og drikke</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvilken tekande er bedst til løse teblade?', 'En tekande med filter, si eller presse er bedst, fordi du kan fjerne bladene, når teen er færdig. Glaskander med presse er nemme at bruge og giver god plads til bladene.' ],
		[ 'Hvad er en god størrelse på en tekande?', '1 liter rækker til to-tre store krus og er den mest brugbare størrelse til hverdagen. Vælg 1,5 liter til selskaber og 0,5 liter til en person.' ],
		[ 'Hvad er bedst: glas, stentøj eller støbejern?', 'Glas viser teen og optager ikke smag, stentøj og porcelæn holder bedre på varmen, og emaljeret støbejern holder varmen længst. Vælg ud fra, hvordan du drikker te.' ],
		[ 'Kan jeg bruge en tekande til kaffe?', 'Ja, mange tekander kan også bruges til at servere kaffe eller andre varme drikke. Glas og stål optager ikke smag, men skyl kanden godt, hvis du skifter mellem te og kaffe.' ],
		[ 'Hvordan holder jeg teen varm?', 'Vælg en kande i et materiale, der holder på varmen, som støbejern eller tykt stentøj, og brug låg. En tevarmer eller en tekåbe kan også hjælpe.' ],
		[ 'Hvor længe skal te trække?', 'Det afhænger af teen. Sort te trækker typisk kortere end urtete, og grøn te kræver ofte lavere vandtemperatur. Følg anbefalingen på pakken.' ],
		[ 'Skal jeg vaske tekanden i opvaskemaskine?', 'Det afhænger af materialet. Mange glas- og porcelænskander kan tåle det, men støbejern og kander med dekorationer vaskes bedst i hånden.' ],
		[ 'Hvordan får jeg tebelægninger af tekanden?', 'Skyl kanden efter brug og lad den tørre. Er der belægninger, kan en blanding af varmt vand og natron hjælpe, inden du skyller grundigt.' ],
		[ 'Kan en tekande stå på komfuret?', 'Kun hvis producenten skriver det. Kander i emaljeret støbejern eller rustfrit stål kan ofte bruges til at koge vand, men tjek altid vejledningen.' ],
		[ 'Hvad er forskellen på en tekande og en stempelkande?', 'En stempelkande har en presse, der skubber kaffe- eller teblade til bunden. Nogle tekander har samme system, mens andre bruger et filter eller en si.' ],
	],
];
