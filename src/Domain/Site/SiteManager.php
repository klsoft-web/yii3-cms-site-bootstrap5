<?php

namespace Klsoft\Yii3CmsSiteBootstrap5\Domain\Site;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\OptimisticLockException;
use Klsoft\Yii3CmsSiteBootstrap5\Data\Site\PostCategoryDataReader;
use Klsoft\Yii3CmsSiteBootstrap5\Data\Site\SiteRepositoryInterface;
use Klsoft\Yii3CmsEntities\Data\Entities\Category;
use Klsoft\Yii3CmsEntities\Data\Entities\Nav;
use Klsoft\Yii3CmsEntities\Data\Entities\NavItem;
use Klsoft\Yii3CmsEntities\Data\Entities\Post;
use Klsoft\Yii3CmsEntities\Data\Entities\Slug;
use Klsoft\Yii3CmsEntities\Data\EntityLog\EntityEventType;
use Klsoft\Yii3CmsEntities\Data\Event\EntityChanged;
use Klsoft\Yii3CmsEntities\Data\Nav\NavPosition;
use Klsoft\Yii3CmsEntities\Data\Post\PostStatus;
use Throwable;
use Yiisoft\Cache\CacheInterface;
use Yiisoft\Data\Reader\ReadableDataInterface;

/** @api */
final readonly class SiteManager implements SiteManagerInterface
{
    private const TOP_NAV = 'top_nav';
    private const BOTTOM_NAV = 'bottom_nav';
    private const HOME_PAGE = 'home_page';

    public function __construct(
        private EntityManagerInterface  $entityManager,
        private SiteRepositoryInterface $siteRepository,
        private CacheInterface          $cache,
    ) {}

    #[\Override]
    public function getHomePageSlug(): string
    {
        return $this->siteRepository->getHomePageSlug();
    }

    #[\Override]
    public function getNotFoundSlug(): string
    {
        return $this->siteRepository->getNotFoundSlug();
    }

    #[\Override]
    public function getAssetClassName(): string
    {
        return $this->siteRepository->getAssetClassName();
    }

    #[\Override]
    public function findEntityBySlug(?string $slugId): ?object
    {
        if ($slugId === null) {
            return (object) $this->cache->getOrSet(
                self::HOME_PAGE,
                function () {
                    $post = $this->entityManager->find(Post::class, $this->getHomePageSlug());
                    return $post !== null && $post->getStatus() === PostStatus::Active ? $post : new Post();
                },
            );
        }
        try {
            $slug = $this->entityManager->find(Slug::class, $slugId);
            if ($slug !== null) {
                switch ($slug->getEntityClass()) {
                    case Post::class:
                        $post = $this->entityManager->find(Post::class, $slug);
                        if ($post !== null && $post->getStatus() === PostStatus::Active) {
                            return $post;
                        }
                        break;
                    case Category::class:
                        $category = $this->entityManager->find(Category::class, $slug);
                        if ($category !== null) {
                            return new CategoryWithChildCategories($category, $this->findChildCategories($category));
                        }
                        break;
                }
            }
        } catch (OptimisticLockException|ORMException) {
            return null;
        }

        return null;
    }

    #[\Override]
    public function getTopNavItems(): array
    {
        return (array) $this->cache->getOrSet(
            self::TOP_NAV,
            function () {
                $navs = (array) $this->entityManager->createQueryBuilder()->select('n')
                    ->from(Nav::class, 'n')
                    ->where('n.position = :position')
                    ->setParameter('position', NavPosition::Top)
                    ->orderBy('n.order', 'ASC')
                    ->getQuery()
                    ->getResult();
                if (count($navs) > 0) {
                    return $this->entityManager->createQueryBuilder()->select('n')
                        ->from(NavItem::class, 'n')
                        ->where('n.nav = :nav')
                        ->setParameter('nav', $navs[0])
                        ->orderBy('n.order', 'ASC')
                        ->getQuery()
                        ->getArrayResult();
                }
                return [];
            },
        );
    }

    #[\Override]
    public function getBottomNavs(): array
    {
        return (array) $this->cache->getOrSet(
            self::BOTTOM_NAV,
            function () {
                $bottomNavs = [];
                /** @var array<Nav> $navs */
                $navs = $this->entityManager->createQueryBuilder()
                    ->select('n')
                    ->from(Nav::class, 'n')
                    ->where('n.position = :position')
                    ->setParameter('position', NavPosition::Bottom)
                    ->orderBy('n.order', 'ASC')
                    ->getQuery()
                    ->getResult();
                foreach ($navs as $nav) {
                    $bottomNavs[$nav->getName()] = $this->entityManager->createQueryBuilder()->select('n')
                        ->from(NavItem::class, 'n')
                        ->where('n.nav = :nav')
                        ->setParameter('nav', $nav)
                        ->orderBy('n.order', 'ASC')
                        ->getQuery()
                        ->getArrayResult();
                }
                return $bottomNavs;
            },
        );
    }

    #[\Override]
    public function getDataReaderForCategories(array $categories): ReadableDataInterface
    {
        return new PostCategoryDataReader($this->entityManager, $categories);
    }

    #[\Override]
    public function entityChanged(EntityChanged $entityChanged): void
    {
        if ($entityChanged->entity instanceof Post) {
            if ($entityChanged->entity->getSlug()?->getId() === $this->getHomePageSlug()) {
                $this->cache->remove(self::HOME_PAGE);
            } elseif ($entityChanged->entityEventType === EntityEventType::Insert) {
                /** @var string $slugId */
                $slugId = $entityChanged->entity->getSlug()?->getId();
                $this->findNavItemBySlugThenRemoveNavCache($slugId);
            }
        } elseif (
            $entityChanged->entity instanceof Category
            && $entityChanged->entityEventType === EntityEventType::Insert
        ) {
            /** @var string $slugId */
            $slugId = $entityChanged->entity->getSlug()?->getId();
            $this->findNavItemBySlugThenRemoveNavCache($slugId);
        } elseif ($entityChanged->entity instanceof NaV) {
            if ($entityChanged->entity->getPosition() === NavPosition::Top) {
                $this->cache->remove(self::TOP_NAV);
            } elseif ($entityChanged->entity->getPosition() === NavPosition::Bottom) {
                $this->cache->remove(self::BOTTOM_NAV);
            }
        }
    }

    private function findNavItemBySlugThenRemoveNavCache(string $slug): void
    {
        /** @var array<NavItem> $navItems */
        $navItems = $this->entityManager->createQueryBuilder()
            ->select('n')
            ->from(NavItem::class, 'n')
            ->where('n.value = :slug')
            ->setParameter('slug', $slug)
            ->getQuery()
            ->getResult();
        foreach ($navItems as $navItem) {
            if ($navItem->getNav()->getPosition() === NavPosition::Top) {
                $this->cache->remove(self::TOP_NAV);
            } elseif ($navItem->getNav()->getPosition() === NavPosition::Bottom) {
                $this->cache->remove(self::BOTTOM_NAV);
            }
        }
    }

    /**
     * @return array<Category>
     */
    private function findChildCategories(Category $parent): array
    {
        /** @var array<Category> $result */
        $result = $this->entityManager->createQueryBuilder()
            ->select('c')
            ->from(Category::class, 'c')
            ->where('c.parent = :parent')
            ->setParameter('parent', $parent->getSlug())
            ->orderBy('c.order', 'ASC')
            ->getQuery()
            ->getResult();

        return $result;
    }
}
