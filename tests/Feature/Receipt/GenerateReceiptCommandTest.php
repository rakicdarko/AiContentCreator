<?php

declare(strict_types=1);

namespace Tests\Feature\Receipt;

use App\Ai\Agents\ReceiptGeneratorAgent;
use Laravel\Ai\Image;
use Tests\TestCase;

class GenerateReceiptCommandTest extends TestCase
{
    public function test_it_outputs_generated_receipt_json_without_image(): void
    {
        ReceiptGeneratorAgent::fake([
            [
                'title' => 'Mushroom Risotto',
                'description' => 'Creamy risotto with mushrooms and parmesan.',
                'ingredients' => ['arborio rice', 'mushrooms', 'parmesan', 'vegetable stock'],
                'instructions' => 'Toast rice, add stock gradually, and finish with cheese.',
                'tags' => ['risotto', 'mushroom', 'comfort-food'],
                'prep_time' => 12,
                'cook_time' => 30,
                'servings' => 2,
                'is_published' => false,
            ],
        ]);

        Image::fake()->preventStrayImages();

        $this->artisan('receipt:generate mushroom risotto')
            ->expectsOutputToContain('"title": "Mushroom Risotto"')
            ->expectsOutputToContain('"is_published": false')
            ->doesntExpectOutputToContain('"image":')
            ->assertSuccessful();

        Image::assertNothingGenerated();
    }

    public function test_it_outputs_generated_receipt_json_with_image_when_flag_is_set(): void
    {
        ReceiptGeneratorAgent::fake([
            [
                'title' => 'Avocado Toast',
                'description' => 'Crisp toast topped with seasoned avocado.',
                'ingredients' => ['sourdough bread', 'avocado', 'lemon juice', 'salt'],
                'instructions' => 'Toast bread, mash avocado, season, and serve.',
                'tags' => ['breakfast', 'toast', 'quick'],
                'prep_time' => 5,
                'cook_time' => 3,
                'servings' => 1,
                'is_published' => false,
            ],
        ]);

        Image::fake(['fake-base64-image']);

        $this->artisan('receipt:generate "avocado toast" --image')
            ->expectsOutputToContain('"title": "Avocado Toast"')
            ->expectsOutputToContain('"image":')
            ->assertSuccessful();

        Image::assertGenerated(fn () => true);
    }
}
