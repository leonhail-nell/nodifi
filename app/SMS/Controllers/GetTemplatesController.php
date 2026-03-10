<?php

declare(strict_types=1);

namespace App\SMS\Controllers;

use App\Models\Application\Application;
use App\SMS\Data\Responses\Template;
use App\SMS\Data\Responses\TemplateCategory;
use App\SMS\Requests\GetTemplateRequest;
use Spatie\LaravelData\DataCollection;

class GetTemplatesController
{
    public function __invoke(
        Application $application,
        GetTemplateRequest $request,
    ) {
        return TemplateCategory::collect(collect(__('sms.templates', [
            'broker_name' => (string) $request->user()->name,
            'broker_group' => (string) $request->user()->defaultGroup?->name,
            'broker_phone' => (string) $request->user()->phone,
            'broker_email' => (string) $request->user()->email,
            'first_name' => $application->people->firstWhere('id', $request->validated('peopleId'))?->first_name ?: '{{NAME}}',
            'review_link' => (string) $request->user()?->defaultGroup?->review_link,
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
