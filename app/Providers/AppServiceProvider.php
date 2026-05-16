<?php

namespace App\Providers;

use App\OpenApi\BearerAuthDocumentTransformer;
use Dedoc\Scramble\Configuration\DocumentTransformers;
use Dedoc\Scramble\Scramble;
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
        Scramble::configure()
            ->withDocumentTransformers(function (DocumentTransformers $transformers): void {
                $transformers->append(BearerAuthDocumentTransformer::class);
            });
    }
}
