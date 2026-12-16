# PRD Portal Institusi Politeknik Negeri Banjarmasin

## 1. Latar belakang dan tujuan
Portal profil resmi sebagai pusat informasi, yang kontennya dikelola admin.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, mitra
- Editor: mengelola berita dan pengumuman
- Admin: mengelola seluruh konten dan pengguna

## 3. Fitur publik
Beranda (hero slider, sambutan pimpinan, berita, pengumuman, testimoni), profil (visi-misi), program studi, fasilitas, detail dan pencarian berita, galeri kegiatan kampus, footer berisi tautan sistem informasi.

## 4. Fitur admin
Login, dashboard, CRUD: hero slider, sambutan, visi-misi, berita, pengumuman, program studi, fasilitas, testimoni, galeri kegiatan, tautan, pengguna.

## 5. Hak akses
Admin: semua modul. Editor: hanya berita dan pengumuman.

## 6. Data
users, posts, pages, study_programs, facilities, hero_slides, testimonials, galleries, site_links

## 7. Kebutuhan non-fungsional
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal).
Kode harus portabel ke PostgreSQL: pakai Eloquent, hindari SQL khusus MySQL.

## 9. Di luar lingkup
PMB online, SIAKAD, pembayaran.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Fitur Galeri Kegiatan dapat ditambah oleh admin dan tampil rapi di halaman publik
- Editor ditolak (403) saat membuka manajemen pengguna
- Tampilan rapi pada lebar 360 px dan 1366 px
