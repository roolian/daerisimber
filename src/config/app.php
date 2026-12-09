<?php

return [
    'services' => [
        Daerisimber\Services\Site::class,
        Daerisimber\Services\DefaultViews::class,
        Daerisimber\Services\Twig::class,
        Daerisimber\Services\Assets::class,
        Daerisimber\Services\User::class,
        Daerisimber\Services\Cleanup::class,
        Daerisimber\Services\Customizer::class,
        Daerisimber\Services\CustomPostTypes::class,
        Daerisimber\Services\Plugins\ACF\ACFSetup::class,
    ],
    'modules' => [
        Theme\Modules\SiteModule::class,
        Theme\Modules\Faq\FaqModule::class,
        Theme\Modules\Icons\IconsModule::class,
        Theme\Modules\Testimony\TestimonyModule::class,
    ],
    'commands' => [
        Daerisimber\Console\ViewPublishCommand::class,
        Daerisimber\Console\CreateBlockCommand::class,
        Daerisimber\Console\CreateModuleCommand::class,
    ]
];
