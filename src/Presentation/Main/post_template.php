<?php

declare(strict_types=1);

use Klsoft\Yii3CmsEntities\Data\Entities\Category;
use Klsoft\Yii3CmsEntities\Data\Entities\Meta;
use Klsoft\Yii3CmsEntities\Data\Entities\Post;
use Klsoft\Yii3CmsEntities\Data\Entities\Slug;
use Klsoft\Yii3CmsSiteBootstrap5\Data\Messages\App;
use Klsoft\Yii3CmsSiteBootstrap5\Domain\Site\CategoryWithChildCategories;
use Yiisoft\Html\Html;
use Yiisoft\View\WebView;
use Yiisoft\Translator\TranslatorInterface;

/**
 * @var WebView $this
 * @var Post $post
 * @var CategoryWithChildCategories|null $categoryWithChildCategories
 * @var bool $isHeaderDisplayed
 * @var TranslatorInterface $translator
 */

$this->setTitle($post->getName());
foreach ($post->getMetaItems() as $metaItem) {
    $this->registerMeta(['name' => $metaItem->getName(), 'content' => $metaItem->getContent()]);
}
$slug = $categoryWithChildCategories?->category->getSlug();
if ($categoryWithChildCategories !== null && $slug !== null): ?>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/"><?= $translator->translate(App::HOME) ?></a></li>
            <li class="breadcrumb-item"><a
                    href="<?= '/' . $slug->getId() ?>"><?= $categoryWithChildCategories->category->getName() ?></a>
            </li>
        </ol>
    </nav>
<?php endif; ?>
<?php
if ($isHeaderDisplayed) {
    echo Html::h1($post->getName());
}
?>
<?= $post->getContent() ?>