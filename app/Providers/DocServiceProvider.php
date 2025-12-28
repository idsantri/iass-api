<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;

class DocServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Scramble::ignoreDefaultRoutes();
    }

    public function boot(): void
    {
        // Scramble::configure()
        //     ->routes(function (Route $route) {
        //         return Str::startsWith($route->uri, 'api/');
        //     });
        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(
                    SecurityScheme::http('bearer')
                );
            });
    }

}
