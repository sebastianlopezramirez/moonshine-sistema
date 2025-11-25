<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\Number;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;

class ProductResource extends ModelResource
{
    protected string $model = Product::class;

    protected string $title = 'Productos';

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            Text::make('Nombre', 'name')->required(),
            Textarea::make('Descripción', 'description')->hideOnIndex(),
            Number::make('Precio', 'price')->required(),
            BelongsTo::make('Categoría', 'category', 'name')->nullable(),
        ];
    }

    public function rules(Model $item): array
    {
        return [];
    }
}