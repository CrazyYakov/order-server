<?php

declare(strict_types=1);

namespace Marketplace\Shared\Presentation\Responses;

use Illuminate\Contracts\Support\Arrayable;
use Symfony\Component\HttpFoundation\Response;

final readonly class SuccessResponse extends JsonResponse
{
    /**
     * @param Arrayable<string, mixed>|null $data
     */
    public function __construct(
        ?Arrayable $data = null,
    ) {
        parent::__construct(
            code: Response::HTTP_OK,
            data: $data,
            status: 'success',
        );
    }
}
