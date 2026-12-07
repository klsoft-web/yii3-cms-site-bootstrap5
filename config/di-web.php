<?php

declare(strict_types=1);

use Psr\Container\ContainerInterface;
use Yiisoft\Yii\DataView\ListView\ListView;
use Yiisoft\Yii\DataView\YiiRouter\UrlCreator;
use Yiisoft\Yii\DataView\YiiRouter\UrlParameterProvider;

return [
    ListView::class => static function (ContainerInterface $container) {
        return ListView::widget()
            ->urlParameterProvider($container->get(UrlParameterProvider::class))
            ->urlCreator($container->get(UrlCreator::class))
            ->summaryTemplate('');
    },
];
