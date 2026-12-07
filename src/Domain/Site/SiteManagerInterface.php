<?php

namespace Klsoft\Yii3CmsSiteBootstrap5\Domain\Site;

use Klsoft\Yii3CmsEntities\Data\Entities\Category;
use Klsoft\Yii3CmsEntities\Data\Event\EntityChanged;
use Yiisoft\Data\Reader\ReadableDataInterface;

/** @api*/
interface SiteManagerInterface
{
    public function getHomePageSlug(): string;
    public function getNotFoundSlug(): string;
    public function getAssetClassName(): string;
    public function findEntityBySlug(?string $slugId): ?object;
    public function getTopNavItems(): array;
    public function getBottomNavs(): array;

    /**
     * @param array<Category> $categories
     * @return ReadableDataInterface
     */
    public function getDataReaderForCategories(array $categories): ReadableDataInterface;
    public function entityChanged(EntityChanged $entityChanged): void;
}
