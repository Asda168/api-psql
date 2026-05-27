<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        Blueprint::macro('addCreateUpdateDeleteBy', function () {
            $this->foreignId('created_by_id')->nullable();
            $this->string('created_by_type')->nullable();
            $this->foreignId('updated_by_id')->nullable();
            $this->string('updated_by_type')->nullable();
            $this->foreignId('deleted_by_id')->nullable();
            $this->string('deleted_by_type')->nullable();
        });
    }
}
