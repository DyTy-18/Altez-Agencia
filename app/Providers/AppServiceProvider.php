<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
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
    public function boot(): void
    {
        View::share([
            'menu' => config('altez.menu'),
            'whatsapp' => config('altez.whatsapp'),
            'instagram' => config('altez.instagram'),
            'linkedin' => config('altez.linkedin'),
            'facebook' => config('altez.facebook'),
            // Enlace de WhatsApp con mensaje: cada botón lleva el suyo, como en la maqueta del kit
            'wa' => fn (string $mensaje) => config('altez.whatsapp').'?text='.rawurlencode($mensaje),
        ]);
    }
}
