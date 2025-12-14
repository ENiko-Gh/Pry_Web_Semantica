<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class BaseApiController extends Controller
{
    protected function jsonLdResponse(array $data, int $status = 200, array $headers = [])
    {
        $defaultHeaders = [
            'Content-Type' => 'application/ld+json',
        ];

        $headers = array_merge($defaultHeaders, $headers);

        return response()->json($data, $status, $headers, JSON_UNESCAPED_SLASHES);
    }

    protected function jsonLdError(string $message, int $status = 400)
    {
        return response()->json([
            '@context' => 'https://schema.org',
            '@type' => 'Error',
            'error' => $message,
            'statusCode' => $status
        ], $status, ['Content-Type' => 'application/ld+json']);
    }

    protected function generateHateoasLinks(string $resource, int $id, array $extraLinks = [])
    {
        $base = [
            'self' => [
                'href' => url("/api/v1/{$resource}/{$id}"),
                'type' => 'application/ld+json'
            ],
            'collection' => [
                'href' => url("/api/v1/{$resource}"),
                'type' => 'application/ld+json'
            ]
        ];

        return array_merge($base, $extraLinks);
    }
}
