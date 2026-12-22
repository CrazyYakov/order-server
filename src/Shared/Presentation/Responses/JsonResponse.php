<?php

declare(strict_types=1);

namespace Marketplace\Shared\Presentation\Responses;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\JsonResponse as HttpFoundationJsonResponse;

readonly class JsonResponse implements Responsable
{
    /**
     * @param Arrayable<string, mixed>|null $data
     */
    public function __construct(
        private int $code = Response::HTTP_OK,
        private ?Arrayable $data = null,
        private ?string $status = null,
    ) {}

    public function toResponse($request): HttpFoundationJsonResponse
    {
        return response()->json([
            'status' => $this->status ?? Response::$statusTexts[$this->code] ?? 'Unknown status',
            'data' => $this->data?->toArray(),
        ], $this->code);
    }
}
