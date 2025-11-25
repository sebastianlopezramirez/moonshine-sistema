<?php

declare(strict_types=1);

namespace App\MoonShine\Layouts;

use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\ColorManager\Palettes\PurplePalette;
use MoonShine\ColorManager\ColorManager;
use MoonShine\Contracts\ColorManager\ColorManagerContract;
use MoonShine\Contracts\ColorManager\PaletteContract;
use MoonShine\MenuManager\MenuItem;

// Importamos tus recursos (Ya están en la ubicación correcta)
use App\MoonShine\Resources\ProductResource;
use App\MoonShine\Resources\CategoryResource;

final class MoonShineLayout extends AppLayout
{
    /**
     * @var null|class-string<PaletteContract>
     */
    protected ?string $palette = PurplePalette::class;

    protected function assets(): array
    {
        return [
            ...parent::assets(),
        ];
    }

    protected function menu(): array
    {
        return [
            ...parent::menu(),

            // --- CORRECCIÓN FINAL ---
            // Usamos 'label:' y 'filler:' para evitar errores de posición.
            // Usamos 'app(...)' para crear el recurso correctamente con sus dependencias.

            MenuItem::make(
                label: 'Productos',
                filler: app(ProductResource::class)
            ),

            MenuItem::make(
                label: 'Categorías',
                filler: app(CategoryResource::class)
            ),
        ];
    }

    /**
     * @param ColorManager $colorManager
     */
    protected function colors(ColorManagerContract $colorManager): void
    {
        parent::colors($colorManager);
    }
}