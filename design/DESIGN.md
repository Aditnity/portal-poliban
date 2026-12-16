# Design System - Portal Institusi Poliban

Dokumen ini menjadi acuan tampilan frontend halaman publik portal.
Karena folder `design/` tidak memiliki referensi HTML/gambar, desain disusun dengan gaya portal institusi yang bersih dan profesional.

## 1. Identitas Visual
- **Nama institusi (contoh):** Politeknik Negeri Banjarmasin
- **Singkatan:** Poliban
- **Tone:** formal, terpercaya, akademik, mudah dibaca.

## 2. Palet Warna
| Token | Hex | Penggunaan |
|---|---|---|
| Primary / Navy | `#1E3A8A` | Navbar, footer, heading, tombol utama, aksen utama |
| Primary Dark | `#172554` | Hover/navy gelap, overlay hero |
| Gold / Accent | `#F59E0B` | Aksen, badge, garis judul bagian, CTA sekunder, hover link |
| Gold Soft | `#FEF3C7` | Latar aksen lembut |
| Surface | `#FFFFFF` | Kartu, konten utama |
| Background | `#F8FAFC` | Latar halaman |
| Text | `#0F172A` | Teks utama |
| Muted | `#475569` | Teks sekunder |
| Border | `#E2E8F0` | Garis/border kartu |

## 3. Tipografi
- **Font utama:** `Instrument Sans` (sudah dikonfigurasi di Tailwind theme) dengan fallback sans-serif sistem.
- **Heading:** tebal (`font-bold`/`font-semibold`), warna navy.
- **Body:** `text-slate-700`/`#0F172A`, line-height nyaman (`leading-relaxed`).
- **Skala umum:**
  - H1 hero: `text-3xl md:text-5xl`
  - H2 section: `text-2xl md:text-3xl`
  - H3 card: `text-lg md:text-xl`
  - Body: `text-base`

## 4. Layout & Spacing
- **Container:** `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8`.
- **Section padding:** `py-12 md:py-16`.
- **Grid:** mobile 1 kolom, tablet 2 kolom, desktop 3–4 kolom sesuai konten.
- **Radius:** `rounded-xl` untuk kartu, `rounded-lg` untuk tombol/input.
- **Shadow:** halus (`shadow-sm`/`shadow-md`) dengan hover lift ringan.

## 5. Komponen
### Navbar
- Latar navy (`#1E3A8A`), teks putih.
- Brand kiri (nama institusi), menu kanan: Beranda, Profil, Program Studi, Fasilitas, Berita.
- Link aktif: teks gold/garis bawah gold.
- Mobile: tombol hamburger, menu toggle dengan Alpine.js.

### Hero Slider (Beranda)
- Tinggi responsif (`min-h-[420px] md:min-h-[520px]`), gambar latar + overlay navy gelap.
- Konten: judul, subjudul, tombol CTA.
- Kontrol: prev/next dan indikator dot. Auto-rotate.
- Interaksi menggunakan Alpine.js (tanpa CDN).

### Section Title
- Judul seksi + subjudul opsional.
- Aksen garis kecil warna gold di atas/di samping judul.

### Card Berita
- Gambar (aspect video), badge kategori/tanggal, judul, ringkasan, tautan "Baca selengkapnya".
- Hover: shadow naik, gambar sedikit zoom.

### Footer
- Latar navy gelap, teks putih/abu muda.
- Kolom: identitas kampus, navigasi, tautan sistem informasi, kontak singkat.
- Bar bawah: copyright.

## 6. Halaman Publik
- **Beranda:** hero slider, sambutan pimpinan, berita terbaru, pengumuman, testimoni, CTA/info singkat.
- **Profil:** visi, misi, nilai/sejarah singkat (konten statis contoh).
- **Program Studi:** daftar kartu program studi (jenjang, nama, deskripsi).
- **Fasilitas:** grid kartu fasilitas (foto, nama, deskripsi).
- **Berita (daftar):** grid card berita + pencarian tampilan (UI) dan paginasi sederhana bila ada.
- **Berita (detail):** judul, meta tanggal/kategori, gambar, konten, tautan kembali.

## 7. Responsif & Aksesibilitas
- Wajib rapi pada lebar **360px** dan **1366px**.
- Navigasi keyboard dapat digunakan, kontras teks memadai.
- Gambar memiliki `alt`.
- Gunakan semantic HTML (`header`, `nav`, `main`, `section`, `article`, `footer`).

## 8. Implementasi Teknis
- Tailwind CSS + Alpine.js dibundel melalui Vite (`resources/css/app.css`, `resources/js/app.js`).
- Tanpa CDN untuk asset framework.
- Komponen Blade: `navbar`, `footer`, `news-card`, `section-title`.
- Data contoh disediakan dari controller (tanpa migration/database).
