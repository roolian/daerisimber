<?php

/**
 * Site post types and taxonomies.
 * Post types and taxonomies that belong to a feature are declared in their module
 * (see src/modules/Faq/FaqModule.php).
 */
return [
    'remove_block_editor' => [],
    'taxonomies' => [
        // 'categorie_projet' => [
        //     'label' => __('Catégorie de projet', 'daerisimber'),
        //     'auto_labels' => [
        //         "plural" => __('Catégories de projet', 'daerisimber'),
        //         "singular" => __('Catégorie de projet', 'daerisimber'),
        //         "gender" => 'f',
        //     ],
        //     'hierarchical' => true,
        //     'public' => true,
        //     'show_admin_column' => true,
        // ],
    ],
    'post_types' => [
        // 'projet' => [
        //     'label' => __('Projets', 'daerisimber'),
        //     'auto_labels' => [
        //         "plural" => __('Projets', 'daerisimber'),
        //         "singular" => __('Projet', 'daerisimber'),
        //         "gender" => 'm',
        //     ],
        //     'taxonomies' => ['categorie_projet'],
        //     'public' => true,
        //     'has_archive' => true,
        //     'supports' => ['title', 'editor'],
        //     'menu_icon' => 'dashicons-portfolio',
        // ],
    ],
];
