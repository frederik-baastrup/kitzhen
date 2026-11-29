<?php
/** Oversigt: julegaveidéer til køkkenet (skabelon/eksempel – se inc/gifts.php). */
defined( 'ABSPATH' ) || exit;
return [
	'title'       => 'Julegaveidéer til køkkenet',
	'seo_title'   => 'Julegaveidéer {year} → {n} gaver til den madglade',
	'description' => 'Julegaveidéer til alle, der elsker at lave mad: knive, kaffeudstyr, grej til grillen og hyggelige ting til bordet – sorteret efter budget, med dagens priser.',
	'occasion'    => 'jul',
	'hub'         => true,
	'order'       => 0,
	'intro'       => '<p>Leder du efter en julegave til en, der elsker at stå i køkkenet? Her har vi samlet gaveidéer fra de butikker, vi samarbejder med – fra små ting til pakkekalenderen til den store gave under træet. Priserne opdateres hver dag, og alt, du ser, er på lager.</p>',
	'sections'    => [
		[ 'h' => 'Til kaffeelskeren', 'text' => '<p>Kaffe er en sikker julegave: en god kværn, en klassisk mokkakande fra Bialetti eller en Moccamaster, der holder i mange år.</p>', 'kategori' => 'kaffekvaern,mokkakande,stempelkande,espressomaskine', 'min' => 200, 'max' => 4000, 'brands' => [ 'Moccamaster', 'Bialetti', 'Wilfa', 'Hario', 'Sage', 'Bodum', 'Eva Solo', 'Stelton', 'Comandante', 'Timemore', 'Fellow', 'De\'Longhi', 'Graef' ] ],
		[ 'h' => 'En kniv, de bruger hver dag', 'text' => '<p>En skarp kokkekniv fra et godt mærke er en gave, man husker – og bruger i mange år.</p>', 'kategori' => 'kokkekniv,santoku-kniv,japansk-kniv,knivsaet,knivblok', 'min' => 300, 'max' => 3000, 'brands' => [ 'Global', 'Kai', 'Shun', 'Wüsthof', 'Zwilling', 'Victorinox', 'Scanpan', 'Kyocera', 'Miyabi', 'Tojiro', 'Satake' ] ],
		[ 'h' => 'Gryder og pander for livet', 'text' => '<p>Støbejern og gode pander bliver brugt hver eneste uge – og bliver kun bedre med tiden.</p>', 'kategori' => 'stoebejernsgryde,stoebejernspande,stegepande,kulstaalspande,gryde', 'min' => 300, 'max' => 3000, 'brands' => [ 'Le Creuset', 'Staub', 'Lodge', 'Skeppshult', 'Scanpan', 'De Buyer', 'Mauviel', 'Tefal', 'Fiskars' ] ],
		[ 'h' => 'Små gaver under 300 kr', 'text' => '<p>Til pakkeleg og som lille ekstra gave: termometre, peberkværne og andet godt, der bliver brugt.</p>', 'kategori' => 'stegetermometer,peberkvaern,koekkenvaegt,rivejern,knivsliber', 'min' => 99, 'max' => 300, 'brands' => [ 'Peugeot', 'Microplane', 'Thermapen', 'Meater', 'Eva Solo', 'Stelton', 'Global', 'Victorinox', 'Fiskars', 'Zassenhaus', 'Cole & Mason', 'Salter' ], 'only_brands' => false ],
		[ 'h' => 'Den store julegave', 'text' => '<p>Skal det være noget særligt? En røremaskine eller en espressomaskine løfter hverdagen i køkkenet.</p>', 'kategori' => 'roeremaskine,espressomaskine,foodprocessor', 'min' => 1500, 'max' => 12000, 'brands' => [ 'KitchenAid', 'Kenwood', 'Sage', 'Smeg', 'De\'Longhi', 'Bosch', 'Ankarsrum', 'Magimix', 'Rancilio', 'Lelit', 'Gaggia' ] ],
	],
	'seo'         => '',
	'faq'         => [
		[ 'Hvad er en god julegave til en, der elsker at lave mad?', 'En skarp kokkekniv, en god støbejernsgryde, en kaffekværn eller et stegetermometer er sikre valg, fordi de bliver brugt hver uge. Vælg noget, der løfter det, personen allerede laver – fx en kniv til den, der hakker meget, eller en mokkakande til den, der drikker espresso.' ],
		[ 'Hvad er en god julegave under 200 kr til en madglad?', 'Under 200 kr kan du finde stegetermometre, peberkværne, rivejern, køkkenvægte og knivslibere. De er små nok til pakkeleg eller en ekstra gave, men bliver brugt i hverdagen. Brug budgetknappen øverst på siden for kun at se gaver i det prisleje.' ],
		[ 'Hvad giver man en, der har alt i køkkenet?', 'Gå efter kvalitet frem for flere ting: en bedre udgave af noget, de bruger dagligt, fx en kniv fra et kendt mærke, en pande i kulstål eller støbejern eller en kaffekværn, der giver bedre kaffe. Ting, der slides, som knive og pander, er sjældent spildt.' ],
		[ 'Hvilken julegave skal jeg give en kaffeelsker?', 'Til kaffeelskeren er en kaffekværn ofte den gave, der gør størst forskel, fordi friskmalet kaffe smager mere. Andre gode bud er en mokkakande, en stempelkande, en pour over-tragt eller en mælkeskummer. Til den store gave kan en espressomaskine være drømmen.' ],
		[ 'Er en kokkekniv en god julegave?', 'Ja, en kokkekniv er en af de mest brugte ting i et køkken og holder i mange år, hvis den passes. Vælg en klassisk kokkekniv eller en santoku på 18–21 cm, og overvej at give en knivsliber eller et strygestål med.' ],
		[ 'Hvad er en god stor julegave til køkkenet?', 'Hvis budgettet er stort, er en røremaskine, en espressomaskine eller en foodprocessor gaver, der bruges i mange år. Tænk på, hvad modtageren laver mest: bagning peger mod en røremaskine, kaffe mod en espressomaskine og hverdagsmad mod en foodprocessor.' ],
		[ 'Hvad er en god julegave til en, der lige er flyttet hjemmefra?', 'Basisudstyr er altid velkomment: en god stegepande, en kokkekniv, et skærebræt og en gryde. Et grydesæt eller et knivsæt dækker meget på én gang, og det er gaver, der bliver brugt fra første dag i det nye køkken.' ],
		[ 'Hvad er en god værtindegave til julefrokosten?', 'En værtindegave må gerne være lille og pæn: en peberkværn, en karaffel, et par gode glas eller noget til kaffen. Hold den gerne under 200–300 kr, så den ikke bliver for stor i forhold til anledningen.' ],
		[ 'Kan jeg nå at få gaven inden jul?', 'Det afhænger af butikken. Leveringstiden står ved hvert produkt hos butikken, og butikkernes sidste bestillingsdato før jul står på deres egne sider. Bestil i god tid, hvis du er i tvivl – især i de sidste dage før jul.' ],
		[ 'Kan julegaven byttes efter jul?', 'Butikkernes regler for julebytte er forskellige. Mange giver forlænget bytteret på julegaver, men vilkårene står hos den enkelte butik. Bed om en byttebon eller gem ordrebekræftelsen, så modtageren kan bytte.' ],
		[ 'Hvordan finder I gaveidéerne?', 'Vi viser varer fra de butikker, vi samarbejder med, i de kategorier, der passer til gaven, og vælger kendte mærker og varer på lager med billede først. Priserne opdateres hver dag. Vi har ikke selv afprøvet produkterne.' ],
	],
];
