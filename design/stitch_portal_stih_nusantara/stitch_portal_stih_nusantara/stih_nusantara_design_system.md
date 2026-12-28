---
name: "STIH Nusantara — Editorial Academic"
description: "Sistem desain editorial akademik modern yang berwibawa, bersih, dan mudah dibaca untuk Sekolah Tinggi Ilmu Hukum Nusantara."
---

## Overview

STIH Nusantara mengusung estetika editorial akademik modern yang memadukan kewibawaan institusi hukum dengan kejelasan informasi publik. Palet Deep Navy dan Warm Brass Gold di atas latar Warm Ivory menghadirkan rasa otoritatif, terpercaya, dan hangat tanpa kesan kaku.

Desain ini ditujukan bagi calon mahasiswa, civitas akademika, pencari keadilan di Klinik LBH, serta pengelola konten portal kampus. Setiap elemen disusun dengan hierarki tipografi klasik-modern dan ruang napas yang lega agar dokumen hukum, jadwal layanan, dan berita institusi mudah dipindai di desktop maupun ponsel.

## Colors

Palet warna berpusat pada **Deep Navy** (`#0F2137`) sebagai jangkar otoritatif untuk header, hero, sidebar admin, dan footer, dipadukan dengan **Warm Brass Gold** (`#B8860B`) untuk garis aksen, badge kategori, dan penanda prioritas. Permukaan menggunakan **Warm Ivory** (`#FAF8F4`) untuk kanvas halaman dan **Putih Bersih** (`#FFFFFF`) untuk kartu konten agar teks **Charcoal** (`#1E293B`) dan **Slate** (`#475569`) terbaca dengan kontras tinggi.

```yaml
colors:
  brass-gold: "#B8860B"
  deep-navy: "#0F2137"
  warm-ivory: "#FAF8F4"
  success: "#166534"
  on-success: "#FFFFFF"
  warning: "#9A3412"
  on-warning: "#FFFFFF"
  light:
    primary: "#0F2137"
    on-primary: "#FFFFFF"
    primary-container: "#1B3452"
    on-primary-container: "#EBF1FF"
    secondary: "#B8860B"
    on-secondary: "#0F2137"
    secondary-container: "#FDF3D7"
    on-secondary-container: "#5D4200"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FAF8F4"
    on-background: "#1E293B"
    surface: "#FAF8F4"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F4F0E8"
    surface-container: "#EDE7DC"
    surface-container-high: "#E5DEC9"
    on-surface: "#1E293B"
    on-surface-variant: "#475569"
    outline: "#94A3B8"
    outline-variant: "#E2E8F0"
```

## Typography

Sistem tipografi memadukan **Playfair Display** untuk judul dan heading editorial agar berkarakter akademik klasik, bersama **Inter** untuk isi teks, navigasi, tabel data, dan antarmuka interaktif demi keterbacaan optimal di layar. **Source Code Pro** digunakan secara terbatas untuk nomor perkara, kode undang-undang, dan metrik tabular.

```yaml
typography:
  display-lg:
    fontFamily: "Playfair Display"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Playfair Display"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Playfair Display"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Playfair Display"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Playfair Display"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Playfair Display"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.3px
  mono-sm:
    fontFamily: "Source Code Pro"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Portal publik menggunakan grid 12 kolom dengan lebar maksimum `1280px` (dirancang untuk viewport desktop `1366px`) dan beralih ke tata letak 1 kolom yang lega pada viewport mobile `360px`. Skala spasi berbasis kelipatan `4px` dan `8px` menjaga ritme vertikal antar-seksi tetap konsisten tanpa kepadatan berlebih.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui kontras permukaan **tonal layers** (Warm Ivory ke Putih Bersih) dan **low-contrast outlines** (`1px` garis batas `outline-variant`) dengan bayangan tipis hanya pada kartu interaktif atau navbar sticky. Hindari efek blur atau kaca transparan agar tampilan tetap tajam dan editorial.

## Shapes

Sudut membulat yang terkendali memberi kesan formal dan rapi: tombol dan input menggunakan radius `6px`–`8px`, kartu editorial menggunakan `12px`, dan badge kategori menggunakan bentuk pill atau `6px` agar tidak terlalu kasual.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Transisi berlangsung singkat dan tegas (`150ms`–`200ms`) pada perubahan status tombol, tautan navigasi, dan kartu yang dapat diklik. Tidak ada animasi dekoratif yang berulang terus-menerus.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

Bahasa menggunakan Bahasa Indonesia baku yang lugas, berwibawa, dan mudah dipahami masyarakat umum maupun akademisi.

- **Nada suara:** Otoritatif, santun, dan informatif; hindari jargon pemasaran yang berlebihan.
- **Kapitalisasi:** *Title Case* untuk judul halaman, nama program studi, dan menu utama; *Sentence case* untuk ringkasan artikel, keterangan jadwal, dan isi pengumuman.
- **Label tombol:** Gunakan frasa kata kerja yang jelas tujuannya, seperti "Ajukan Bantuan Hukum", "Lihat Program Studi", "Lihat Syarat & Detail", atau "Masuk Admin".
- **Format angka & tanggal:** Gunakan format tanggal Indonesia (`28 Desember 2026`), penomoran statistik dengan pemisah titik (`4.200+`), dan rujukan dasar hukum lengkap (`UU No. 16 Tahun 2011`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
