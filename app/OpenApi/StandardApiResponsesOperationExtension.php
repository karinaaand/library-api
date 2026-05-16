<?php

namespace App\OpenApi;

use Dedoc\Scramble\Extensions\OperationExtension;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\Generator\Response;
use Dedoc\Scramble\Support\Generator\Schema;
use Dedoc\Scramble\Support\Generator\Types\ArrayType;
use Dedoc\Scramble\Support\Generator\Types\ObjectType;
use Dedoc\Scramble\Support\Generator\Types\StringType;
use Dedoc\Scramble\Support\RouteInfo;

class StandardApiResponsesOperationExtension extends OperationExtension
{
    public function handle(Operation $operation, RouteInfo $routeInfo): void
    {
        $operation->responses ??= [];

        $this->addCommonResponses($operation);

        if ($this->requiresToken($routeInfo)) {
            $this->addResponse($operation, 401, 'Token tidak ada, tidak valid, atau sudah kedaluwarsa.', [
                'message' => 'Token tidak valid atau sudah kedaluwarsa.',
            ]);
        }

        if ($this->hasPathParameter($operation)) {
            $this->addResponse($operation, 404, 'Data dengan ID tersebut tidak ditemukan.', [
                'message' => 'No query results for model.',
            ]);
        }

        if ($this->canValidateRequest($routeInfo)) {
            $this->addValidationResponse($operation);
        }

        if ($this->returnsCreated($routeInfo)) {
            $this->addResponse($operation, 201, 'Data berhasil dibuat.', [
                'message' => 'Data berhasil dibuat.',
            ]);
        }
    }

    private function addCommonResponses(Operation $operation): void
    {
        $this->addResponse($operation, 400, 'Request tidak bisa diproses, biasanya karena format JSON salah.', [
            'message' => 'The request is invalid.',
        ]);

        $this->addResponse($operation, 405, 'Method salah. Contoh: endpoint POST dibuka memakai GET dari address bar browser.', [
            'message' => 'The GET method is not supported for this route. Supported methods: POST.',
        ]);

        $this->addResponse($operation, 429, 'Terlalu banyak request dalam waktu singkat.', [
            'message' => 'Too Many Attempts.',
        ]);

        $this->addResponse($operation, 500, 'Kesalahan server yang tidak terduga.', [
            'message' => 'Server Error',
        ]);
    }

    private function addValidationResponse(Operation $operation): void
    {
        if ($this->hasResponse($operation, 422)) {
            return;
        }

        $errors = (new ObjectType)
            ->additionalProperties(
                (new ArrayType)->setItems(new StringType)
            )
            ->example([
                'email' => ['Email atau password salah.'],
            ]);

        $schema = (new ObjectType)
            ->addProperty('message', (new StringType)->example('The given data was invalid.'))
            ->addProperty('errors', $errors)
            ->setRequired(['message', 'errors'])
            ->example([
                'message' => 'The given data was invalid.',
                'errors' => [
                    'email' => ['Email atau password salah.'],
                ],
            ]);

        $operation->responses[] = Response::make(422)
            ->setDescription('Validasi gagal atau aturan bisnis tidak terpenuhi.')
            ->setContent('application/json', Schema::fromType($schema));
    }

    private function addResponse(Operation $operation, int $code, string $description, array $example): void
    {
        if ($this->hasResponse($operation, $code)) {
            return;
        }

        $schema = (new ObjectType)
            ->addProperty('message', (new StringType)->example($example['message'] ?? $description))
            ->setRequired(['message'])
            ->example($example);

        $operation->responses[] = Response::make($code)
            ->setDescription($description)
            ->setContent('application/json', Schema::fromType($schema));
    }

    private function hasResponse(Operation $operation, int $code): bool
    {
        foreach ($operation->responses ?? [] as $response) {
            if ($response instanceof Response && (int) $response->code === $code) {
                return true;
            }
        }

        return false;
    }

    private function requiresToken(RouteInfo $routeInfo): bool
    {
        return in_array('jwt', $routeInfo->route->gatherMiddleware(), true);
    }

    private function hasPathParameter(Operation $operation): bool
    {
        return str_contains($operation->path, '{');
    }

    private function canValidateRequest(RouteInfo $routeInfo): bool
    {
        return in_array($routeInfo->methodName(), [
            'register',
            'login',
            'store',
            'update',
            'returnBook',
            'destroy',
        ], true);
    }

    private function returnsCreated(RouteInfo $routeInfo): bool
    {
        return in_array($routeInfo->methodName(), [
            'register',
            'store',
        ], true);
    }
}
