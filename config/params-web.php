<?php

declare(strict_types=1);

use Klsoft\Yii3CmsSiteBootstrap5\Domain\Site\SiteManagerInterface;
use Yiisoft\Definitions\Reference;
use Yiisoft\Yii\DataView\ListView\ListView;

return [
    'yiisoft/view' => [
        'parameters' => [
            'listView' =>  Reference::to(ListView::class),
            'siteManager' => Reference::to(SiteManagerInterface::class),
        ],
    ],
];
