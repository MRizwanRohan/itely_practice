<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Interfaces\ServiceRepositoryInterface;
use App\Repositories\Eloquent\ServiceRepository;
use App\Repositories\Interfaces\FormRepositoryInterface;
use App\Repositories\Eloquent\FormRepository;
use App\Repositories\Interfaces\FormFieldRepositoryInterface;
use App\Repositories\Eloquent\FormFieldRepository;
use App\Repositories\Interfaces\FormSubmissionRepositoryInterface;
use App\Repositories\Eloquent\FormSubmissionRepository;
use App\Repositories\Interfaces\FormSubmissionValueRepositoryInterface;
use App\Repositories\Eloquent\FormSubmissionValueRepository;
use App\Repositories\Interfaces\SettingRepositoryInterface;
use App\Repositories\Eloquent\SettingRepository;
use App\Repositories\Interfaces\HeroSliderRepositoryInterface;
use App\Repositories\Eloquent\HeroSliderRepository;
use App\Repositories\Interfaces\PageRepositoryInterface;
use App\Repositories\Eloquent\PageRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(ServiceRepositoryInterface::class, ServiceRepository::class);
        $this->app->bind(FormRepositoryInterface::class, FormRepository::class);
        $this->app->bind(FormFieldRepositoryInterface::class, FormFieldRepository::class);
        $this->app->bind(FormSubmissionRepositoryInterface::class, FormSubmissionRepository::class);
        $this->app->bind(FormSubmissionValueRepositoryInterface::class, FormSubmissionValueRepository::class);
        $this->app->bind(SettingRepositoryInterface::class, SettingRepository::class);
        $this->app->bind(HeroSliderRepositoryInterface::class, HeroSliderRepository::class);
        $this->app->bind(PageRepositoryInterface::class, PageRepository::class);
    }

    public function boot(): void
    {
        // Additional repository bindings can be added here.
    }
}
