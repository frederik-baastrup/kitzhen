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
		[ 'Hvad er en god julegave til en, der elsker at lave mad?', 'Gode bud er en skarp kniv, en kaffekværn, et stegetermometer eller en støbejernsgryde – ting, der bliver brugt ofte. Har modtageren meget i forvejen, er forbrugsvenlige og pæne ting til bordet et sikkert valg.' ],
		[ 'Kan jeg nå at få gaven inden jul?', 'Det afhænger af butikken. Leveringstiden står ved hvert produkt, og butikkernes sidste bestillingsdato før jul står på deres egne sider. Bestil i god tid, hvis du er i tvivl.' ],
	],
];
