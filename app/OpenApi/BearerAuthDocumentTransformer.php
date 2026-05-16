<?php

namespace App\OpenApi;

use Dedoc\Scramble\Contracts\DocumentTransformer;
use Dedoc\Scramble\OpenApiContext;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;

class BearerAuthDocumentTransformer implements DocumentTransformer
{
    public function handle(OpenApi $document, OpenApiContext $context): void
    {
        $document->secure(
            SecurityScheme::http('bearer', 'JWT')
                ->as('bearerAuth')
                ->setDescription('Masukkan token dari hasil login. Format yang dipakai: Bearer TOKEN_ANDA.')
        );
    }
}
