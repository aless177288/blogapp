<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class KortezDownloadTest extends TestCase
{
    public function test_portfolio_renders_current_apk_without_losing_case_study_or_other_projects()
    {
        Cache::put('nav_categories', collect(), 3600);
        View::share('errors', new ViewErrorBag());

        $this->view('portafolio', ['posts' => collect()])
            ->assertSee('Descargar APK Android')
            ->assertSee('https://demo.estebanvalles.info/downloads/kortez-demo-0.1.1.apk')
            ->assertSee('versión 0.1.1')
            ->assertSee('Abrir Kortez Web')
            ->assertSee('/blog/barbershop-kortez')
            ->assertSee('https://pinoburger.com')
            ->assertSee('Cómo instalar o actualizar en Android')
            ->assertSee('Política de privacidad de Kortez');
    }
}
