<?php
declare(strict_types=1);

/**
 * Data simples (sem BD) para marcas e carros.
 * Edita aqui para adicionar/remover marcas/carros.
 */

require_once __DIR__ . '/../site/app.php';

function carshop_brands(): array
{
    return [
        ['slug' => 'audi', 'name' => 'Audi'],
        ['slug' => 'bmw', 'name' => 'BMW'],
        ['slug' => 'mercedes-benz', 'name' => 'Mercedes-Benz'],
        ['slug' => 'volkswagen', 'name' => 'Volkswagen'],
        ['slug' => 'toyota', 'name' => 'Toyota'],
        ['slug' => 'honda', 'name' => 'Honda'],
        ['slug' => 'ford', 'name' => 'Ford'],
        ['slug' => 'renault', 'name' => 'Renault'],
        ['slug' => 'peugeot', 'name' => 'Peugeot'],
        ['slug' => 'tesla', 'name' => 'Tesla'],
    ];
}

function carshop_cars(): array
{
    // Nota: neste projeto só existe uma imagem em img/. Usa-se como placeholder.
    $img = carshop_base_path() . '/img/banner-img.png';

    return [
        ['id' => 'audi-a3', 'brand' => 'audi', 'model' => 'A3', 'image' => $img],
        ['id' => 'audi-a4', 'brand' => 'audi', 'model' => 'A4', 'image' => $img],
        ['id' => 'audi-q3', 'brand' => 'audi', 'model' => 'Q3', 'image' => $img],
        ['id' => 'audi-q5', 'brand' => 'audi', 'model' => 'Q5', 'image' => $img],

        ['id' => 'bmw-serie-1', 'brand' => 'bmw', 'model' => 'Série 1', 'image' => $img],
        ['id' => 'bmw-serie-3', 'brand' => 'bmw', 'model' => 'Série 3', 'image' => $img],
        ['id' => 'bmw-x1', 'brand' => 'bmw', 'model' => 'X1', 'image' => $img],
        ['id' => 'bmw-x3', 'brand' => 'bmw', 'model' => 'X3', 'image' => $img],

        ['id' => 'mercedes-classe-a', 'brand' => 'mercedes-benz', 'model' => 'Classe A', 'image' => $img],
        ['id' => 'mercedes-classe-c', 'brand' => 'mercedes-benz', 'model' => 'Classe C', 'image' => $img],
        ['id' => 'mercedes-gla', 'brand' => 'mercedes-benz', 'model' => 'GLA', 'image' => $img],
        ['id' => 'mercedes-glc', 'brand' => 'mercedes-benz', 'model' => 'GLC', 'image' => $img],

        ['id' => 'vw-golf', 'brand' => 'volkswagen', 'model' => 'Golf', 'image' => $img],
        ['id' => 'vw-polo', 'brand' => 'volkswagen', 'model' => 'Polo', 'image' => $img],
        ['id' => 'vw-t-roc', 'brand' => 'volkswagen', 'model' => 'T-Roc', 'image' => $img],
        ['id' => 'vw-tiguan', 'brand' => 'volkswagen', 'model' => 'Tiguan', 'image' => $img],

        ['id' => 'toyota-yaris', 'brand' => 'toyota', 'model' => 'Yaris', 'image' => $img],
        ['id' => 'toyota-corolla', 'brand' => 'toyota', 'model' => 'Corolla', 'image' => $img],
        ['id' => 'toyota-c-hr', 'brand' => 'toyota', 'model' => 'C-HR', 'image' => $img],
        ['id' => 'toyota-rav4', 'brand' => 'toyota', 'model' => 'RAV4', 'image' => $img],

        ['id' => 'honda-civic', 'brand' => 'honda', 'model' => 'Civic', 'image' => $img],
        ['id' => 'honda-jazz', 'brand' => 'honda', 'model' => 'Jazz', 'image' => $img],
        ['id' => 'honda-hr-v', 'brand' => 'honda', 'model' => 'HR-V', 'image' => $img],
        ['id' => 'honda-crv', 'brand' => 'honda', 'model' => 'CR-V', 'image' => $img],

        ['id' => 'ford-fiesta', 'brand' => 'ford', 'model' => 'Fiesta', 'image' => $img],
        ['id' => 'ford-focus', 'brand' => 'ford', 'model' => 'Focus', 'image' => $img],
        ['id' => 'ford-puma', 'brand' => 'ford', 'model' => 'Puma', 'image' => $img],
        ['id' => 'ford-kuga', 'brand' => 'ford', 'model' => 'Kuga', 'image' => $img],

        ['id' => 'renault-clio', 'brand' => 'renault', 'model' => 'Clio', 'image' => $img],
        ['id' => 'renault-megane', 'brand' => 'renault', 'model' => 'Mégane', 'image' => $img],
        ['id' => 'renault-captur', 'brand' => 'renault', 'model' => 'Captur', 'image' => $img],
        ['id' => 'renault-kadjar', 'brand' => 'renault', 'model' => 'Kadjar', 'image' => $img],

        ['id' => 'peugeot-208', 'brand' => 'peugeot', 'model' => '208', 'image' => $img],
        ['id' => 'peugeot-308', 'brand' => 'peugeot', 'model' => '308', 'image' => $img],
        ['id' => 'peugeot-2008', 'brand' => 'peugeot', 'model' => '2008', 'image' => $img],
        ['id' => 'peugeot-3008', 'brand' => 'peugeot', 'model' => '3008', 'image' => $img],

        ['id' => 'tesla-model-3', 'brand' => 'tesla', 'model' => 'Model 3', 'image' => $img],
        ['id' => 'tesla-model-y', 'brand' => 'tesla', 'model' => 'Model Y', 'image' => $img],
        ['id' => 'tesla-model-s', 'brand' => 'tesla', 'model' => 'Model S', 'image' => $img],
        ['id' => 'tesla-model-x', 'brand' => 'tesla', 'model' => 'Model X', 'image' => $img],
    ];
}

function carshop_brand_by_slug(string $slug): ?array
{
    foreach (carshop_brands() as $brand) {
        if ($brand['slug'] === $slug) {
            return $brand;
        }
    }

    return null;
}

function carshop_car_by_id(string $id): ?array
{
    foreach (carshop_cars() as $car) {
        if ($car['id'] === $id) {
            return $car;
        }
    }

    return null;
}

function carshop_cars_by_brand(string $brandSlug): array
{
    $out = [];
    foreach (carshop_cars() as $car) {
        if ($car['brand'] === $brandSlug) {
            $out[] = $car;
        }
    }

    return $out;
}
