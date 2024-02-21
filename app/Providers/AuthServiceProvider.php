<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;

use App\Models\Announcement;
use App\Models\Solution;
use App\Policies\AnnouncementPolicy;
use App\Policies\SolutionPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Solution::class => SolutionPolicy::class,
        Announcement::class => AnnouncementPolicy::class
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}
