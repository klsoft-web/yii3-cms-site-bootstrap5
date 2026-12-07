<?php

namespace Klsoft\Yii3CmsSiteBootstrap5\Data\Site;

interface SiteRepositoryInterface
{
    public function getHomePageSlug(): string;
    public function getNotFoundSlug(): string;
    public function getAssetClassName(): string;
}
