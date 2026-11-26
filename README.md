# Damar Birawa V2 — Theme WordPress

Theme **versi 2** untuk **damarbirawa.com** — dibangun terpisah (tidak menggantikan/menggabung theme v1).
Desain mengadopsi gaya **pakarpbgslf.co.id**: font *Outfit* + *Open Sans*, warna navy `#205877` / `#133046`,
aksen oranye `#FF9F00`, biru `#046BD2`, kartu membulat 15–20px.

## ✨ Fitur

- **Semua section homepage editable dari Customizer** (Appearance → Customize → *Damar Birawa V2 — Pengaturan*):
  1. Logo & Favicon (logo via Identitas Situs, favicon custom fallback, tagline)
  2. Warna theme (live CSS variables)
  3. Kontak & WhatsApp (topbar, footer, tombol float, form)
  4–18. Topbar, Header/CTA, Hero (**background bisa gradasi/gambar/video mp4/YouTube** + overlay kustom,
  kata layanan berputar + pills), Klien (marquee),
  Layanan (repeater, dikelompokkan otomatis jadi tab per kategori), Form Penawaran,
  Profil, Tahapan, Portofolio (CPT `proyek`), FAQ (accordion), Artikel, CTA, Lokasi, Footer,
  **Mode Homepage & Urutan Section**
- **Kompatibel penuh Elementor**:
  - Mode homepage `Auto` otomatis menyerahkan homepage ke Elementor bila halaman depan dibangun dengan Elementor.
  - Mode `Konten Halaman / Elementor` untuk membangun homepage 100% dengan Elementor.
  - Mendukung Elementor Pro Theme Builder (header/footer dari Elementor otomatis dipakai).
  - Template halaman **Fullwidth** untuk lebar penuh.
- **Form Penawaran & CTA** terkirim ke email admin + opsi redirect otomatis ke WhatsApp (honeypot anti-spam).
- CPT **Proyek** + taksonomi **Lokasi Proyek** (nama sama dengan v1 agar konten tetap terbaca).
- Responsif penuh (mobile-first friendly: input 16px anti-zoom iOS, menu mobile bisa digulir,
  tombol full-width di layar kecil), animasi scroll halus, SEO-friendly, escape output menyeluruh.
- **Animasi & parallax**: reveal-on-scroll dengan stagger berurutan, parallax kedalaman antar
  section saat scroll (hero media, chip, background foto, badge pengalaman), animasi cascade hero
  saat load. Semua otomatis nonaktif bila user mengaktifkan *reduce motion*.
  Elemen custom bisa diberi atribut `data-parallax="0.15"` (kecepatan) dan
  `data-parallax-max="60"` (batas geser px).

## 📁 Struktur Penting

```
damarbirawa-v2/
├── front-page.php                # Router homepage (Customizer ⇄ Elementor)
├── header.php / footer.php       # Topbar, nav sticky, footer, WA float
├── template-parts/home/          # Section homepage (section-*.php)
├── inc/customizer.php            # Seluruh pengaturan Customizer
├── inc/customizer-controls/      # Kontrol repeater (tambah/hapus/geser item)
├── inc/elementor.php             # Integrasi Elementor
├── inc/cpt.php                   # CPT proyek
├── assets/css/main.css           # Stylesheet utama
├── assets/js/main.js             # Interaksi (menu, tab, FAQ, rotator, reveal)
└── templates/template-fullwidth.php
```

## 🚀 Instalasi

1. Zip folder `damarbirawa-v2` → Appearance → Themes → Add New → Upload.
2. Set halaman depan: Settings → Reading → *A static page* → pilih halaman.
3. Buka **Customize → Damar Birawa V2 — Pengaturan** untuk mengisi semua konten.
4. Unggah logo di **Customize → Identitas Situs → Logo**; favicon di **Site Icon**
   (atau fallback favicon di panel Damar Birawa V2 → 1. Logo & Favicon).

## 🎨 Mengedit dengan Elementor

- **Homepage**: buka halaman depan → Edit with Elementor. Theme otomatis beralih ke mode Elementor
  (atau paksa lewat Customize → 18. Mode Homepage → *Konten Halaman / Elementor*).
- **Halaman lain**: gunakan template *Fullwidth* untuk bebas dari container theme.

## 🔧 Kustom Lanjutan

Filter/hero util: `dbv2_get('key')`, `dbv2_items('key')`, `dbv2_wa_url('pesan')`, `dbv2_icon('shield')`.

---

## 📋 Changelog

| Versi | Perubahan |
|---|---|
| 2.1.0 | Background hero gradasi/gambar/video (mp4/YouTube) + overlay; 44 logo klien default; tombol topbar dihapus; fix fallback konten Customizer; marquee diperlambat |
| 2.0.0 | Rilis awal |

Dibuat oleh **Trijaya Solution** — v2.1.0
# theme-damarbirawa
