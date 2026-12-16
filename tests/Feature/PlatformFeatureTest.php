<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Dataset;
use App\Models\DataSource;
use App\Models\Feedback;
use App\Models\ImportHistory;
use App\Models\Indicator;
use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlatformFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_and_independent_product_lookup_are_available(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('SEHAT LAMPUNG')->assertSee('DATA SIMULASI');
        $this->get(route('education'))->assertOk()->assertSee('Cek KLIK');
        $this->get(route('product-check', ['q' => 'contoh produk']))
            ->assertOk()
            ->assertSee('TIDAK DIVERIFIKASI DI SITUS INI')
            ->assertSee('cekbpom.pom.go.id');
        $this->get(route('about'))->assertOk()->assertSee('bukan situs');
    }

    public function test_admin_login_and_authorization_require_an_admin_account(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $password = 'Very-Strong-Admin-Pass-2026';

        $admin->update(['password' => $password]);
        $this->post(route('login.store'), ['email' => $admin->email, 'password' => $password])
            ->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Selamat datang');

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
        $member = User::factory()->create([
            'is_admin' => false,
            'password' => 'Member-Strong-Password-2026',
        ]);
        $this->actingAs($member)->get(route('admin.dashboard'))->assertForbidden();
        auth()->logout();
        $this->post(route('login.store'), [
            'email' => $member->email,
            'password' => 'Member-Strong-Password-2026',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_create_update_and_delete_a_category(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $this->post(route('admin.resources.store', 'categories'), [
            'name' => 'Perlindungan Konsumen',
            'slug' => 'perlindungan-konsumen',
            'kind' => 'article',
            'description' => 'Materi edukasi.',
            'is_active' => '1',
        ])->assertRedirect();
        $category = Category::where('slug', 'perlindungan-konsumen')->firstOrFail();
        $this->assertTrue($category->is_active);

        $this->put(route('admin.resources.update', ['categories', $category->id]), [
            'name' => 'Hak Konsumen',
            'slug' => 'hak-konsumen',
            'kind' => 'article',
            'description' => 'Materi diperbarui.',
        ])->assertRedirect();
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Hak Konsumen', 'is_active' => false]);

        $this->delete(route('admin.resources.destroy', ['categories', $category->id]))->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_publish_an_article_and_public_search_finds_it(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::where('slug', 'keamanan-pangan')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.resources.store', 'articles'), [
            'title' => 'Memeriksa label pangan',
            'slug' => 'memeriksa-label-pangan',
            'category_id' => $category->id,
            'excerpt' => 'Panduan membaca label.',
            'body' => 'Periksa keterangan produk pada label dan sumber resminya.',
            'status' => 'published',
            'published_at' => now()->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        $this->assertDatabaseHas('articles', ['slug' => 'memeriksa-label-pangan', 'status' => 'published']);
        $this->get(route('education', ['q' => 'memeriksa label']))
            ->assertOk()
            ->assertSee('Memeriksa label pangan');
        $this->get(route('articles.show', 'memeriksa-label-pangan'))->assertOk()->assertSee('Periksa keterangan produk');

        $article = Article::where('slug', 'memeriksa-label-pangan')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.resources.update', ['articles', $article->id]), [
            'title' => 'Label produk yang mudah dipahami',
            'slug' => 'label-produk-mudah-dipahami',
            'category_id' => $category->id,
            'excerpt' => 'Panduan membaca label produk.',
            'body' => 'Periksa label dan kanal resmi.',
            'status' => 'draft',
        ])->assertRedirect();
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'status' => 'draft']);
        $this->delete(route('admin.resources.destroy', ['articles', $article->id]))->assertRedirect();
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_admin_can_create_update_and_delete_datasets_and_indicators(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $source = DataSource::firstOrFail();
        $category = Category::where('slug', 'pangan-aman')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.resources.store', 'datasets'), [
            'title' => 'Dataset pemeriksaan',
            'slug' => 'dataset-pemeriksaan',
            'data_source_id' => $source->id,
            'description' => 'Data dengan sumber tercatat.',
            'year' => 2025,
            'is_simulated' => '0',
            'status' => 'published',
        ])->assertRedirect();
        $dataset = Dataset::where('slug', 'dataset-pemeriksaan')->firstOrFail();
        $this->put(route('admin.resources.update', ['datasets', $dataset->id]), [
            'title' => 'Dataset pemeriksaan terbarui',
            'slug' => 'dataset-pemeriksaan',
            'data_source_id' => $source->id,
            'description' => 'Cakupan telah diperbarui.',
            'year' => 2025,
            'status' => 'published',
        ])->assertRedirect();
        $this->assertDatabaseHas('datasets', ['id' => $dataset->id, 'is_simulated' => false]);

        $this->post(route('admin.resources.store', 'indicators'), [
            'dataset_id' => $dataset->id,
            'category_id' => $category->id,
            'code' => 'uji-lampung',
            'name' => 'Jumlah hasil uji',
            'definition' => 'Jumlah sampel pada periode pelaporan.',
            'unit' => 'sampel',
            'aggregation' => 'sum',
        ])->assertRedirect();
        $indicator = Indicator::where('code', 'uji-lampung')->firstOrFail();
        $this->put(route('admin.resources.update', ['indicators', $indicator->id]), [
            'dataset_id' => $dataset->id,
            'category_id' => $category->id,
            'code' => 'uji-lampung',
            'name' => 'Total hasil uji',
            'definition' => 'Jumlah sampel yang tercatat.',
            'unit' => 'sampel',
            'aggregation' => 'sum',
        ])->assertRedirect();
        $this->assertDatabaseHas('indicators', ['id' => $indicator->id, 'name' => 'Total hasil uji']);

        $this->delete(route('admin.resources.destroy', ['datasets', $dataset->id]))->assertRedirect();
        $this->assertDatabaseMissing('indicators', ['id' => $indicator->id]);
    }

    public function test_admin_user_management_keeps_password_when_update_field_is_blank(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->post(route('admin.resources.store', 'admins'), [
            'name' => 'Admin konten',
            'email' => 'editor@example.test',
            'password' => 'Another-Strong-Password-2026',
            'is_admin' => '1',
        ])->assertRedirect();
        $editor = User::where('email', 'editor@example.test')->firstOrFail();
        $passwordHash = $editor->password;

        $editForm = $this->get(route('admin.resources.edit', ['admins', $editor->id]));
        $editForm->assertOk();
        $this->assertDoesNotMatchRegularExpression('/<input[^>]*name="password"[^>]*required/i', $editForm->getContent());
        $this->put(route('admin.resources.update', ['admins', $editor->id]), [
            'name' => 'Admin konten diperbarui',
            'email' => 'editor@example.test',
            'password' => '',
            'is_admin' => '1',
        ])->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $editor->id, 'name' => 'Admin konten diperbarui']);
        $this->assertSame($passwordHash, $editor->fresh()->password);
        $this->assertTrue(Hash::check('Another-Strong-Password-2026', $editor->fresh()->password));

        $this->delete(route('admin.resources.destroy', ['admins', $editor->id]))->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
    }

    public function test_dashboard_filters_by_year_region_and_category_and_exports_csv(): void
    {
        $metro = Region::where('slug', 'metro')->firstOrFail();
        $category = Category::where('slug', 'pangan-aman')->firstOrFail();
        $this->get(route('dashboard', ['year' => 2025, 'region' => $metro->id, 'category' => $category->id]))
            ->assertOk()
            ->assertSee('DATA SIMULASI')
            ->assertSee('Tren keracunan pangan belum tersedia.')
            ->assertSee('Metro')
            ->assertSee('Contoh jumlah sampel pangan');

        DataSource::where('name', 'Dataset simulasi internal')->firstOrFail()->update(['name' => '=1+1']);
        $export = $this->get(route('dashboard.export', ['year' => 2025, 'region' => $metro->id, 'category' => $category->id]));
        $export->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('DATA SIMULASI', $export->streamedContent());
        $this->assertStringContainsString('Metro', $export->streamedContent());
        $this->assertStringContainsString("'=1+1", $export->streamedContent());
    }

    public function test_csv_import_persists_provenance_and_rejects_bad_rows(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['is_admin' => true]);
        $source = DataSource::firstOrFail();
        $dataset = Dataset::create([
            'data_source_id' => $source->id,
            'title' => 'Dataset impor uji',
            'slug' => 'dataset-impor-uji',
            'description' => 'Dataset pengujian.',
            'is_simulated' => false,
            'status' => 'published',
        ]);
        $indicator = Indicator::create([
            'dataset_id' => $dataset->id,
            'code' => 'uji-kualitas',
            'name' => 'Indikator uji kualitas',
            'definition' => 'Jumlah hasil yang diuji.',
            'unit' => 'sampel',
        ]);
        $csv = implode("\n", [
            'indicator_code,region_slug,source_id,period_start,period_end,value,unit,definition,verification_status',
            "uji-kualitas,metro,{$source->id},2025-01-01,2025-12-31,12,sampel,\"Jumlah sampel pada periode ini\",verified",
            "uji-kualitas,unknown-region,{$source->id},2025-01-01,2025-12-31,3,sampel,\"Wilayah tidak valid\",verified",
        ]);

        $this->actingAs($admin)->post(route('admin.imports.store'), [
            'dataset_id' => $dataset->id,
            'file' => UploadedFile::fake()->createWithContent('indikator.csv', $csv),
        ])->assertRedirect(route('admin.imports.index'));

        $this->assertDatabaseHas('indicator_values', [
            'dataset_id' => $dataset->id,
            'indicator_id' => $indicator->id,
            'region_id' => Region::where('slug', 'metro')->value('id'),
            'data_source_id' => $source->id,
            'unit' => 'sampel',
            'verification_status' => 'verified',
        ]);
        $this->assertDatabaseHas('import_histories', ['status' => 'partial', 'rows_imported' => 1, 'rows_failed' => 1]);
        Storage::disk('local')->assertExists(ImportHistory::firstOrFail()->file_path);
        Storage::disk('local')->deleteDirectory('imports');
    }

    public function test_feedback_validation_and_admin_review(): void
    {
        $this->post(route('feedback.store'), ['subject' => 'Saran', 'message' => 'singkat'])
            ->assertSessionHasErrors(['message']);
        $this->post(route('feedback.store'), [
            'name' => 'Pengunjung',
            'subject' => 'Saran aksesibilitas',
            'message' => 'Tolong tambahkan deskripsi untuk elemen peta.',
        ])->assertSessionHasNoErrors();
        $feedbackId = Feedback::firstOrFail()->id;

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get(route('admin.resources.edit', ['feedbacks', $feedbackId]))->assertOk()->assertSee('Saran aksesibilitas');
    }
}
