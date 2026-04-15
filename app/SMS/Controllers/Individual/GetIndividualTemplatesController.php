<?php

declare(strict_types=1);

namespace App\SMS\Controllers\Individual;

use App\Models\Crm\Individual;
use App\SMS\Data\Responses\Template;
use App\SMS\Data\Responses\TemplateCategory;
use App\User;
use Illuminate\Http\Request;
use Spatie\LaravelData\DataCollection;

final class GetIndividualTemplatesController
{
    public function __invoke(
        Request $request,
        Individual $individual,
    ) {
        /** @var User $user */
        $user = $request->authenticatedUser();

        return TemplateCategory::collect(collect(__('sms.templates', [
            'broker_name' => (string) $user->name,
            'broker_group' => (string) $user->defaultGroup?->name,
            'broker_phone' => (string) $user->phone,
            'broker_email' => (string) $user->email,
            'first_name' => $individual->first_name ?: '{{NAME}}',
            'review_link' => (string) $user->defaultGroup?->review_link,
        ]))->map(function ($templates, $name) {
            /** @var DataCollection<array-key, Template> $templateCollection */
            $templateCollection = Template::collect(
                collect($templates)->map(fn ($text, $name) => new Template(id: uniqid('template_'), name: $name, text: $text))->values(),
                DataCollection::class
            );

            return new TemplateCategory(
                id: uniqid('category_'),
                name: $name,
                templates: $templateCollection
            );
        }))->values();
    }
}
