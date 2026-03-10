<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Division;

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
        View::composer('*', function ($view) {
            
            $doctors_division = Division::where('type','doctors')->get();
            $hospitals_division = Division::where('type','hospitals')->get();

            $view->with([
                'doctors_division' => $doctors_division,
                'hospitals_division' => $hospitals_division,
            ]);
        });
    }
}
