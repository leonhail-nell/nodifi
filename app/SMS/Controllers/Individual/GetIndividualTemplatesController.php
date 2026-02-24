<?php

declare(strict_types=1);

namespace App\SMS\Controllers\Individual;

use App\Models\Crm\Individual;
use App\SMS\Data\Responses\Template;
use App\SMS\Data\Responses\TemplateCategory;
use Illuminate\Http\Request;

final class GetIndividualTemplatesController
{
    public function __invoke(
        Request $request,
        Individual $individual,
    ) {
        /** @var \App\User $user */
        $user = $request->authenticatedUser();

        return TemplateCategory::collection(collect(__('sms.templates', [
            'broker_name' => (string) $user->name,
            'broker_group' => (string) $user->defaultGroup?->name,
            'broker_phone' => (string) $user->phone,
            'broker_email' => (string) $user->email,
            'first_name' => $individual->first_name ?: '{{NAME}}',
            'review_link' => (string) $user->defaultGroup?->review_link,
        ]))->map(fn ($templates, $name) => new TemplateCategory(
            id: uniqid('category_'),
            name: $name,
            templates: Template::collection(
                collect($templates)->map(fn ($text, $name) => new Template(id: uniqid('template_'), name: $name, text: $text))->values()
            ))
        ))->values();
    }
}
