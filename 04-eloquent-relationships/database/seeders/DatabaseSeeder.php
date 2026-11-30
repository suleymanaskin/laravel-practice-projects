<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Role;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Profile;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        Category::factory(6)->create();
        $roles = Role::factory(5)->create();

        User::factory()->create();
        User::factory()->create([
            'name' => 'Ayşe Demir',
            'email' => 'ayse@example.com',
        ]);
        User::factory(18)->create();
        $allUsers = User::all();
        foreach ($allUsers as $user) {
            
            // Kullanıcıya Bire-Bir (1:1) Profilini oluştur ve bağla
            \App\Models\Profile::factory()->create([
                'user_id' => $user->id
            ]);
            
            // Kullanıcıya Çoka-Çok (N:M) Rol Ataması Yap (attach metodu)
            // 'roles' değişkeninin (5 rol) içinden rastgele 1 veya 2 tanesini seçip kullanıcının üstüne yapıştırıyoruz.
            $user->roles()->attach(
                $roles->random(rand(1, 2))->pluck('id')->toArray()
            );
        }
         \App\Models\Post::factory(50)->create();
         \App\Models\Comment::factory(200)->create();    
    }

   

}
