<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsSiteBootstrap5\Presentation\Main;

use Klsoft\Yii3CmsEntities\Data\Entities\Post;
use Klsoft\Yii3CmsSiteBootstrap5\Domain\Site\CategoryWithChildCategories;
use Klsoft\Yii3CmsSiteBootstrap5\Domain\Site\SiteManagerInterface;
use Klsoft\Yii3CmsSiteBootstrap5\Presentation\NotFound\NotFoundHandler;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Yiisoft\Http\Status;
use Yiisoft\Router\HydratorAttribute\RouteArgument;
use Yiisoft\Yii\View\Renderer\WebViewRenderer;

/** @api */
final readonly class Action
{
    public function __construct(
        private SiteManagerInterface     $siteManager,
        private ResponseFactoryInterface $responseFactory,
        private NotFoundHandler          $notFoundHandler,
        private WebViewRenderer          $viewRenderer
    ) {}

    public function __invoke(
        ServerRequestInterface $request,
        #[RouteArgument('slug')]
        ?string                $slug = null,
        #[RouteArgument('postSlug')]
        ?string                $postSlug = null
    ): ResponseInterface {
        if ($postSlug === null) {
            if (
                $slug === $this->siteManager->getHomePageSlug()
                || $slug === $this->siteManager->getNotFoundSlug()
            ) {
                return $this->responseFactory
                    ->createResponse(Status::MOVED_PERMANENTLY)
                    ->withHeader('Location', '/');
            }
            $entity = $this->siteManager->findEntityBySlug($slug);
            if ($entity instanceof Post) {
                return $this->renderPost($entity, null, $slug !== null);
            } elseif ($entity instanceof CategoryWithChildCategories) {
                return $this->viewRenderer->render(
                    __DIR__ . '/category_template',
                    [
                        'categoryWithChildCategories' => $entity,
                        'dataReader' => $this->siteManager->getDataReaderForCategories(array_merge([$entity->category], $entity->childCategories)),
                    ]
                );
            }
        } else {
            $entity = $this->siteManager->findEntityBySlug($slug);
            if ($entity instanceof CategoryWithChildCategories) {
                $post = $this->siteManager->findEntityBySlug($postSlug);
                if ($post instanceof Post) {
                    return $this->renderPost($post, $entity, true);
                }
            }
        }

        return $this->notFoundHandler->handle($request);
    }

    private function renderPost(
        Post                         $post,
        ?CategoryWithChildCategories $categoryWithChildCategories,
        bool                         $isHeaderDisplayed
    ): ResponseInterface {
        return $this->viewRenderer->render(
            __DIR__ . '/post_template',
            [
                'post' => $post,
                'categoryWithChildCategories' => $categoryWithChildCategories,
                'isHeaderDisplayed' => $isHeaderDisplayed,
            ]
        );
    }
}
