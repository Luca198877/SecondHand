<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    
        
public function definition(): array
{
    $categories = [
        'Abbigliamento' => [
            'Man' => 'https://source.unsplash.com/random/300x300/?mens-clothing',
            'Woman' => 'https://source.unsplash.com/random/300x300/?womens-clothing',
            'Child' => 'https://source.unsplash.com/random/300x300/?kids-clothing',
        ],
        'Scarpe' => [
            'Man' => 'https://source.unsplash.com/random/300x300/?mens-shoes',
            'Woman' => 'https://source.unsplash.com/random/300x300/?womens-shoes',
            'Child' => 'https://source.unsplash.com/random/300x300/?kids-shoes',
        ],
        'Accessori' => [
            'Man' => 'https://source.unsplash.com/random/300x300/?mens-accessories',
            'Woman' => 'https://source.unsplash.com/random/300x300/?womens-accessories',
            'Child' => 'https://source.unsplash.com/random/300x300/?kids-accessories',
        ],
    ];

    // Seleziona una categoria principale casuale
    $mainCategory = $this->faker->randomElement(array_keys($categories));

    // Seleziona una sottocategoria casuale
    $subCategory = $this->faker->randomElement(array_keys($categories[$mainCategory]));

    // Ottieni l'immagine corrispondente
    $image = $categories[$mainCategory][$subCategory];

    return [
        'product_image' => $image, // Immagine corrispondente alla categoria e sottocategoria
        'brand' => $this->faker->randomElement([
            'Nike', 'Adidas', 'Puma', 'Gucci', 'Prada', 
            'Louis Vuitton', 'Chanel', 'Versace', 'Armani', 'Zara',
            'H&M', 'Uniqlo', 'Levi\'s', 'Tommy Hilfiger', 'Calvin Klein',
            'Balenciaga', 'Burberry', 'Dolce & Gabbana', 'Fendi', 'Givenchy'
        ]), // Marchio casuale
        'model' => $this->faker->word(), // Modello casuale
        'category' => $mainCategory, // Categoria principale
        'subcategory' => $subCategory, // Sottocategoria
        'price' => $this->faker->randomFloat(2, 10, 999.99), // Prezzo casuale tra 10 e 999.99
    ];
}
    }
// This factory generates products with a random image based on the category and subcategory.
