<?php

declare(strict_types=1);

use Klsoft\Yii3CmsEntities\Data\Entities\Post;
use Yiisoft\View\WebView;

/**
 * @var WebView $this
 * @var Post $post
 */

$this->setTitle($post->getName());
?>
<?= $post->getContent() ?>
