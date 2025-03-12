<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources;

use App\Nova\Resource;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Outl1ne\NovaInlineTextField\InlineText;

abstract class QuoteLenderResource extends Resource
{
    public static $title = 'id';

    public static $search = [];

    public static $sortDirection = 'asc';

    /**
     * @return string[]
     */
    abstract protected function readonlyFields(): array;

    /**
     * @return string[]
     */
    abstract protected function rateFields(): array;

    public function fields(NovaRequest $request)
    {
        return [
            ...array_map(fn (string $label) => Text::make($label)->readonly(), $this->readonlyFields()),
            ...array_map(fn (string $label) => InlineText::make($label), $this->rateFields()),
        ];
    }
}
