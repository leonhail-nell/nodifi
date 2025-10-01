<?php

declare(strict_types=1);

namespace App\Insights\Http\Requests;

use App\Insights\Enums\FeedbackRating;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInteractionMessageFeedbackRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'rating' => [
                'sometimes',
                Rule::enum(FeedbackRating::class),
            ],
            'comment' => [
                'nullable',
                'string',
            ],
        ];
    }
}
