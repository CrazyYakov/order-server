<?php

namespace Marketplace\Order\Presentation\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Marketplace\Order\Core\Domain\Values\Enums\OrderStatusEnum;

/**
 * @property-read int|null $filter_status
 * @property-read string $sort_created_at
 */
class IndexRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'filter_status' => [
                'nullable',
                'int',
                Rule::enum(OrderStatusEnum::class),
            ],
            'sort_created_at' => [
                'nullable',
                'string',
                Rule::in(['asc', 'desc']),
            ],
        ];
    }
}
