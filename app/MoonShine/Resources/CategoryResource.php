<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use App\Models\Category;

class CategoryResource extends ModelResource
{
    protected string $model = Category::class;

    protected string $title = 'Categorías';

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            Text::make('Nombre', 'name'),
        ];
    }

    public function rules(mixed $item): array
    {
        return [];
    }
}