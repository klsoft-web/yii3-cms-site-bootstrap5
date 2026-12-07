<?php

namespace Klsoft\Yii3CmsSiteBootstrap5\Data\Site;

/** @api*/
final readonly class SiteRepository implements SiteRepositoryInterface
{
    public function __construct(
        private string $homePageSlug,
        private string $notFoundSlug,
        private string $assetClassName
    ) {}

    #[\Override]
    public function getHomePageSlug(): string
    {
        return $this->homePageSlug;
    }

    #[\Override]
    public function getNotFoundSlug(): string
    {
        return $this->notFoundSlug;
    }

    #[\Override]
    public function getAssetClassName(): string
    {
        return $this->assetClassName;
    }
}
