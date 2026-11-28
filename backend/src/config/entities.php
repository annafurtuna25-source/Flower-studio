
<?php

$entities = [

    // 1. Utilizatori
    'utilizatori' => [
        'table' => 'users',
        'primary' => 'id_utilizator',
        'fields' => [
            'nume', 'prenume', 'email',
            'telefon', 'adresa'
        ],
        'hidden' => ['parola_hash']
    ],

    // 2. Categorii
    'categorii' => [
        'table' => 'categories',
        'primary' => 'id_categorie',
        'fields' => [
            'denumire', 'descriere',
            'imagine', 'activa'
        ]
    ],

    // 3. Furnizori
    'furnizori' => [
        'table' => 'suppliers',
        'primary' => 'id_furnizor',
        'fields' => [
            'denumire', 'persoana_contact',
            'telefon', 'email', 'adresa', 'activ'
        ]
    ],

    // 4. Flori
    'flori' => [
        'table' => 'flowers',
        'primary' => 'id_floare',
        'fields' => [
            'id_furnizor', 'denumire', 'culoare',
            'pret_fir', 'stoc', 'stoc_minim',
            'imagine', 'descriere', 'sezon', 'activa'
        ]
    ],

    // 5. Ambalaje
    'ambalaje' => [
        'table' => 'wrappings',
        'primary' => 'id_ambalaj',
        'fields' => [
            'denumire', 'material', 'culoare',
            'cod_culoare', 'pret', 'stoc',
            'imagine', 'activ'
        ]
    ],

    // 6. Panglici
    'panglici' => [
        'table' => 'ribbons',
        'primary' => 'id_panglica',
        'fields' => [
            'denumire', 'material', 'culoare',
            'cod_culoare', 'pret', 'stoc',
            'imagine', 'activa'
        ]
    ],

    // 7. Accesorii
    'accesorii' => [
        'table' => 'accessories',
        'primary' => 'id_accesoriu',
        'fields' => [
            'denumire', 'tip', 'descriere',
            'pret', 'stoc', 'imagine', 'activ'
        ]
    ],

    // 8. Produse
    'produse' => [
        'table' => 'products',
        'primary' => 'id_produs',
        'fields' => [
            'id_categorie', 'id_ambalaj',
            'id_panglica', 'denumire',
            'descriere', 'pret_lei', 'imagine',
            'culoare', 'ocazie', 'stoc',
            'recomandat', 'activ'
        ]
    ],

    // 9. Componente produse
    'componente-produse' => [
        'table' => 'product_components',
        'primary' => 'id_componenta',
        'fields' => [
            'id_produs', 'id_floare', 'cantitate'
        ]
    ],

    // 10. Buchete personalizate
    'buchete-personalizate' => [
        'table' => 'custom_bouquets',
        'primary' => 'id_buchet',
        'fields' => [
            'id_utilizator', 'id_ambalaj',
            'id_panglica', 'denumire', 'stil',
            'pret_ambalaj', 'pret_panglica',
            'pret_manopera', 'pret_total',
            'mesaj_felicitare',
            'instructiuni_speciale',
            'imagine_previzualizare', 'statut'
        ]
    ],

    // 11. Componente buchete
    'componente-buchete' => [
        'table' => 'bouquet_components',
        'primary' => 'id_componenta',
        'fields' => [
            'id_buchet', 'id_floare',
            'cantitate', 'pret_unitar'
        ]
    ],

    // 12. Accesorii buchete
    'accesorii-buchete' => [
        'table' => 'bouquet_accessories',
        'primary' => 'id_buchet_accesoriu',
        'fields' => [
            'id_buchet', 'id_accesoriu',
            'cantitate', 'pret_unitar'
        ]
    ],

    // 13. Cosuri
    'cosuri' => [
        'table' => 'carts',
        'primary' => 'id_cos',
        'fields' => [
            'id_utilizator', 'statut'
        ]
    ],

    // 14. Articole cos
    'articole-cos' => [
        'table' => 'cart_items',
        'primary' => 'id_articol_cos',
        'fields' => [
            'id_cos', 'id_produs',
            'id_buchet', 'cantitate', 'pret_unitar'
        ]
    ],

    // 15. Comenzi
    'comenzi' => [
        'table' => 'orders',
        'primary' => 'id_comanda',
        'fields' => [
            'id_utilizator', 'subtotal',
            'cost_livrare', 'reducere',
            'pret_total', 'metoda_plata',
            'statut_plata', 'statut_comanda',
            'observatii'
        ]
    ],

    // 16. Articole comenzi
    'articole-comenzi' => [
        'table' => 'order_items',
        'primary' => 'id_articol_comanda',
        'fields' => [
            'id_comanda', 'id_produs',
            'id_buchet', 'denumire_articol',
            'cantitate', 'pret_unitar', 'subtotal'
        ]
    ],

    // 17. Livrari
    'livrari' => [
        'table' => 'deliveries',
        'primary' => 'id_livrare',
        'fields' => [
            'id_comanda', 'nume_destinatar',
            'telefon_destinatar', 'localitate',
            'adresa_livrare', 'data_livrare',
            'ora_inceput', 'ora_sfarsit',
            'instructiuni_livrare',
            'statut_livrare',
            'data_livrare_efectiva'
        ]
    ],

    // 18. Favorite
    'favorite' => [
        'table' => 'favorites',
        'primary' => 'id_favorit',
        'fields' => [
            'id_utilizator', 'id_produs'
        ]
    ],

    // 19. Recenzii
    'recenzii' => [
        'table' => 'reviews',
        'primary' => 'id_recenzie',
        'fields' => [
            'id_utilizator', 'id_produs',
            'evaluare', 'comentariu', 'aprobata'
        ]
    ],

    // 20. Miscari de stoc
    'miscari-stoc' => [
        'table' => 'stock_movements',
        'primary' => 'id_miscare',
        'fields' => [
            'id_floare', 'id_ambalaj',
            'id_panglica', 'id_accesoriu',
            'id_produs', 'id_furnizor',
            'id_comanda', 'tip_miscare',
            'cantitate', 'motiv'
        ]
    ],

    // 21. Promotii
    'promotii' => [
        'table' => 'promotions',
        'primary' => 'id_promotie',
        'fields' => [
            'id_produs', 'denumire',
            'reducere_procent', 'data_inceput',
            'data_sfarsit', 'activa'
        ]
    ]

];
// Reguli generale de validare

foreach ($entities as $name => &$config) {

    $rules = [];

    foreach ($config['fields'] as $field) {

        if (str_starts_with($field, 'id_')) {
            $rules[$field] = [
                'type' => 'integer',
                'min' => 1,
                'nullable' => true
            ];

        } elseif (in_array($field, [
            'pret', 'pret_lei', 'pret_fir',
            'pret_unitar', 'pret_total',
            'pret_ambalaj', 'pret_panglica',
            'pret_manopera', 'subtotal',
            'cost_livrare', 'reducere'
        ], true)) {

            $rules[$field] = [
                'type' => 'number',
                'min' => 0
            ];

        } elseif (in_array($field, [
            'stoc', 'stoc_minim'
        ], true)) {

            $rules[$field] = [
                'type' => 'integer',
                'min' => 0
            ];

        } elseif ($field === 'cantitate') {

            $rules[$field] = [
                'type' => 'integer',
                'min' => 1
            ];

        } elseif (in_array($field, [
            'activ', 'activa',
            'recomandat', 'aprobata'
        ], true)) {

            $rules[$field] = [
                'type' => 'boolean'
            ];

        } elseif ($field === 'email') {

            $rules[$field] = [
                'type' => 'email',
                'nullable' => true
            ];

        } elseif ($field === 'evaluare') {

            $rules[$field] = [
                'type' => 'integer',
                'min' => 1,
                'max' => 5
            ];

        } elseif ($field === 'reducere_procent') {

            $rules[$field] = [
                'type' => 'number',
                'min' => 0,
                'max' => 100
            ];

        } elseif (in_array($field, [
            'data_livrare',
            'data_inceput',
            'data_sfarsit'
        ], true)) {

            $rules[$field] = [
                'type' => 'date'
            ];

        } elseif (in_array($field, [
            'denumire', 'nume', 'prenume',
            'denumire_articol', 'nume_destinatar'
        ], true)) {

            $rules[$field] = [
                'type' => 'string',
                'min' => 2,
                'max' => 150
            ];

        } else {

            $rules[$field] = [
                'type' => 'string',
                'max' => 5000,
                'nullable' => true
            ];
        }
    }

    $config['rules'] = $rules;
}

unset($config);


// Campuri obligatorii pentru fiecare entitate

$requiredFields = [

    'utilizatori' => [
        'nume', 'prenume', 'email'
    ],

    'categorii' => [
        'denumire'
    ],

    'furnizori' => [
        'denumire'
    ],

    'flori' => [
        'denumire', 'culoare', 'pret_fir', 'stoc'
    ],

    'ambalaje' => [
        'denumire', 'material', 'culoare', 'pret', 'stoc'
    ],

    'panglici' => [
        'denumire', 'culoare', 'pret', 'stoc'
    ],

    'accesorii' => [
        'denumire', 'pret', 'stoc'
    ],

    'produse' => [
        'id_categorie', 'denumire', 'pret_lei', 'stoc'
    ],

    'componente-produse' => [
        'id_produs', 'id_floare', 'cantitate'
    ],

    'buchete-personalizate' => [
        'id_utilizator', 'denumire', 'pret_total'
    ],

    'componente-buchete' => [
        'id_buchet', 'id_floare',
        'cantitate', 'pret_unitar'
    ],

    'accesorii-buchete' => [
        'id_buchet', 'id_accesoriu',
        'cantitate', 'pret_unitar'
    ],

    'cosuri' => [
        'id_utilizator'
    ],

    'articole-cos' => [
        'id_cos', 'cantitate', 'pret_unitar'
    ],

    'comenzi' => [
        'id_utilizator', 'subtotal',
        'pret_total', 'metoda_plata'
    ],

    'articole-comenzi' => [
        'id_comanda', 'denumire_articol',
        'cantitate', 'pret_unitar', 'subtotal'
    ],

    'livrari' => [
        'id_comanda', 'nume_destinatar',
        'telefon_destinatar', 'localitate',
        'adresa_livrare', 'data_livrare'
    ],

    'favorite' => [
        'id_utilizator', 'id_produs'
    ],

    'recenzii' => [
        'id_utilizator', 'id_produs', 'evaluare'
    ],

    'miscari-stoc' => [
        'tip_miscare', 'cantitate'
    ],

    'promotii' => [
        'id_produs', 'denumire',
        'reducere_procent',
        'data_inceput', 'data_sfarsit'
    ]
];

foreach ($requiredFields as $entity => $fields) {
    foreach ($fields as $field) {
        $entities[$entity]['rules'][$field]['required'] = true;
        $entities[$entity]['rules'][$field]['nullable'] = false;
    }
}


// Reguli specifice produselor

$entities['produse']['rules']['pret_lei']['min'] = 0.01;

$entities['flori']['rules']['pret_fir']['min'] = 0.01;


// Returnarea configuratiei complete

return $entities;