<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\Web\SiteController;

use App\Repository\Menu\MenuRepository;
use App\Repository\Menu\MenuInterface;
use App\Repository\Role\RoleRepository;
use App\Repository\Role\RoleInterface;
use App\Repository\Permission\PermissionRepository;
use App\Repository\Permission\PermissionInterface;
use App\Repository\User\UserRepository;
use App\Repository\User\UserInterface;
use App\Repository\Seo\SeoRepository;
use App\Repository\Seo\SeoInterface;
use App\Repository\Page\PageRepository;
use App\Repository\Page\PageInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(MenuInterface::class,MenuRepository::class);
        $this->app->bind(RoleInterface::class,RoleRepository::class);
		$this->app->bind(PermissionInterface::class,PermissionRepository::class);
		$this->app->bind(UserInterface::class,UserRepository::class);
		$this->app->bind(SeoInterface::class,SeoRepository::class);
		$this->app->bind(PageInterface::class,PageRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('partials.header', function ($view) {
            static $cachedNavData = null;
            if ($cachedNavData === null) {
                $cachedNavData = SiteController::getNavigationData();
            }
            $view->with('navCategories', $cachedNavData['categories']);
            $view->with('navServiceNames', $cachedNavData['serviceNames']);
        });
    }
}
