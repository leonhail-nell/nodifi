<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Scenarios;

use App\Enums\Scenarios\ScenarioType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Rules\Abn;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreScenarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', [
            Application::class,
            User::find($this->owner),
            Group::find($this->group),
        ]);
    }

    public function rules(): array
    {
        return [
            'type' => [
                'required',
                new Enum(ScenarioType::class),
            ],
            'owner' => [
                'required',
                'integer',
                Rule::exists('users', 'id'),
            ],
            'group' => [
                'required',
                'integer',
                Rule::exists('groups', 'id'),
            ],
            'name' => [
                'required',
                'string',
            ],
            'abn' => [
                'sometimes',
                new Abn(),
            ],
            'gst' => [
                'sometimes',
                'boolean',
            ],
            'financialsAvailable' => [
                'sometimes',
                'string',
            ],
            'description' => [
                'required',
                'string',
            ],
            'strengths' => [
                'required',
                'string',
            ],
            'concerns' => [
                'required',
                'string',
            ],
            'notes' => [
                'required',
                'string',
            ],
        ];
    }

    public function isConsumer(): bool
    {
        return ScenarioType::from($this->input('type')) === ScenarioType::Consumer;
    }

    public function isCommercial(): bool
    {
        return ! $this->isConsumer();
    }
}
