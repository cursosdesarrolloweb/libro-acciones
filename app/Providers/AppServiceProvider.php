<?php

namespace App\Providers;

use App\Support\FakePayments;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->isLocal()) {
            FakePayments::register();
        }
    }
}
