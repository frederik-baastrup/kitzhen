<?php
/**
 * Ny købsguide (30. nov. 2026) ud fra søgeordet "kasserolle". Fakta om produkterne kommer kun fra butikkernes produktdata.
 * Ingen påstand om egen afprøvning.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-kasserolle',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'kasserolle',
	'title'    => 'Kasserolle: Vores bud på de 5 bedste kasseroller',
	'excerpt'  => 'Den rigtige kasserolle klarer sovs, grød, suppe og kogte kartofler uden at brænde på. Her er vores bud på de 5 bedste kasseroller fra de butikker, vi samarbejder med – fra det lille budget til fem lags stål.',
	'more_cat' => 'kasserolle',
	'intro'    => <<<'HTML'
<p>Kasserollen er den gryde, der står på komfuret flest gange om ugen. Den smelter smør, koger æg, laver bearnaisen, varmer suppen og står for risengrøden søndag aften. Fordi den bruges så ofte, mærker du hurtigt forskellen på en god og en middelmådig: Brænder sovsen på i bunden? Bliver håndtaget varmt? Kan du hælde uden at spilde?</p>
<p>Her er vores bud på de 5 bedste kasseroller lige nu. Vi har spredt valgene over prisklasser og typer: en billig og rummelig hverdagskasserolle, en kasserolle med lagdelt bund og hældetud, en dansk flerlagskasserolle, en kasserolle med keramisk belægning uden tilsat PFAS og en kasserolle i fem lag til dig, der vil have det bedste i køkkenet. Nederst finder du en købsguide til størrelse, bund, materiale og belægning.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '6410416352077',
			'price'   => 249,
			'name'    => 'Maku Ease kasserolle med låg 1,4 liter/16 cm',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Kasserolle i rustfrit stål med lagdelt bund på 5 mm, låg og hældetud – en velgennemtænkt hverdagskasserolle.',
			'why'     => <<<'HTML'
<p>Maku Ease er vores favorit til de fleste køkkener, fordi den får de små ting rigtigt. Kasserollen er i rustfrit stål og har en lagdelt bund på 5 millimeter, som skal sikre en jævn opvarmning. Det er netop det, du har brug for, når du laver sovs, grød eller smelter chokolade og ikke vil stå og skrabe i bunden.</p>
<p>Med 1,4 liter og en diameter på 16 cm er den lige stor nok til sovs til to-fire personer, en portion suppe eller en håndfuld kartofler. Låget følger med, og hældetuden gør det nemt at hælde fra gryden uden at dryppe ned ad siden. Det er en kasserolle, du hurtigt holder op med at tænke over – og det er et godt tegn.</p>
HTML,
			'good'    => [ 'Sovs, grød og suppe til en lille husstand', 'Dig, der vil have en gennemført hverdagskasserolle til en fornuftig pris', 'Singler og par' ],
			'less'    => [ 'Store portioner til hele familien', 'Dig, der leder efter en kasserolle i støbejern' ],
		],
		[
			'ean'     => '5722000391814',
			'price'   => 170,
			'name'    => 'Funktion Kasserolle 1,8 liter, sort',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Rummelig kasserolle på 1,8 liter med næsten lodrette sider – meget gryde for pengene.',
			'why'     => <<<'HTML'
<p>Funktion-kasserollen er til dig, der skal have en ny kasserolle uden at bruge mange penge. Den har næsten lodrette sider, og det giver mere rum, end formatet antyder: 1,8 liter på en kompakt flade, så den ikke tager hele kogezonen.</p>
<p>Størrelsen er god til hurtige sovse, varme af en portion suppe til frokost og kogning af grøntsager eller æg. Den er også oplagt som ekstra kasserolle, når du laver mad til flere og mangler en gryde til tilbehøret – eller som første kasserolle, når du flytter hjemmefra.</p>
HTML,
			'good'    => [ 'Dit første eller dit ekstra sæt køkkengrej', 'Hurtige sovse og lidt suppe', 'Dig, der vil holde budgettet nede' ],
			'less'    => [ 'Dig, der vil have en kasserolle til mange års daglig brug i topkvalitet' ],
		],
		[
			'ean'     => '5706631005746',
			'price'   => 649,
			'name'    => 'Eva Trio Kasserolle 1,8 liter Multi',
			'role'    => 'Bedst flerlagskonstruktion',
			'reviews' => [],
			'verdict' => 'Kasserolle fra danske Eva Trio med 3-lags konstruktion: rustfrit stål med kerne af aluminium.',
			'why'     => <<<'HTML'
<p>Eva Trio er et dansk mærke, og Multi-serien er bygget op i tre lag: rustfrit stål med en kerne af aluminium. Aluminium leder varme godt, mens stålet gør kasserollen robust og let at holde ren. Resultatet er en kasserolle, der varmer jævnt og ikke så let får varme pletter i bunden.</p>
<p>Størrelsen på 1,8 liter er velegnet til sovs og til at koge en mindre mængde kartofler. Det er en kasserolle til dig, der vil have noget mere solidt end de billigste modeller, men ikke nødvendigvis vil betale for de dyreste mærker.</p>
HTML,
			'good'    => [ 'Dig, der vil have en solid kasserolle fra et dansk mærke', 'Sovs, kartofler og dagligt brug', 'Dem, der vil undgå varme pletter i bunden' ],
			'less'    => [ 'Dig, der leder efter en rigtig billig gryde', 'Store husstande' ],
		],
		[
			'ean'     => '6419287881167',
			'price'   => 359,
			'name'    => 'Heirol Cerasafe Triply Kasserolle med låg 1,7 liter',
			'role'    => 'Bedst uden tilsat PFAS',
			'reviews' => [],
			'verdict' => 'Kasserolle med lysegrå keramisk belægning uden tilsat PFAS og triply-opbygning – med låg.',
			'why'     => <<<'HTML'
<p>Mange vælger i dag en belægning uden tilsat PFAS, og her er Heirol Cerasafe et oplagt valg. Kasserollen har en lysgrå keramisk belægning, som er fri for tilsat PFAS, og som gør opvasken lettere, fordi mad ikke hænger så let fast.</p>
<p>Kasserollen er en del af Triply-serien og leveres med låg. Den findes i flere størrelser, og versionen på 1,7 liter er en god mellemstørrelse til sovs, grød og gryderetter til en lille familie. En belægning kræver lidt mere omtanke end ren stål: undgå skarpe redskaber og skrub, så holder belægningen længere.</p>
HTML,
			'good'    => [ 'Dig, der vil undgå PFAS i køkkenet', 'Grød, æg og mælkeretter, der ellers brænder på', 'Let opvask' ],
			'less'    => [ 'Dig, der bruger metalredskaber og skrubber hver dag' ],
		],
		[
			'ean'     => '5412191974162',
			'price'   => 881,
			'name'    => 'Demeyere Black 5 kasserolle 1,5 liter / 16 cm',
			'role'    => 'Til den kræsne',
			'reviews' => [],
			'verdict' => 'Fem lags kasserolle fra Demeyere i rustfrit stål med ildfast keramisk yderside, varmebestandig op til 400 °C.',
			'why'     => <<<'HTML'
<p>Demeyere Black 5 er til dig, der kan lide, at køkkengrejet er en investering. Kasserollen er i rustfrit stål og konstrueret i fem lag, hvilket giver en meget jævn varmefordeling. Ydersiden har en ildfast keramisk belægning, der er varmebestandig op til 400 °C.</p>
<p>Størrelsen på 1,5 liter og 16 cm er klassisk til sovs, smeltet smør, kogte æg og grød. Det er en kasserolle, der skal bruges dagligt i mange år, og som skal klare en travl hverdag uden at blive til et vedligeholdelsesprojekt.</p>
HTML,
			'good'    => [ 'Dig, der vil have en kasserolle til mange års brug', 'Sovs og grød, der kræver stabil varme', 'Madelskere, der kan se forskel' ],
			'less'    => [ 'Dig med et stramt budget', 'Store portioner' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en kasserolle</h2>
<p>En kasserolle ser enkel ud: en lille gryde med et langt skaft. Men små forskelle i størrelse, bund og belægning afgør, hvor godt den fungerer i hverdagen. Her er det, du skal kigge efter.</p>
<h3>Størrelse: 1,5 til 2 liter dækker de fleste behov</h3>
<p>En kasserolle på 1,5–2 liter og 16–18 cm i diameter er den mest brugte størrelse. Den er stor nok til sovs, grød og kogte kartofler til to-fire personer, men lille nok til, at du kan røre rundt uden at spilde. Skal du ofte koge til flere, så vælg 2–3 liter. Mange køkkener har glæde af to kasseroller i forskellige størrelser: en lille til sovs og smør og en større til grød og tilbehør. Har du brug for en gryde med højere kant til supper, så se vores guide til <a href="/bedste-tykbundet-gryde/">tykbundet gryde</a>.</p>
<h3>Bunden gør forskellen</h3>
<p>Kasserollen bruges ofte til ting, der brænder let på: sovs, mælk, grød og chokolade. Derfor er bunden vigtigere end noget andet. En tyk, lagdelt bund med aluminium eller kobber i midten leder varmen hurtigt og jævnt ud i hele bunden. En helt tynd bund giver varme pletter, og så brænder maden på midt i gryden. Kig efter en beskrivelse, der nævner flere lag eller en sandwichbund, og husk at bunden helst skal være plan, så den ligger helt ind til kogepladen.</p>
<h3>Rustfrit stål, aluminium eller belægning</h3>
<p>Rustfrit stål er det mest holdbare valg. Det tåler metalredskaber, kan skures og holder i mange år. Aluminium er let og leder varme godt, men skal normalt have en belægning eller anodisering. Kasseroller med belægning er lette at rengøre og gode til æg og mælkeretter, men de kræver mere skånsomhed med skarpe redskaber og stærk varme. Vil du gerne have en belægning uden tilsat PFAS, så kig efter keramiske belægninger – men vær opmærksom på, at de også slides med tiden.</p>
<h3>Induktion og komfurtype</h3>
<p>Har du induktion, skal bunden være magnetisk. Tjek altid, at beskrivelsen nævner induktion, før du bestiller. Står der "alle komfurtyper" eller "alle varmekilder", kan kasserollen som regel bruges på både gas, keramisk og induktion. Skal den i ovnen, så læs, hvilken temperatur både gryden og håndtaget tåler.</p>
<h3>Låg, hældetud og håndtag</h3>
<p>Et låg er rart til at holde varmen og få vand til at koge hurtigere. En hældetud gør det nemt at hælde sovs og mælk fra uden at spilde. Håndtaget skal sidde godt fast og ligge behageligt i hånden – og helst ikke blive for varmt. Er skaftet meget langt og tungt, kan en tom kasserolle tippe på små kogezoner.</p>
<h3>Pleje af kasserollen</h3>
<p>Lad kasserollen køle lidt af, før du skyller den, så bunden ikke slår sig. Er der brændt mad i bunden af en stålkasserolle, kan du koge lidt vand med en skefuld sodavand i gryden og lade den stå, til resterne slipper. Brug træ- eller silikoneredskaber i kasseroller med belægning. Se alle <a href="/gryder-pander/kasserolle/">kasseroller</a> med aktuelle priser, eller læs vores guide til <a href="/bedste-grydesaet/">grydesæt</a>, hvis du skal udstyre hele køkkenet på én gang.</p>
HTML,
	'faq'      => [
		[ 'Hvad er forskellen på en kasserolle og en gryde?', 'En kasserolle er en mindre gryde med langt skaft og som regel lav til middelhøj kant. En gryde er større, har to små håndtag og bruges til store mængder. Kasserollen bruges mest til sovs, grød og mindre retter.' ],
		[ 'Hvor stor skal en kasserolle være?', 'De fleste har glæde af en kasserolle på 1,5–2 liter. Den passer til sovs, grød og kartofler til to-fire personer. Skal du koge til flere, vælg 2–3 liter.' ],
		[ 'Hvilket materiale er bedst til en kasserolle?', 'Rustfrit stål med en lagdelt bund er det mest holdbare og alsidige valg. Aluminium med belægning er let og nem at rengøre, men kræver mere skånsomhed.' ],
		[ 'Kan man bruge en kasserolle på induktion?', 'Ja, hvis bunden er magnetisk. Tjek, at beskrivelsen nævner induktion eller alle komfurtyper, før du køber.' ],
		[ 'Hvorfor brænder min sovs på i kasserollen?', 'Som regel er bunden for tynd, eller varmen er for høj. En kasserolle med lagdelt bund og lidt lavere varme hjælper på begge dele, og husk at røre jævnligt.' ],
		[ 'Er en kasserolle med keramisk belægning sund?', 'Keramiske belægninger er ofte uden tilsat PFAS, hvilket mange foretrækker. Brug skånsomme redskaber og undgå meget høj varme, så belægningen holder længst muligt.' ],
		[ 'Kan en kasserolle komme i ovnen?', 'Det afhænger af modellen. Læs, hvilken temperatur både gryde, låg og håndtag tåler, før du sætter den i ovnen. Plasthåndtag tåler sjældent særlig høj varme.' ],
		[ 'Kan en kasserolle tåle opvaskemaskine?', 'Mange stålkasseroller kan, men læs beskrivelsen. Kasseroller med belægning holder længere, hvis du vasker dem op i hånden.' ],
		[ 'Hvordan rengør jeg en kasserolle, hvor maden er brændt på?', 'Fyld gryden med vand og lidt opvaskemiddel, bring det i kog og lad det stå, til resterne slipper. Brug ikke skuresvamp på en belægning.' ],
		[ 'Skal en kasserolle have låg?', 'Det er en fordel, men ikke et krav. Et låg holder varmen og får vand til at koge hurtigere, og det er rart til grød, ris og kogte kartofler.' ],
	],
];
