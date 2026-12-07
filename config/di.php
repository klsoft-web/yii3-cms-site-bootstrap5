<?php

declare(strict_types=1);

use Klsoft\Yii3CmsSiteBootstrap5\Data\Site\SiteRepositoryInterface;
use Klsoft\Yii3CmsSiteBootstrap5\Data\Site\SiteRepository;
use Klsoft\Yii3CmsSiteBootstrap5\Domain\Site\SiteManager;
use Klsoft\Yii3CmsSiteBootstrap5\Domain\Site\SiteManagerInterface;

return [
    SiteRepositoryInterface::class => [
        'class' => SiteRepository::class,
        '__construct()' => [
            'homePageSlug' => $params['klsoft/yii3-cms']['homePageSlug'],
            'notFoundSlug' => $params['klsoft/yii3-cms']['notFoundSlug'],
            'assetClassName' => $params['klsoft/yii3-cms']['assetClassName'],
        ],
    ],
    SiteManagerInterface::class => SiteManager::class,
];
