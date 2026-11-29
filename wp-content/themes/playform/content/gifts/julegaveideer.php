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
		[ 'h' => 'Julegaver under 200 kr', 'text' => '<p>Små gaver, der bliver brugt hver dag: redskaber, termometre og andet godt til køkkenskuffen.</p>', 'kategori' => 'knive-redskaber', 'min' => 50, 'max' => 200, 'antal' => 4 ],
		[ 'h' => 'Til kaffeelskeren', 'text' => '<p>Kaffe er en sikker julegave. Vælg mellem kværne, mokkakander, stempelkander og meget mere.</p>', 'kategori' => 'kaffe-drikke', 'min' => 150, 'max' => 1500, 'antal' => 4 ],
		[ 'h' => 'En god kniv', 'text' => '<p>En skarp kokkekniv er en gave, man husker – og bruger i mange år.</p>', 'kategori' => 'kokkekniv,santoku-kniv,japansk-kniv', 'min' => 300, 'max' => 2000, 'antal' => 4 ],
		[ 'h' => 'Til grillmesteren', 'text' => '<p>Grej til grillen er en gave, der minder om sommer midt i december.</p>', 'kategori' => 'grill', 'min' => 150, 'max' => 3000, 'antal' => 4 ],
		[ 'h' => 'Den store julegave', 'text' => '<p>Skal det være noget særligt? Køkkenmaskiner og apparater, der løfter hverdagen.</p>', 'kategori' => 'koekkenmaskiner', 'min' => 1500, 'max' => 10000, 'antal' => 4 ],
	],
	'seo'         => '',
	'faq'         => [
		[ 'Hvad er en god julegave til en, der elsker at lave mad?', 'Gode bud er en skarp kniv, en kaffekværn, et stegetermometer eller en støbejernsgryde – ting, der bliver brugt ofte. Har modtageren meget i forvejen, er forbrugsvenlige og pæne ting til bordet et sikkert valg.' ],
		[ 'Kan jeg nå at få gaven inden jul?', 'Det afhænger af butikken. Leveringstiden står ved hvert produkt, og de fleste butikker oplyser deres sidste bestillingsdato før jul på deres egen side. Bestil i god tid, hvis du er i tvivl.' ],
	],
];
