<?php

namespace Tests\Feature;

use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PortalContentSeeder::class);
    }

    public function test_home_page_displays_public_sections(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Membangun Generasi Vokasi yang Unggul dan Berdaya Saing');
        $response->assertSee('Sambutan Pimpinan');
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Pengumuman');
        $response->assertSee('Galeri Kegiatan');
        $response->assertSee('Testimoni');
        $response->assertSee('Program Studi');
        $response->assertSee('Fasilitas');
    }

    public function test_profile_page_displays_vision_and_mission(): void
    {
        $response = $this->get('/profil');

        $response->assertOk();
        $response->assertSee('Politeknik Negeri Banjarmasin');
        $response->assertSee('Visi');
        $response->assertSee('Misi');
    }

    public function test_study_programs_page_lists_programs(): void
    {
        $response = $this->get('/program-studi');

        $response->assertOk();
        $response->assertSee('Program Studi Poliban');
        $response->assertSee('Teknik Informatika');
        $response->assertSee('Sistem Informasi Kota Cerdas');
    }

    public function test_facilities_page_lists_facilities(): void
    {
        $response = $this->get('/fasilitas');

        $response->assertOk();
        $response->assertSee('Fasilitas Kampus');
        $response->assertSee('Laboratorium Komputer');
        $response->assertSee('Perpustakaan');
    }

    public function test_news_index_displays_news_and_pagination(): void
    {
        $response = $this->get('/berita');

        $response->assertOk();
        $response->assertSee('Berita dan Kegiatan Kampus');
        $response->assertSee('Poliban Resmikan Laboratorium Terapan Baru');
        $response->assertSee('Berikutnya');

        $pageTwo = $this->get('/berita?page=2');

        $pageTwo->assertOk();
        $pageTwo->assertSee('Halaman 2 dari 2');
        $pageTwo->assertSee('Layanan Konsultasi Karier dan Tracer Study Dibuka untuk Alumni');
    }

    public function test_news_search_filters_results_and_handles_empty_results(): void
    {
        $filtered = $this->get('/berita?q=workshop');

        $filtered->assertOk();
        $filtered->assertSee('Workshop Kewirausahaan Dorong Mahasiswa Vokasi Bangun Bisnis Rintisan');
        $filtered->assertDontSee('Poliban Raih Penghargaan Kampus Ramah Lingkungan');

        $empty = $this->get('/berita?q=kata-kunci-tidak-ada');

        $empty->assertOk();
        $empty->assertSee('Berita tidak ditemukan');
    }

    public function test_news_detail_displays_article_and_related_news(): void
    {
        $response = $this->get('/berita/poliban-resmikan-laboratorium-terapan-baru');

        $response->assertOk();
        $response->assertSee('Poliban Resmikan Laboratorium Terapan Baru untuk Penguatan Praktik Mahasiswa');
        $response->assertSee('Kembali ke daftar berita');
        $response->assertSee('Baca Juga');
    }

    public function test_unknown_news_slug_returns_not_found(): void
    {
        $this->get('/berita/slug-yang-tidak-ada')->assertNotFound();
    }
}
