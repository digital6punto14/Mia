<?php
// This file is generated. Do not modify it manually.
return array(
	'apertura' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'mia/apertura',
		'title' => 'Apertura con video',
		'category' => 'mia',
		'icon' => 'cover-image',
		'description' => 'La prima schermata: si entra dalla sagoma della casa, con foto, video e testi.',
		'textdomain' => 'mia-core',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			),
			'immagine' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'focale' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'video' => array(
				'type' => 'string',
				'default' => ''
			),
			'tratti' => array(
				'type' => 'string',
				'default' => ''
			),
			'fiducia' => array(
				'type' => 'string',
				'default' => 'Prima la fiducia.'
			),
			'casa' => array(
				'type' => 'string',
				'default' => 'Poi la casa.'
			),
			'audio' => array(
				'type' => 'string',
				'default' => 'Guarda con l’audio'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => false,
			'align' => array(
				'full'
			),
			'multiple' => false
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'mia-comune',
			'file:./style-index.css'
		),
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'attivita' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'mia/attivita',
		'title' => 'Attività',
		'category' => 'mia',
		'icon' => 'list-view',
		'description' => 'Voci che si aprono, con una foto per ognuna.',
		'textdomain' => 'mia-core',
		'allowedBlocks' => array(
			'mia/voce'
		),
		'attributes' => array(
			
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'file:./style-index.css'
		),
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'candidature' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'mia/candidature',
		'title' => 'Candidature dei volontari',
		'category' => 'mia',
		'icon' => 'groups',
		'description' => 'Testo e pulsante che cambiano quando le candidature sono aperte o chiuse.',
		'textdomain' => 'mia-core',
		'attributes' => array(
			'testoAperte' => array(
				'type' => 'string',
				'default' => 'Se sei interessato compila il form che trovi al seguente link e ti ricontatteremo al più presto per spiegarti come far parte di MIA ODV: ti aspettiamo!'
			),
			'pulsanteAperte' => array(
				'type' => 'string',
				'default' => 'Compila il questionario'
			),
			'testoChiuse' => array(
				'type' => 'string',
				'default' => 'Abbiamo momentaneamente sospeso la possibilità di inviare nuove candidature a socio volontario. Ti invitiamo a tornare a visitare il nostro sito prossimamente.'
			),
			'pulsanteChiuse' => array(
				'type' => 'string',
				'default' => 'Scopri di più'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'file:./style-index.css'
		),
		'render' => 'file:./render.php'
	),
	'cartello' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'mia/cartello',
		'title' => 'Cartello delle serate',
		'category' => 'mia',
		'icon' => 'megaphone',
		'description' => 'Il cartello di cartone con le uscite serali scritte in Impostazioni sito.',
		'textdomain' => 'mia-core',
		'attributes' => array(
			'punti' => array(
				'type' => 'boolean',
				'default' => true
			),
			'secondi' => array(
				'type' => 'number',
				'default' => 3.8
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'file:./style-index.css'
		),
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'dato' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'mia/dato',
		'title' => 'Dato da copiare',
		'category' => 'mia',
		'icon' => 'clipboard',
		'description' => 'IBAN o codice fiscale, con il pulsante per copiarlo.',
		'textdomain' => 'mia-core',
		'attributes' => array(
			'dato' => array(
				'type' => 'string',
				'default' => 'iban'
			),
			'testo' => array(
				'type' => 'string',
				'default' => ''
			),
			'cornice' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'__experimentalFontWeight' => true
			),
			'color' => array(
				'text' => true,
				'background' => false
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'mia-comune',
			'file:./style-index.css'
		),
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'donazione' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'mia/donazione',
		'title' => 'Dona con PayPal',
		'category' => 'mia',
		'icon' => 'money-alt',
		'description' => 'Il pulsante PayPal. Il codice sta in Impostazioni sito.',
		'textdomain' => 'mia-core',
		'attributes' => array(
			'testo' => array(
				'type' => 'string',
				'default' => 'Dona tramite PayPal'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'file:./style-index.css'
		),
		'render' => 'file:./render.php'
	),
	'forma' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'mia/forma',
		'title' => 'Forma',
		'category' => 'mia',
		'icon' => 'format-image',
		'description' => 'Una delle forme del rifugio: foto e frase.',
		'textdomain' => 'mia-core',
		'parent' => array(
			'mia/rifugio'
		),
		'attributes' => array(
			'testo' => array(
				'type' => 'string',
				'default' => ''
			),
			'immagine' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'focale' => array(
				'type' => 'object',
				'default' => array(
					
				)
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => false,
			'spacing' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'notizie' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'mia/notizie',
		'title' => 'Notizie',
		'category' => 'mia',
		'icon' => 'megaphone',
		'description' => 'Le ultime notizie con foto e testo, oppure tutte raggruppate per anno.',
		'textdomain' => 'mia-core',
		'attributes' => array(
			'formato' => array(
				'type' => 'string',
				'default' => 'righe'
			),
			'quante' => array(
				'type' => 'number',
				'default' => 6
			),
			'categoria' => array(
				'type' => 'number',
				'default' => 0
			),
			'parole' => array(
				'type' => 'number',
				'default' => 40
			),
			'eredita' => array(
				'type' => 'boolean',
				'default' => false
			),
			'vuoto' => array(
				'type' => 'string',
				'default' => 'Non ci sono ancora notizie.'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'file:./style-index.css'
		),
		'render' => 'file:./render.php'
	),
	'progetti' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'mia/progetti',
		'title' => 'Progetti',
		'category' => 'mia',
		'icon' => 'portfolio',
		'description' => 'Elenco dei progetti, a righe o a griglia. Testi e foto vengono dalle schede.',
		'textdomain' => 'mia-core',
		'attributes' => array(
			'formato' => array(
				'type' => 'string',
				'default' => 'righe'
			),
			'scelti' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'escludi' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'quanti' => array(
				'type' => 'number',
				'default' => 0
			),
			'parole' => array(
				'type' => 'number',
				'default' => 30
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'file:./style-index.css'
		),
		'render' => 'file:./render.php'
	),
	'rifugio' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'mia/rifugio',
		'title' => 'Rifugio che cambia forma',
		'category' => 'mia',
		'icon' => 'admin-home',
		'description' => 'Una foto a tutto schermo per ogni forma: cambiano con lo scorrimento.',
		'textdomain' => 'mia-core',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			),
			'navigazione' => array(
				'type' => 'string',
				'default' => 'nessuna'
			),
			'numero' => array(
				'type' => 'boolean',
				'default' => false
			),
			'etichettaTitolo' => array(
				'type' => 'string',
				'default' => ''
			),
			'etichettaTesto' => array(
				'type' => 'string',
				'default' => ''
			),
			'etichettaLink' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => false,
			'align' => array(
				'full'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'file:./style-index.css'
		),
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'skyline' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'mia/skyline',
		'title' => 'Milano di notte',
		'category' => 'mia',
		'icon' => 'building',
		'description' => 'Lo skyline con le finestre che si accendono.',
		'textdomain' => 'mia-core',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			),
			'accese' => array(
				'type' => 'number',
				'default' => 34
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'align' => array(
				'full'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'file:./style-index.css'
		),
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'sostenitori' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'mia/sostenitori',
		'title' => 'Sostenitori',
		'category' => 'mia',
		'icon' => 'heart',
		'description' => 'I loghi del menu Sostenitori, su cartellini bianchi.',
		'textdomain' => 'mia-core',
		'attributes' => array(
			'tipo' => array(
				'type' => 'number',
				'default' => 0
			),
			'soloHome' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'file:./style-index.css'
		),
		'render' => 'file:./render.php'
	),
	'voce' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'mia/voce',
		'title' => 'Voce',
		'category' => 'mia',
		'icon' => 'minus',
		'description' => 'Una delle Attività: titolo, testo e foto.',
		'textdomain' => 'mia-core',
		'parent' => array(
			'mia/attivita'
		),
		'attributes' => array(
			'titolo' => array(
				'type' => 'string',
				'default' => ''
			),
			'immagine' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'focale' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'aperta' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => false,
			'spacing' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	)
);
