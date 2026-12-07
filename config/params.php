<?php

declare(strict_types=1);

use Klsoft\Yii3CmsSiteBootstrap5\Presentation;
use Klsoft\Yii3CmsSiteBootstrap5\Presentation\NotFound\NotFoundHandler;
use Klsoft\Yii3CmsSiteBootstrap5\Presentation\Shared\Layout\Main\MainAsset;
use Yiisoft\Definitions\Reference;
use Yiisoft\Router\Group;
use Yiisoft\Router\Route;

return [
    'klsoft/yii3-cms' => [
        'routes' => [
            Group::create()
                ->routes(
                    Route::get('/[{slug}]')
                        ->action(Presentation\Main\Action::class)
                        ->name('main'),
                    Route::get('/{slug}/{postSlug}')
                        ->action(Presentation\Main\Action::class)
                        ->name('main-post-category'),
                ),
        ],
        'fallbackHandler' => Reference::to(NotFoundHandler::class),
        'layout' => '@vendor/klsoft/yii3-cms-site-bootstrap5/src/Presentation/Shared/Layout/Main/layout.php',
        'assetClassName' => MainAsset::class,
        'homePageSlug' => 'home-page',
        'notFoundSlug' => 'not-found',
        'messagesPath' => __DIR__ . '/../src/Data/Messages',
    ],
];
