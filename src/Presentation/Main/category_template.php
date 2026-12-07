<?php

declare(strict_types=1);

use Klsoft\Yii3CmsEntities\Data\Entities\Meta;
use Klsoft\Yii3CmsSiteBootstrap5\Data\Messages\App;
use Klsoft\Yii3CmsSiteBootstrap5\Domain\Site\CategoryWithChildCategories;
use Yiisoft\Data\Paginator\OffsetPaginator;
use Yiisoft\Data\Reader\CountableDataInterface;
use Yiisoft\Data\Reader\LimitableDataInterface;
use Yiisoft\Data\Reader\OffsetableDataInterface;
use Yiisoft\Data\Reader\ReadableDataInterface;
use Yiisoft\Html\Html;
use Yiisoft\Router\CurrentRoute;
use Yiisoft\View\WebView;
use Yiisoft\Yii\DataView\ListView\ListView;
use Yiisoft\Translator\TranslatorInterface;

/**
 * @var WebView $this
 * @var CurrentRoute $currentRoute
 * @var CategoryWithChildCategories $categoryWithChildCategories
 * @var ListView $listView
 * @var ReadableDataInterface&LimitableDataInterface&OffsetableDataInterface&CountableDataInterface $dataReader
 * @var TranslatorInterface $translator
 */

$this->setTitle($categoryWithChildCategories->category->getName());
foreach ($categoryWithChildCategories->category->getMetaItems() as $metaItem) {
    $this->registerMeta(['name' => $metaItem->getName(), 'content' => $metaItem->getContent()]);
}
$categoryParent = $categoryWithChildCategories->category->getParent();
$slug = $categoryParent?->getSlug();
if ($categoryParent !== null && $slug !== null): ?>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/"><?= $translator->translate(App::HOME) ?></a></li>
            <li class="breadcrumb-item"><a
                    href="<?= '/' . $slug->getId() ?>"><?= $categoryParent->getName() ?></a>
            </li>
        </ol>
    </nav>
<?php endif; ?>
<div class="row">
    <?php if (count($categoryWithChildCategories->childCategories) > 0): ?>
        <div class="col-sm-2 mb-3">
            <ul class="list-group">
                <?php
                foreach ($categoryWithChildCategories->childCategories as $catItem) {
                    $catItemSlug = $catItem->getSlug();
                    if ($catItemSlug !== null) {
                        echo Html::a($catItem->getName(), '/' . $catItemSlug->getId(), ['class' => 'list-group-item list-group-item-action' . ($currentRoute->getName() === 'test' ? ' active' : '')]);
                    }
                }
        ?>
            </ul>
        </div>
    <?php endif; ?>
    <div class="col-sm-10">
        <h1 class="b-3"><?= $categoryWithChildCategories->category->getName() ?></h1>
        <?= $listView
            ->dataReader((new OffsetPaginator($dataReader))->withPageSize(20))
            ->itemView(__DIR__ . '/post_item_template')
            ->listAttributes(['class' => 'list-unstyled px-1'])
?>
    </div>
</div>