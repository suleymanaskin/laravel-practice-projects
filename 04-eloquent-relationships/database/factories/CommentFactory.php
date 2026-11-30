<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'=>\App\Models\User::inRandomOrder()->first()->id,
            'post_id'=>\App\Models\Post::inRandomOrder()->first()->id,
            //'body'=>fake()->realText(150),
            // 'body' => fake()->realText(150), YERİNE ŞUNU KULLANIYORUZ:

            'body' => fake()->randomElement([
                'Bu makale gerçekten ufkumu açtı, teşekkürler.',
                'Anlatım biraz karmaşık geldi, daha basit bir örnek var mı?',
                'Tam olarak aradığım konuydu. Emeğinize sağlık.',
                'Hocam bu konunun devamı ne zaman gelecek?',
                'Ben bu yöntemi denedim ama bende hata verdi, yardımcı olabilir misiniz?',
                'Muazzam bir içerik, projelerimde hemen deneyeceğim.',
                'Bu konuda farklı düşünen var mı? Bence performans açısından riskli olabilir.'
            ]),
        ];
    }
}
