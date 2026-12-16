<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function fakeMedia(string $disk = 'public'): void
    {
        config(['portal.media.disk' => $disk]);

        if (! config("filesystems.disks.{$disk}")) {
            config([
                "filesystems.disks.{$disk}" => [
                    'driver' => 'local',
                    'root' => storage_path('framework/testing/disks/'.$disk),
                    'url' => 'http://localhost/'.$disk,
                    'visibility' => 'public',
                    'throw' => false,
                ],
            ]);
        }

        Storage::fake($disk, [
            'driver' => 'local',
            'url' => 'http://localhost/'.$disk,
        ]);
    }

    private function fakeImage(string $name): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_admin_can_manage_posts_with_configured_disk_search_and_unique_slug(): void
    {
        $this->fakeMedia('uploads');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.posts.create', ['type' => 'berita']))
            ->assertOk()
            ->assertSee('Tambah Konten');

        $response = $this->actingAs($admin)->post(route('admin.posts.store'), [
            'type' => Post::TYPE_BERITA,
            'title' => 'Berita Uji Coba',
            'slug' => 'berita-uji-coba',
            'excerpt' => 'Ringkasan berita uji coba.',
            'content' => "Paragraf pertama.\n\nParagraf kedua.",
            'category' => 'Kampus',
            'remove_image' => '0',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => '2026-05-01T08:00',
            'image' => $this->fakeImage('berita.png'),
        ]);

        $response->assertRedirect(route('admin.posts.index', ['type' => Post::TYPE_BERITA]));

        $post = Post::query()->where('slug', 'berita-uji-coba')->firstOrFail();

        $this->assertSame($admin->id, $post->user_id);
        $this->assertStringStartsWith('portal/posts/', $post->image);
        Storage::disk('uploads')->assertExists($post->image);

        $this->actingAs($admin)
            ->get(route('admin.posts.edit', $post))
            ->assertOk()
            ->assertSee('Edit Konten')
            ->assertSee('Berita Uji Coba');

        $this->actingAs($admin)
            ->from(route('admin.posts.create'))
            ->post(route('admin.posts.store'), [
                'type' => Post::TYPE_BERITA,
                'title' => 'Judul Dengan Slug Ganda',
                'slug' => 'berita-uji-coba',
                'content' => 'Isi konten.',
                'status' => Post::STATUS_DRAFT,
            ])
            ->assertSessionHasErrors('slug');

        Post::factory()->create([
            'title' => 'Konten Lain Tanpa Kata Kunci',
            'slug' => 'konten-lain-tanpa-kata-kunci',
            'type' => Post::TYPE_BERITA,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.posts.index', ['q' => 'Uji Coba']))
            ->assertOk()
            ->assertSee('Berita Uji Coba')
            ->assertDontSee('Konten Lain Tanpa Kata Kunci');

        $oldImage = $post->image;

        $update = $this->actingAs($admin)->put(route('admin.posts.update', $post), [
            'type' => Post::TYPE_BERITA,
            'title' => 'Berita Uji Coba Diperbarui',
            'slug' => 'berita-uji-coba',
            'excerpt' => 'Ringkasan diperbarui.',
            'content' => 'Isi konten diperbarui.',
            'category' => 'Prestasi',
            'remove_image' => '0',
            'status' => Post::STATUS_DRAFT,
            'published_at' => '',
            'image' => $this->fakeImage('berita-baru.png'),
        ]);

        $update->assertRedirect(route('admin.posts.index', ['type' => Post::TYPE_BERITA]));

        $post->refresh();

        $this->assertSame('Berita Uji Coba Diperbarui', $post->title);
        $this->assertSame(Post::STATUS_DRAFT, $post->status);
        $this->assertNotSame($oldImage, $post->image);
        Storage::disk('uploads')->assertMissing($oldImage);
        Storage::disk('uploads')->assertExists($post->image);

        $newImage = $post->image;

        $this->actingAs($admin)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index', ['type' => Post::TYPE_BERITA]));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('uploads')->assertMissing($newImage);
    }

    public function test_editor_can_manage_posts(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.posts.store'), [
            'type' => Post::TYPE_PENGUMUMAN,
            'title' => 'Pengumuman Editor',
            'slug' => 'pengumuman-editor',
            'excerpt' => 'Ringkasan pengumuman.',
            'content' => 'Isi pengumuman editor.',
            'status' => Post::STATUS_DRAFT,
        ])->assertRedirect(route('admin.posts.index', ['type' => Post::TYPE_PENGUMUMAN]));

        $post = Post::query()->where('slug', 'pengumuman-editor')->firstOrFail();
        $this->assertSame($editor->id, $post->user_id);

        $this->actingAs($editor)
            ->put(route('admin.posts.update', $post), [
                'type' => Post::TYPE_PENGUMUMAN,
                'title' => 'Pengumuman Editor Diperbarui',
                'slug' => 'pengumuman-editor',
                'excerpt' => 'Ringkasan pengumuman.',
                'content' => 'Isi pengumuman editor diperbarui.',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => '',
            ])->assertRedirect(route('admin.posts.index', ['type' => Post::TYPE_PENGUMUMAN]));

        $post->refresh();

        $this->assertSame('Pengumuman Editor Diperbarui', $post->title);
        $this->assertSame(Post::STATUS_PUBLISHED, $post->status);
        $this->assertNotNull($post->published_at);

        $this->actingAs($editor)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index', ['type' => Post::TYPE_PENGUMUMAN]));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_admin_can_manage_pages_including_sambutan_and_profile_meta(): void
    {
        $this->fakeMedia();

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.pages.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.pages.store'), [
            'title' => 'Sambutan Pimpinan',
            'slug' => 'sambutan',
            'content' => "Paragraf satu.\n\nParagraf dua.",
            'is_published' => '1',
            'nama' => 'Dr. Uji Coba, M.T.',
            'jabatan' => 'Direktur',
            'kutipan' => 'Kutipan pimpinan uji.',
            'remove_foto' => '0',
            'foto' => $this->fakeImage('pimpinan.png'),
        ])->assertRedirect(route('admin.pages.index'));

        $sambutan = Page::query()->where('slug', 'sambutan')->firstOrFail();

        $this->assertSame('Dr. Uji Coba, M.T.', $sambutan->meta['nama']);
        $this->assertSame('Direktur', $sambutan->meta['jabatan']);
        $this->assertStringStartsWith('portal/pages/', $sambutan->meta['foto']);
        Storage::disk('public')->assertExists($sambutan->meta['foto']);

        $this->actingAs($admin)
            ->get(route('admin.pages.edit', $sambutan))
            ->assertOk()
            ->assertSee('Konten Sambutan Pimpinan')
            ->assertSee('Dr. Uji Coba, M.T.');

        $this->actingAs($admin)
            ->from(route('admin.pages.create'))
            ->post(route('admin.pages.store'), [
                'title' => 'Sambutan Ganda',
                'slug' => 'sambutan',
                'content' => 'Isi.',
                'is_published' => '1',
            ])
            ->assertSessionHasErrors('slug');

        $oldFoto = $sambutan->meta['foto'];

        $this->actingAs($admin)->put(route('admin.pages.update', $sambutan), [
            'title' => 'Sambutan Pimpinan',
            'slug' => 'sambutan',
            'content' => "Paragraf pembaruan.\n\nParagraf kedua pembaruan.",
            'is_published' => '0',
            'nama' => 'Dr. Uji Coba, M.T.',
            'jabatan' => 'Direktur Utama',
            'kutipan' => 'Kutipan pembaruan.',
            'remove_foto' => '1',
        ])->assertRedirect(route('admin.pages.index'));

        $sambutan->refresh();

        $this->assertFalse($sambutan->is_published);
        $this->assertNull($sambutan->meta['foto']);
        $this->assertSame('Direktur Utama', $sambutan->meta['jabatan']);
        Storage::disk('public')->assertMissing($oldFoto);

        $this->actingAs($admin)->post(route('admin.pages.store'), [
            'title' => 'Profil Institusi',
            'slug' => 'profil',
            'content' => 'Visi institusi dari database.',
            'is_published' => '1',
            'misi' => "Misi pertama.\nMisi kedua.",
            'nilai' => "Integritas | Menjunjung kejujuran.\nKolaborasi | Bekerja sama.",
            'sejarah' => "Paragraf sejarah satu.\n\nParagraf sejarah dua.",
            'pimpinan' => "Dr. A | Direktur\nIr. B | Wakil Direktur",
        ])->assertRedirect(route('admin.pages.index'));

        $profile = Page::query()->where('slug', 'profil')->firstOrFail();

        $this->assertSame(['Misi pertama.', 'Misi kedua.'], $profile->meta['misi']);
        $this->assertSame('Integritas', $profile->meta['nilai'][0]['nama']);
        $this->assertSame('Menjunjung kejujuran.', $profile->meta['nilai'][0]['deskripsi']);
        $this->assertCount(2, $profile->meta['sejarah']);
        $this->assertSame('Wakil Direktur', $profile->meta['pimpinan'][1]['jabatan']);

        $this->actingAs($admin)
            ->get(route('admin.pages.edit', $profile))
            ->assertOk()
            ->assertSee('Konten Profil Institusi');

        $this->actingAs($admin)
            ->get(route('admin.pages.index', ['q' => 'Profil']))
            ->assertOk()
            ->assertSee('Profil Institusi');

        $this->actingAs($admin)->put(route('admin.pages.update', $profile), [
            'title' => 'Profil Institusi Diperbarui',
            'slug' => 'profil',
            'content' => 'Visi diperbarui.',
            'is_published' => '1',
            'misi' => 'Misi diperbarui.',
            'nilai' => 'Integritas | Diperbarui.',
            'sejarah' => 'Sejarah diperbarui.',
            'pimpinan' => 'Dr. A | Direktur',
        ])->assertRedirect(route('admin.pages.index'));

        $profile->refresh();
        $this->assertSame('Profil Institusi Diperbarui', $profile->title);
        $this->assertSame('Visi diperbarui.', $profile->content);

        $this->actingAs($admin)
            ->delete(route('admin.pages.destroy', $profile))
            ->assertRedirect(route('admin.pages.index'));

        $this->assertDatabaseMissing('pages', ['id' => $profile->id]);
    }

    public function test_admin_can_manage_hero_slides(): void
    {
        $this->fakeMedia();

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.hero-slides.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.hero-slides.store'), [
            'eyebrow' => 'Sorotan Uji',
            'title' => 'Hero Slide Uji',
            'description' => 'Deskripsi hero slide uji.',
            'button_text' => 'Lihat',
            'button_url' => '/program-studi',
            'remove_image' => '0',
            'is_active' => '1',
            'sort_order' => '2',
            'image' => $this->fakeImage('hero.png'),
        ])->assertRedirect(route('admin.hero-slides.index'));

        $slide = HeroSlide::query()->where('title', 'Hero Slide Uji')->firstOrFail();
        $oldImage = $slide->image;
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($admin)
            ->get(route('admin.hero-slides.edit', $slide))
            ->assertOk()
            ->assertSee('Hero Slide Uji');

        $this->actingAs($admin)->put(route('admin.hero-slides.update', $slide), [
            'eyebrow' => 'Sorotan Diperbarui',
            'title' => 'Hero Slide Uji Diperbarui',
            'description' => 'Deskripsi diperbarui.',
            'button_text' => 'Baca',
            'button_url' => '/berita',
            'remove_image' => '0',
            'is_active' => '0',
            'sort_order' => '5',
        ])->assertRedirect(route('admin.hero-slides.index'));

        $slide->refresh();
        $this->assertSame('Hero Slide Uji Diperbarui', $slide->title);
        $this->assertFalse($slide->is_active);
        $this->assertSame(5, $slide->sort_order);
        $this->assertSame($oldImage, $slide->image);
        $this->assertStringContainsString('Hero Slide Uji Diperbarui', $this->actingAs($admin)->get(route('admin.hero-slides.index', ['q' => 'Diperbarui']))->getContent());

        $this->actingAs($admin)
            ->delete(route('admin.hero-slides.destroy', $slide))
            ->assertRedirect(route('admin.hero-slides.index'));

        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        Storage::disk('public')->assertMissing($oldImage);
    }

    public function test_admin_can_manage_study_programs_and_facilities(): void
    {
        $this->fakeMedia();

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.study-programs.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.facilities.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'name' => 'Teknik Komputer Uji',
            'slug' => 'teknik-komputer-uji',
            'degree' => 'D4',
            'accreditation' => 'A',
            'description' => 'Deskripsi program studi uji.',
            'remove_image' => '0',
            'is_active' => '1',
            'sort_order' => '3',
            'image' => $this->fakeImage('program.png'),
        ])->assertRedirect(route('admin.study-programs.index'));

        $program = StudyProgram::query()->where('slug', 'teknik-komputer-uji')->firstOrFail();
        $programImage = $program->image;
        Storage::disk('public')->assertExists($programImage);

        $this->actingAs($admin)
            ->from(route('admin.study-programs.create'))
            ->post(route('admin.study-programs.store'), [
                'name' => 'Program Ganda',
                'slug' => 'teknik-komputer-uji',
                'degree' => 'D3',
                'description' => 'Deskripsi.',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('slug');

        $this->flushSession();

        $this->actingAs($admin)
            ->get(route('admin.study-programs.edit', $program))
            ->assertOk()
            ->assertSee('Teknik Komputer Uji');

        $this->actingAs($admin)->put(route('admin.study-programs.update', $program), [
            'name' => 'Teknik Komputer Uji Diperbarui',
            'slug' => 'teknik-komputer-uji',
            'degree' => 'D4',
            'accreditation' => 'A',
            'description' => 'Deskripsi program studi diperbarui.',
            'remove_image' => '0',
            'is_active' => '1',
            'sort_order' => '4',
        ])->assertRedirect(route('admin.study-programs.index'));

        $program->refresh();
        $this->assertSame('Teknik Komputer Uji Diperbarui', $program->name);
        $this->assertSame($programImage, $program->image);

        $this->actingAs($admin)
            ->get(route('admin.study-programs.index', ['q' => 'Komputer Uji']))
            ->assertOk()
            ->assertSee('Teknik Komputer Uji Diperbarui');

        $this->actingAs($admin)
            ->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing($programImage);

        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Laboratorium Uji',
            'slug' => 'laboratorium-uji',
            'description' => 'Deskripsi fasilitas uji.',
            'remove_image' => '0',
            'is_active' => '1',
            'sort_order' => '1',
            'image' => $this->fakeImage('fasilitas.png'),
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('slug', 'laboratorium-uji')->firstOrFail();
        $facilityImage = $facility->image;

        $this->actingAs($admin)
            ->from(route('admin.facilities.create'))
            ->post(route('admin.facilities.store'), [
                'name' => 'Fasilitas Ganda',
                'slug' => 'laboratorium-uji',
                'description' => 'Deskripsi.',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('slug');

        $this->flushSession();

        $this->actingAs($admin)
            ->get(route('admin.facilities.edit', $facility))
            ->assertOk()
            ->assertSee('Laboratorium Uji');

        $this->actingAs($admin)->put(route('admin.facilities.update', $facility), [
            'name' => 'Laboratorium Uji Diperbarui',
            'slug' => 'laboratorium-uji',
            'description' => 'Deskripsi fasilitas diperbarui.',
            'remove_image' => '0',
            'is_active' => '0',
            'sort_order' => '2',
        ])->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $this->assertSame('Laboratorium Uji Diperbarui', $facility->name);
        $this->assertFalse($facility->is_active);
        $this->assertSame($facilityImage, $facility->image);

        $this->actingAs($admin)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk('public')->assertMissing($facilityImage);
    }

    public function test_admin_can_manage_testimonials_and_galleries(): void
    {
        $this->fakeMedia();

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.testimonials.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.galleries.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.testimonials.store'), [
            'name' => 'Nadia Uji',
            'role' => 'Alumni Uji',
            'quote' => 'Kutipan testimoni uji coba.',
            'remove_photo' => '0',
            'is_active' => '1',
            'sort_order' => '2',
            'photo' => $this->fakeImage('testimoni.png'),
        ])->assertRedirect(route('admin.testimonials.index'));

        $testimonial = Testimonial::query()->where('name', 'Nadia Uji')->firstOrFail();
        $oldPhoto = $testimonial->photo;
        Storage::disk('public')->assertExists($oldPhoto);

        $this->actingAs($admin)
            ->get(route('admin.testimonials.edit', $testimonial))
            ->assertOk()
            ->assertSee('Nadia Uji');

        $this->actingAs($admin)->put(route('admin.testimonials.update', $testimonial), [
            'name' => 'Nadia Uji Diperbarui',
            'role' => 'Alumni Uji',
            'quote' => 'Kutipan testimoni diperbarui.',
            'remove_photo' => '1',
            'is_active' => '1',
            'sort_order' => '3',
        ])->assertRedirect(route('admin.testimonials.index'));

        $testimonial->refresh();
        $this->assertSame('Nadia Uji Diperbarui', $testimonial->name);
        $this->assertNull($testimonial->photo);
        Storage::disk('public')->assertMissing($oldPhoto);

        $this->actingAs($admin)
            ->get(route('admin.testimonials.index', ['q' => 'Nadia Uji']))
            ->assertOk()
            ->assertSee('Nadia Uji Diperbarui');

        $this->actingAs($admin)
            ->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);

        $this->actingAs($admin)
            ->from(route('admin.galleries.create'))
            ->post(route('admin.galleries.store'), [
                'title' => 'Galeri Tanpa Gambar',
                'slug' => 'galeri-tanpa-gambar',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('image');

        $this->actingAs($admin)->post(route('admin.galleries.store'), [
            'title' => 'Galeri Kegiatan Uji',
            'slug' => 'galeri-kegiatan-uji',
            'category' => 'Kegiatan',
            'description' => 'Deskripsi galeri uji.',
            'is_active' => '1',
            'sort_order' => '1',
            'image' => $this->fakeImage('galeri.png'),
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::query()->where('slug', 'galeri-kegiatan-uji')->firstOrFail();
        $oldGalleryImage = $gallery->image;
        Storage::disk('public')->assertExists($oldGalleryImage);

        $this->actingAs($admin)
            ->get(route('admin.galleries.edit', $gallery))
            ->assertOk()
            ->assertSee('Galeri Kegiatan Uji');

        $this->actingAs($admin)->put(route('admin.galleries.update', $gallery), [
            'title' => 'Galeri Kegiatan Uji Diperbarui',
            'slug' => 'galeri-kegiatan-uji',
            'category' => 'Prestasi',
            'description' => 'Deskripsi galeri diperbarui.',
            'is_active' => '1',
            'sort_order' => '2',
            'image' => $this->fakeImage('galeri-baru.png'),
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery->refresh();
        $this->assertSame('Galeri Kegiatan Uji Diperbarui', $gallery->title);
        $this->assertNotSame($oldGalleryImage, $gallery->image);
        Storage::disk('public')->assertMissing($oldGalleryImage);
        Storage::disk('public')->assertExists($gallery->image);

        $this->actingAs($admin)
            ->get(route('admin.galleries.index', ['q' => 'Galeri Kegiatan Uji']))
            ->assertOk()
            ->assertSee('Galeri Kegiatan Uji Diperbarui');

        $newGalleryImage = $gallery->image;

        $this->actingAs($admin)
            ->delete(route('admin.galleries.destroy', $gallery))
            ->assertRedirect(route('admin.galleries.index'));

        $this->assertDatabaseMissing('galleries', ['id' => $gallery->id]);
        Storage::disk('public')->assertMissing($newGalleryImage);
    }

    public function test_admin_can_manage_site_links(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.site-links.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.site-links.store'), [
            'label' => 'SIAKAD Uji',
            'url' => 'https://siakad.example.test',
            'is_active' => '1',
            'sort_order' => '1',
        ])->assertRedirect(route('admin.site-links.index'));

        $link = SiteLink::query()->where('label', 'SIAKAD Uji')->firstOrFail();
        $this->assertSame('https://siakad.example.test', $link->url);

        $this->actingAs($admin)
            ->get(route('admin.site-links.edit', $link))
            ->assertOk()
            ->assertSee('SIAKAD Uji');

        $this->actingAs($admin)->put(route('admin.site-links.update', $link), [
            'label' => 'SIAKAD Uji Diperbarui',
            'url' => '#',
            'is_active' => '0',
            'sort_order' => '5',
        ])->assertRedirect(route('admin.site-links.index'));

        $link->refresh();
        $this->assertSame('SIAKAD Uji Diperbarui', $link->label);
        $this->assertSame('#', $link->url);
        $this->assertFalse($link->is_active);
        $this->assertSame(5, $link->sort_order);

        $this->actingAs($admin)
            ->get(route('admin.site-links.index', ['q' => 'Siakad Uji']))
            ->assertOk()
            ->assertSee('SIAKAD Uji Diperbarui');

        $this->actingAs($admin)
            ->delete(route('admin.site-links.destroy', $link))
            ->assertRedirect(route('admin.site-links.index'));

        $this->assertDatabaseMissing('site_links', ['id' => $link->id]);
    }

    public function test_admin_can_manage_users_with_password_hashing_and_policy(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'Editor.Baru@Example.com',
            'role' => User::ROLE_EDITOR,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'editor.baru@example.com')->firstOrFail();
        $originalHash = $user->password;

        $this->assertSame(User::ROLE_EDITOR, $user->role);
        $this->assertNotSame('rahasia123', $originalHash);
        $this->assertTrue(Hash::check('rahasia123', $originalHash));

        $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => 'Email Ganda',
                'email' => 'editor.baru@example.com',
                'role' => User::ROLE_EDITOR,
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertSessionHasErrors('email');

        $this->flushSession();

        $this->actingAs($admin)
            ->get(route('admin.users.edit', $user))
            ->assertOk()
            ->assertSee('Editor Baru');

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Editor Baru Diperbarui',
            'email' => 'editor.baru@example.com',
            'role' => User::ROLE_ADMIN,
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertSame('Editor Baru Diperbarui', $user->name);
        $this->assertSame(User::ROLE_ADMIN, $user->role);
        $this->assertSame($originalHash, $user->password);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => 'Editor Baru']))
            ->assertOk()
            ->assertSee('Editor Baru Diperbarui');

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertForbidden();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
