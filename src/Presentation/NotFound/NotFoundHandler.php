<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsSiteBootstrap5\Presentation\NotFound;

use Klsoft\Yii3CmsEntities\Data\Entities\Post;
use Klsoft\Yii3CmsSiteBootstrap5\Domain\Site\SiteManagerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Yiisoft\Http\Status;
use Yiisoft\Yii\View\Renderer\WebViewRenderer;

/** @api*/
final readonly class NotFoundHandler implements RequestHandlerInterface
{
    public function __construct(
        private SiteManagerInterface $siteManager,
        private WebViewRenderer      $viewRenderer
    ) {}

    #[\Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $post = $this->siteManager->findEntityBySlug($this->siteManager->getNotFoundSlug());
        if ($post === null) {
            $post = new Post();
        }

        return $this->viewRenderer
            ->render(
                __DIR__ . '/template',
                [
                    'post' => $post,
                ]
            )
            ->withStatus(Status::NOT_FOUND);
    }
}
