<?php

namespace SeuVendor\PermissionManager;

use Illuminate\Support\ServiceProvider;

class PermissionManagerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Publicar migrations e configs
        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
            __DIR__.'/../config/permission.php' => config_path('permission.php'),
        ], 'permission-manager');
    }

    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/permission.php', 'permission'
        );
    }
}
