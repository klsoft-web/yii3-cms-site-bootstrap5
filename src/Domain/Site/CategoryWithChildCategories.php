<?php

namespace Klsoft\Yii3CmsSiteBootstrap5\Domain\Site;

use Klsoft\Yii3CmsEntities\Data\Entities\Category;

final readonly class CategoryWithChildCategories
{
    /**
     * @param Category $category
     * @param array<Category> $childCategories
     */
    public function __construct(
        public Category $category,
        public array    $childCategories = []
    ) {}
}
