<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTopSixLendersRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user?->can('update', $user->defaultGroup) ?? false;
    }

    public function rules(): array
    {
        return [
            'lenderOne' => $this->uniqueTopSix('lenderOne'),
            'lenderTwo' => $this->uniqueTopSix('lenderTwo'),
            'lenderThree' => $this->uniqueTopSix('lenderThree'),
            'lenderFour' => $this->uniqueTopSix('lenderFour'),
            'lenderFive' => $this->uniqueTopSix('lenderFive'),
            'lenderSix' => $this->uniqueTopSix('lenderSix'),
        ];
    }

    private function uniqueTopSix(string $field): string
    {
        $differentStringRule = collect([
            'lenderOne',
            'lenderTwo',
            'lenderThree',
            'lenderFour',
            'lenderFive',
            'lenderSix',
        ])
            ->reject(fn ($item) => $item === $field)
            ->map(fn ($item) => 'different:'.$item)
            ->implode('|');

        return 'required|string|'.$differentStringRule;
    }
}
