<?php

namespace App\Providers;

use App\Models\InstitutionSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production') || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        View::composer(['layouts.public', 'layouts.guest', 'layouts.admin'], function ($view) {
            try {
                $institution = Schema::hasTable('institution_settings')
                    ? InstitutionSetting::current()
                    : new InstitutionSetting([
                        'institution_name' => 'STIKES Cakrawala Medika',
                        'tagline' => 'Mencetak Tenaga Kesehatan Unggul, Humanis, dan Berdaya Saing Klinis',
                        'address' => 'Jl. Cakrawala Husada No. 48, Banjarmasin, Kalimantan Selatan 70123',
                        'phone' => '(0511) 3254-890',
                        'email' => 'info@stikescakrawalamedika.ac.id',
                    ]);
            } catch (\Throwable) {
                $institution = new InstitutionSetting([
                    'institution_name' => 'STIKES Cakrawala Medika',
                    'tagline' => 'Mencetak Tenaga Kesehatan Unggul, Humanis, dan Berdaya Saing Klinis',
                    'address' => 'Jl. Cakrawala Husada No. 48, Banjarmasin, Kalimantan Selatan 70123',
                    'phone' => '(0511) 3254-890',
                    'email' => 'info@stikescakrawalamedika.ac.id',
                ]);
            }

            $view->with('globalInstitution', $institution);
        });
    }
}
