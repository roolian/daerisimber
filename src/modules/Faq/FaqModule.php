<?php

namespace Theme\Modules\Faq;

use Daerisimber\Modules\BaseModule;
use Daerisimber\Services\CustomPostTypes;

class FaqModule extends BaseModule
{
    public static $post_type = 'question';
    public static $taxonomy = 'categorie_question';

    public function __construct()
    {
        $this->registerPostType(self::$post_type, CustomPostTypes::generateLabels([
            'auto_labels' => [
                'plural' => __('Questions', 'daerisimber'),
                'singular' => __('Question', 'daerisimber'),
                'gender' => 'f',
            ],
        ]), [
            'label' => __('Questions', 'daerisimber'),
            'taxonomies' => [self::$taxonomy],
            'has_archive' => true,
            'query_var' => true,
            'rewrite' => ['slug' => 'question'],
            'supports' => ['title', 'editor'],
            'menu_icon' => 'dashicons-info',
        ]);

        $this->registerTaxonomy(self::$taxonomy, [self::$post_type], CustomPostTypes::generateLabels([
            'auto_labels' => [
                'plural' => __('Categories de question', 'daerisimber'),
                'singular' => __('Categorie de question', 'daerisimber'),
                'gender' => 'f',
            ],
        ]), [
            'label' => __('Categorie de question', 'daerisimber'),
            'rewrite' => [
                'slug' => 'categorie_question',
                'with_front' => false,
            ],
            'show_in_menu' => true,
        ]);
    }
}
