<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsSiteBootstrap5\Tests;

use PHPUnit\Framework\TestCase;
use Yiisoft\Di\Container;
use Yiisoft\Di\ContainerConfig;

use function dirname;

final class ConfigTest extends TestCase
{
    public function testBase(): void
    {
        $params = $this->getParams();
        $yii3CmsParam = $params['klsoft/yii3-cms'];
        $this->assertNotNull($yii3CmsParam, "Trying to get  the ['klsoft/yii3-cms'] parameter.");
        $param = $yii3CmsParam['routes'];
        $this->assertNotNull($param, "Trying to get  the ['klsoft/yii3-cms']['routes'] parameter.");
        $param = $yii3CmsParam['fallbackHandler'];
        $this->assertNotNull($param, "Trying to get  the ['klsoft/yii3-cms']['fallbackHandler'] parameter.");
        $param = $yii3CmsParam['layout'];
        $this->assertNotNull($param, "Trying to get  the ['klsoft/yii3-cms']['layout'] parameter.");
        $param = $yii3CmsParam['assetClassName'];
        $this->assertNotNull($param, "Trying to get  the ['klsoft/yii3-cms']['assetClassName'] parameter.");
        $param = $yii3CmsParam['homePageSlug'];
        $this->assertSame('home-page', $param, "Trying to get  the ['klsoft/yii3-cms']['homePageSlug'] parameter.");
        $param = $yii3CmsParam['notFoundSlug'];
        $this->assertSame('not-found', $param, "Trying to get  the ['klsoft/yii3-cms']['notFoundSlug'] parameter.");
        $param = $yii3CmsParam['messagesPath'];
        $this->assertNotNull($param, "Trying to get  the ['klsoft/yii3-cms']['messagesPath'] parameter.");
    }

    private function createContainer(?array $params = null): Container
    {
        return new Container(
            ContainerConfig::create()->withDefinitions(
                $this->getDiConfig($params)
            ),
        );
    }

    private function getDiConfig(?array $params = null): array
    {
        $params ??= $this->getParams();
        return require dirname(__DIR__) . '/config/di.php';
    }

    private function getParams(): array
    {
        return require dirname(__DIR__) . '/config/params.php';
    }
}
