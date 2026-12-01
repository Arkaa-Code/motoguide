<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuideAndAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_filter_and_read_maintenance_guides(): void
    {
        $user = User::create([
            'name' => 'Pengguna',
            'email' => 'pengguna@example.test',
            'password' => 'password123',
        ]);
        $oil = Category::create(['name' => 'Oli Mesin', 'slug' => 'oli-mesin']);
        $brakes = Category::create(['name' => 'Rem', 'slug' => 'rem']);
        $oilArticle = Article::create([
            'category_id' => $oil->id,
            'title' => 'Rawat oli',
            'slug' => 'rawat-oli',
            'content' => 'Ganti oli sesuai buku manual.',
        ]);
        Article::create([
            'category_id' => $brakes->id,
            'title' => 'Rawat rem',
            'slug' => 'rawat-rem',
            'content' => 'Periksa kampas rem.',
        ]);

        $this->actingAs($user)
            ->get(route('guides.index', ['kategori' => 'oli-mesin']))
            ->assertOk()
            ->assertSee('Rawat oli')
            ->assertDontSee('Rawat rem');

        $this->get(route('guides.show', $oilArticle->slug))
            ->assertOk()
            ->assertSee('Ganti oli sesuai buku manual.');
    }

    public function test_only_admins_can_manage_articles_categories_and_view_users(): void
    {
        $regularUser = User::create([
            'name' => 'Pengguna',
            'email' => 'pengguna@example.test',
            'password' => 'password123',
        ]);
        $category = Category::create(['name' => 'Oli Mesin', 'slug' => 'oli-mesin']);

        $this->actingAs($regularUser)
            ->get(route('admin.articles.index'))
            ->assertForbidden();

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.articles.store'), [
                'category_id' => $category->id,
                'title' => 'Panduan oli',
                'content' => 'Konten panduan.',
            ])
            ->assertRedirect(route('admin.articles.index'));

        $article = Article::firstOrFail();
        $this->assertSame('panduan-oli', $article->slug);

        $this->put(route('admin.articles.update', $article), [
            'category_id' => $category->id,
            'title' => 'Panduan oli terbaru',
            'content' => 'Konten yang diperbarui.',
        ])->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'title' => 'Panduan oli terbaru']);

        $this->post(route('admin.categories.store'), ['name' => 'Kelistrikan'])
            ->assertRedirect(route('admin.categories.index'));
        $newCategory = Category::where('slug', 'kelistrikan')->firstOrFail();
        $this->put(route('admin.categories.update', $newCategory), ['name' => 'Sistem Kelistrikan'])
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'id' => $newCategory->id,
            'name' => 'Sistem Kelistrikan',
            'slug' => 'sistem-kelistrikan',
        ]);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertSessionHasErrors('category');
        $this->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));
        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));
        $this->delete(route('admin.categories.destroy', $newCategory))
            ->assertRedirect(route('admin.categories.index'));

        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('pengguna@example.test');
    }

    public function test_database_seeder_creates_eight_topics_and_can_run_more_than_once(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('categories', 8);
        $this->assertDatabaseCount('articles', 8);
        $this->assertDatabaseHas('articles', ['slug' => 'kapan-dan-bagaimana-mengganti-oli-mesin-motor']);
        $this->assertDatabaseHas('articles', ['slug' => 'memeriksa-filter-udara-dan-menjaga-aliran-udara-mesin']);
    }
}
