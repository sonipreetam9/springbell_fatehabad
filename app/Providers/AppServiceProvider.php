<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
    public function boot()
    {

        $comp_name = "M S D Spring Bells Public School";
        $comp_phone1 = "90178 43361";
        $comp_phone2 = "94666 15262";
        $comp_email = "msd.springbellspublicschool@gmail.com";
        $comp_address = "Bighar Rd, Fatehabad, Haryana 125050";
        $comp_url = "http://www.springbells.in";

        view()->share('comp_name', $comp_name);
        view()->share('comp_phone1', $comp_phone1);
        view()->share('comp_phone2', $comp_phone2);
        view()->share('comp_email', $comp_email);
        view()->share('comp_address', $comp_address);
        view()->share('comp_url', $comp_url);

    }
}

