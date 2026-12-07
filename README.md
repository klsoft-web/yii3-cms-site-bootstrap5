# YII3-CMS-SITE-BOOTSTRAP5

The package provides a website built using the [Bootstrap 5](https://getbootstrap.com/docs/5.3/getting-started/introduction/) framework and managed by [Yii3 CMS](https://github.com/klsoft-web/yii3-cms).

## Requirement

 - PHP 8.2 or higher.

## Installation

```bash
composer require klsoft/yii3-cms-site-bootstrap5
```

## Example of overriding the website's presentation

```php
//src/Presentation/Shared/Layout/Main/MainAsset.php

namespace App\Presentation\Shared\Layout\Main;

use Klsoft\Yii3CmsSiteBootstrap5\Presentation\Shared\Layout\Main\MainAsset as SiteMainAsset;

final class MainAsset extends SiteMainAsset
{
    public ?string $basePath = '@assets/main';
    public ?string $baseUrl = '@assetsUrl/main';
    public ?string $sourcePath = '@assetsSource/main';

    public array $css = [
        'site.css',
    ];
}
```

```php
//config/common/params.php

return [
    // ...
    
    'klsoft/yii3-cms' => [
        'assetClassName' => App\Presentation\Shared\Layout\Main\MainAsset::class
    ],
];
```

## Documentation

- [Internals](docs/internals.md)
