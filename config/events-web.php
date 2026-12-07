<?php

declare(strict_types=1);

use Klsoft\Yii3CmsEntities\Data\Event\EntityChanged;
use Klsoft\Yii3CmsSiteBootstrap5\Domain\Site\SiteManagerInterface;

return [
    EntityChanged::class => [
        static fn(EntityChanged $event, SiteManagerInterface $siteManager) => $siteManager->entityChanged($event),
    ],
];
