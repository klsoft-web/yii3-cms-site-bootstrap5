<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsSiteBootstrap5\Presentation\Shared\Layout\Main;

use Yiisoft\Assets\AssetBundle;

/** @api*/
class MainAsset extends AssetBundle
{
    public ?string $basePath = '@assets/main';
    public ?string $baseUrl = '@assetsUrl/main';
    public ?string $sourcePath = '@vendor/klsoft/yii3-cms-site-bootstrap5/assets/main';

    public array $css = [
        'site.css',
    ];

    public array $depends = [
        BootstrapAsset::class,
        BootstrapIconsAsset::class,
    ];
}
