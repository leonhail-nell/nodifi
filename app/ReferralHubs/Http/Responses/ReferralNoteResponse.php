<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Responses;

use App\Models\Application\Note;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Note
 */
final class ReferralNoteResponse extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            /**
             * The ID of the note which can be used in subsequent requests
             *
             * @var string
             *
             * @example 938958279267520512
             */
            'id' => $this->id,

            /**
             * The GUID in Nodifi of the referral that contains these notes
             *
             * @var string
             *
             * @example 21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98
             */
            'application_id' => $this->application?->guid,

            /**
             * The name of the user that created the note
             *
             * @var string
             *
             * @example John Smith
             */
            'created_by' => $this->createdBy->name,

            /**
             * The email of the user that created the note
             *
             * @var string
             *
             * @example john.smith@example.com
             */
            'created_by_email' => $this->createdBy->email,

            /**
             * When the note was created
             *
             * @var string
             *
             * @example 2025-01-01T00:00:00+00:00
             */
            'created_at' => $this->created_at?->format(DATE_ATOM),

            /**
             * The content of the note
             *
             * @var string
             *
             * @example The client would like to be contacted between 10am and 12pm
             */
            'content' => (string) $this->content,

            /**
             * The content of the note
             *
             * @var string
             *
             * @example Client Contacted
             */
            'subject' => (string) $this->subject,
        ];
    }
}
