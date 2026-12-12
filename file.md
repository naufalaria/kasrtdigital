# Halaman Login — KasRT Digital (RT 10 / RW 03 Ds. Karangdinoyo)

Dokumen ini adalah konversi dari `code.html` (dalam `stitch_aesthetic_side_image_layout.zip`) ke format Markdown. Isinya berupa ringkasan desain, struktur halaman, perilaku JavaScript, dan kode sumber lengkap.

## 1. Ringkasan

| Item | Keterangan |
|---|---|
| Judul halaman | Masuk Sistem Kas RT — RT 10 / RW 03 Ds. Karangdinoyo |
| Bahasa | Indonesia (`lang="id"`) |
| Jenis | Halaman login dengan layout 2 kolom (gambar di kiri, form di kanan) |
| Framework CSS | Tailwind CSS (via CDN, plugin `forms` dan `container-queries`) |
| Font | Alegreya (display/headline), Recursive (title/body/label), Source Code Pro (mono) |
| Ikon | Material Symbols Outlined |
| Dark mode | `darkMode: 'class'` (token warna `dark-*` sudah disiapkan) |

## 2. Struktur Layout

Grid 12 kolom pada layar `lg` ke atas; di layar kecil menjadi 1 kolom bertumpuk.

### Panel Kiri (6 kolom) — Visual

- Gambar latar penuh: ilustrasi pendopo warga RT 10 RW 03 (`object-cover`), dengan gradien gelap di bagian bawah agar teks terbaca.
- **Brand mark** (kiri atas): kotak "RT", teks **KasRT Digital**, dan subteks *RT 10 / RW 03 Ds. Karangdinoyo*.
- **Caption editorial** (kiri bawah):
  - Badge: *Karangdinoyo Guyub Rukun* (ikon `eco`)
  - Judul: **Transparan & Akuntabel untuk Warga**
  - Deskripsi: *Pantau catatan kas, iuran bulanan, dan laporan keuangan RT 10 / RW 03 Ds. Karangdinoyo secara terbuka dan real-time.*

### Panel Kanan (6 kolom) — Form

- **Header**: pill status *Portal Warga Resmi* (ikon `verified_user`).
- **Konten utama** (maks. lebar `md`, di tengah):
  - Ikon "RT"
  - Judul `h1`: **Masuk ke Sistem**
  - Subjudul: *Sistem Pencatatan Kas & Iuran Warga Digital*
  - Form login (lihat bagian 3)
- **Footer**: *Kas dan iuran RT digital yang transparan dan akuntabel untuk RT 10 / RW 03 Ds. Karangdinoyo.*

## 3. Form Login

| Elemen | ID / Atribut | Keterangan |
|---|---|---|
| Nomor HP | `#phone-input` (`type="tel"`, `inputmode="numeric"`) | Ikon `call`, font mono, hint: *Gunakan nomor HP yang terdaftar di data warga RT* |
| Password | `#password-input` (`type="password"`) | Ikon `lock`, tombol tampil/sembunyikan |
| Tombol toggle | `#toggle-password` | Mengganti ikon `visibility` ⇄ `visibility_off` |
| Ingat saya | `input[name="remember"]` | Checkbox |
| Feedback | `#login-feedback` (hidden) | Pesan: *Memverifikasi akun warga RT 10 / RW 03...* |
| Tombol Masuk | `button[type="submit"]` | Tombol utama, bentuk pill |

> **Catatan:** Di kode asli, kolom Nomor HP dan Password sudah terisi nilai contoh (`081234567890` dan `karangdinoyo`) lewat atribut `value`. Itu sebaiknya dihapus sebelum dipakai di produksi.

## 4. Perilaku JavaScript

1. **Toggle password**: klik tombol mata mengubah `type` input antara `password` dan `text`, mengganti ikon, serta memperbarui `aria-label` (*Tampilkan password* / *Sembunyikan password*).
2. **Submit form**: `preventDefault()` lalu menampilkan kotak feedback "Memverifikasi akun...". Belum ada proses autentikasi nyata (hanya prototipe UI).

## 5. Design Tokens

### Warna (Light)

| Token | Hex |
|---|---|
| primary | `#005731` |
| primary-container | `#057242` |
| secondary | `#45664F` |
| secondary-container | `#C6ECCF` |
| tertiary | `#822F37` |
| error | `#BA1A1A` |
| background / surface | `#F6FBF4` |
| on-surface | `#181D19` |
| on-surface-variant | `#3F4941` |
| outline | `#6F7A70` |
| outline-variant | `#BEC9BE` |

### Warna (Dark)

| Token | Hex |
|---|---|
| primary | `#7ED99F` |
| secondary | `#ABCFB3` |
| tertiary | `#FFB3B5` |
| error | `#FFB4AB` |
| background / surface | `#101511` |
| on-surface | `#DFE4DD` |

### Tipografi

| Token | Ukuran / Line height | Berat |
|---|---|---|
| display-lg | 40 / 48 px | 700 |
| display-lg-mobile | 30 / 36 px | 700 |
| headline-lg | 32 / 40 px | 700 |
| headline-md | 24 / 32 px | 700 |
| title-lg | 20 / 28 px | 600 |
| title-md | 16 / 24 px | 600 |
| body-lg | 16 / 24 px | 400 |
| body-md | 14 / 20 px | 400 |
| label-lg | 14 / 20 px | 600 |
| label-md | 12 / 16 px | 500 |
| label-sm | 11 / 16 px | 500 |
| mono-md | 14 / 20 px | 500 |

### Radius & Spacing

| Radius | Nilai | | Spacing | Nilai |
|---|---|---|---|---|
| sm | 4px | | gutter-xs | 4px |
| DEFAULT | 8px | | gutter-sm | 8px |
| md | 12px | | gutter-md | 16px |
| lg | 16px | | gutter-lg | 24px |
| xl | 24px | | gutter-xl | 32px |
| full | 9999px | | section | 48px |
| | | | page-margin | 24px |

### Transisi

- `state-change`: 150ms, `ease-out`
- `surface-enter`: 250ms, `cubic-bezier(0.2, 0, 0, 1)`

## 6. Kode Sumber Lengkap (`code.html`)

```html
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk Sistem Kas RT — RT 10 / RW 03 Ds. Karangdinoyo</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'light-primary': '#005731',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#057242',
        'light-on-primary-container': '#98F3B7',
        'light-secondary': '#45664F',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#C6ECCF',
        'light-on-secondary-container': '#4B6C55',
        'light-tertiary': '#822F37',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#A0464D',
        'light-on-tertiary-container': '#FFD6D6',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#F6FBF4',
        'light-on-background': '#181D19',
        'light-surface': '#F6FBF4',
        'light-surface-dim': '#D7DBD5',
        'light-surface-bright': '#F6FBF4',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F0F5EE',
        'light-surface-container': '#EBEFE8',
        'light-surface-container-high': '#E5E9E3',
        'light-surface-container-highest': '#DFE4DD',
        'light-on-surface': '#181D19',
        'light-surface-variant': '#DAE6DA',
        'light-on-surface-variant': '#3F4941',
        'light-outline': '#6F7A70',
        'light-outline-variant': '#BEC9BE',
        'light-inverse-surface': '#2D322D',
        'light-inverse-on-surface': '#EDF2EB',
        'light-inverse-primary': '#7ED99F',
        'light-shadow': '#000000',
        'light-scrim': '#000000',
        'dark-primary': '#7ED99F',
        'dark-on-primary': '#00391E',
        'dark-primary-container': '#057242',
        'dark-on-primary-container': '#98F3B7',
        'dark-secondary': '#ABCFB3',
        'dark-on-secondary': '#163723',
        'dark-secondary-container': '#2D4E38',
        'dark-on-secondary-container': '#9ABEA3',
        'dark-tertiary': '#FFB3B5',
        'dark-on-tertiary': '#5E141E',
        'dark-tertiary-container': '#A0464D',
        'dark-on-tertiary-container': '#FFD6D6',
        'dark-error': '#FFB4AB',
        'dark-on-error': '#690005',
        'dark-error-container': '#93000A',
        'dark-on-error-container': '#FFDAD6',
        'dark-background': '#101511',
        'dark-on-background': '#DFE4DD',
        'dark-surface': '#101511',
        'dark-surface-dim': '#101511',
        'dark-surface-bright': '#353A36',
        'dark-surface-container-lowest': '#0A0F0C',
        'dark-surface-container-low': '#181D19',
        'dark-surface-container': '#1C211D',
        'dark-surface-container-high': '#262B27',
        'dark-surface-container-highest': '#313631',
        'dark-on-surface': '#DFE4DD',
        'dark-surface-variant': '#3F4941',
        'dark-on-surface-variant': '#BEC9BE',
        'dark-outline': '#889489',
        'dark-outline-variant': '#3F4941',
        'dark-inverse-surface': '#DFE4DD',
        'dark-inverse-on-surface': '#2D322D',
        'dark-inverse-primary': '#006D3E',
        'dark-shadow': '#000000',
        'dark-scrim': '#000000',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '48px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Alegreya"', 'sans-serif'],
        'headline': ['"Alegreya"', 'sans-serif'],
        'title': ['"Recursive"', 'sans-serif'],
        'body': ['"Recursive"', 'sans-serif'],
        'label': ['"Recursive"', 'sans-serif'],
        'mono': ['"Source Code Pro"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['40px', { lineHeight: '48px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['30px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '700' }],
        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0.1px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
        'label-sm': ['11px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '500' }],
        'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '150ms',
        'surface-enter': '250ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Alegreya:wght@700&amp;family=Recursive:wght@400;500;600;700&amp;family=Source+Code+Pro:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [hidden] { display: none !important; }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">

  <div class="min-h-[1024px] grid grid-cols-1 lg:grid-cols-12 bg-light-surface" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <!-- Left Visual Panel (Full-bleed Desktop Image) -->
    <section class="lg:col-span-6 relative min-h-80 lg:min-h-[1024px] bg-light-surface-container-low overflow-hidden flex flex-col justify-between p-gutter-xl xl:p-section" data-stitch-vh="lg:min-h-[1024px]===lg:min-h-screen">
      <img src="https://lh3.googleusercontent.com/aida/ALJJyrBT1cvRgRx_bo5qXMiyeKtyY3r2stmOEl-ilOJuoq4V89GURaUPhrK7D-rxBYloz0zGSddcex9DzjbPRlChr27qERr1pw6LCIGrPHCXwf-CfBpQjFXsZyMN_OQCkQM7LCb15oXhyaTZyYU6BQ9kJXSoc8a704wkGrtwkQ6DgWhuPemGZcNpMQYVVdV8dGSWsPRgWc0mvi8v-78e0oYCSWkEr1jA-kqVLPJpKv_ceh1c76_B72UhJ-8YJtvfkgZBZHk" alt="Ilustrasi Pendopo Warga RT 10 RW 03 Desa Karangdinoyo yang asri dan harmonis" class="absolute inset-0 w-full h-full object-cover object-center">
      <!-- Subtle bottom scrim for high-contrast editorial text -->
      <div class="absolute inset-0 bg-gradient-to-t from-light-on-surface/95 via-light-on-surface/50 to-transparent" aria-hidden="true"></div>

      <!-- Top Brand Mark on Left Panel -->
      <div class="relative z-10 inline-flex self-start items-center gap-gutter-md px-gutter-md py-gutter-sm rounded-lg bg-light-surface-container-lowest border border-light-outline-variant/60 shadow-sm">
        <div class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center font-label text-label-lg">
          <span data-design-text-token="label-lg">RT</span>
        </div>
        <div class="flex flex-col">
          <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface leading-tight">KasRT Digital</span>
          <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">RT 10 / RW 03 Ds. Karangdinoyo</span>
        </div>
      </div>

      <!-- Bottom Editorial Caption -->
      <div class="relative z-10 flex flex-col gap-gutter-sm text-light-on-primary max-w-lg pt-section">
        <div class="inline-flex items-center gap-gutter-xs self-start px-gutter-md py-gutter-xs rounded-full bg-light-primary text-light-on-primary">
          <span class="material-symbols-outlined text-label-lg" aria-hidden="true">eco</span>
          <span data-design-text-token="label-md" class="font-label text-label-md">Karangdinoyo Guyub Rukun</span>
        </div>
        <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-primary text-balance">
          Transparan &amp; Akuntabel untuk Warga
        </h2>
        <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-inverse-on-surface text-pretty max-w-prose">
          Pantau catatan kas, iuran bulanan, dan laporan keuangan RT 10 / RW 03 Ds. Karangdinoyo secara terbuka dan real-time.
        </p>
      </div>
    </section>

    <!-- Right Form Panel -->
    <div class="lg:col-span-6 flex flex-col justify-between bg-light-surface-container-lowest p-gutter-xl xl:p-section">
      <!-- Top Status Pill -->
      <header class="w-full max-w-md mx-auto flex items-center justify-end">
        <div class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-surface-container-low border border-light-outline-variant/60 text-light-on-surface-variant">
          <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">verified_user</span>
          <span data-design-text-token="label-md" class="font-label text-label-md">Portal Warga Resmi</span>
        </div>
      </header>

      <!-- Centered Login Form -->
      <main class="w-full max-w-md mx-auto py-gutter-xl flex flex-col gap-gutter-lg">
        <!-- Card Header -->
        <div class="flex flex-col gap-gutter-sm">
          <div class="w-12 h-12 rounded-lg bg-light-secondary-container text-light-primary flex items-center justify-center font-label text-title-md">
            <span data-design-text-token="title-md">RT</span>
          </div>
          <div class="flex flex-col gap-gutter-xs">
            <h1 data-component-id="typography-display" data-component-type="typography" data-component-variant="display" data-design-text-token="display-lg" class="font-display text-display-lg-mobile sm:text-display-lg text-light-on-surface text-balance">Masuk ke Sistem</h1>
            <p data-component-id="typography-body" data-component-type="typography" data-component-variant="body" data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">Sistem Pencatatan Kas &amp; Iuran Warga Digital</p>
          </div>
        </div>

        <!-- Login Form -->
        <form id="login-form" class="flex flex-col gap-gutter-md" novalidate>
          <!-- Nomor HP -->
          <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-gutter-xs w-full">
            <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-surface">Nomor HP</span>
            <div class="relative flex items-center">
              <span aria-hidden="true" class="material-symbols-outlined absolute left-gutter-md text-light-on-surface-variant text-title-md pointer-events-none">call</span>
              <input id="phone-input" type="tel" inputmode="numeric" autocomplete="tel" value="081234567890" placeholder="081234567890" aria-describedby="phone-hint" class="w-full pl-11 pr-gutter-md py-gutter-md rounded-md bg-light-surface-container-low border border-light-outline-variant text-light-on-surface font-mono text-mono-md placeholder:text-light-on-surface-variant focus:bg-light-surface-container-lowest focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change ease-state-change">
            </div>
            <span id="phone-hint" data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">Gunakan nomor HP yang terdaftar di data warga RT</span>
          </label>

          <!-- Password -->
          <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="flex flex-col gap-gutter-xs w-full">
            <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-surface">Password</span>
            <div class="relative flex items-center">
              <span aria-hidden="true" class="material-symbols-outlined absolute left-gutter-md text-light-on-surface-variant text-title-md pointer-events-none">lock</span>
              <input id="password-input" type="password" autocomplete="current-password" value="karangdinoyo" placeholder="Masukkan password" class="w-full pl-11 pr-12 py-gutter-md rounded-md bg-light-surface-container-low border border-light-outline-variant text-light-on-surface font-body text-body-lg placeholder:text-light-on-surface-variant focus:bg-light-surface-container-lowest focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change ease-state-change">
              <button id="toggle-password" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Tampilkan password" class="inline-flex items-center justify-center p-gutter-sm rounded-full text-light-on-surface-variant hover:bg-light-surface-container-high hover:text-light-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change absolute right-gutter-xs">
                <span id="toggle-password-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
              </button>
            </div>
          </label>

          <!-- Ingat saya -->
          <div class="flex items-center justify-between pt-gutter-xs">
            <label data-component-id="checkbox-standard" data-component-type="checkbox" data-component-variant="standard" class="inline-flex items-center gap-gutter-sm cursor-pointer select-none">
              <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded-sm border-light-outline text-light-primary focus:ring-light-primary focus:ring-2 focus:ring-offset-1 transition-colors duration-state-change">
              <span data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface">Ingat saya</span>
            </label>
          </div>

          <!-- Submit Feedback (Hidden by default) -->
          <div id="login-feedback" hidden class="px-gutter-md py-gutter-sm rounded-md bg-light-secondary-container text-light-on-secondary-container flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">check_circle</span>
            <span data-design-text-token="body-md" class="font-body text-body-md">Memverifikasi akun warga RT 10 / RW 03...</span>
          </div>

          <!-- Primary Action Button -->
          <div class="pt-gutter-sm">
            <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 active:scale-95 transition-colors duration-state-change ease-state-change">
              <span data-design-text-token="label-lg">Masuk</span>
            </button>
          </div>
        </form>
      </main>

      <!-- Footer -->
      <footer class="w-full max-w-md mx-auto pt-gutter-md">
        <p data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant">
          Kas dan iuran RT digital yang transparan dan akuntabel untuk RT 10 / RW 03 Ds. Karangdinoyo.
        </p>
      </footer>
    </div>
  </div>

  <script>
    (function () {
      var toggleBtn = document.getElementById('toggle-password');
      var passwordInput = document.getElementById('password-input');
      var toggleIcon = document.getElementById('toggle-password-icon');
      var loginForm = document.getElementById('login-form');
      var feedback = document.getElementById('login-feedback');

      if (toggleBtn && passwordInput && toggleIcon) {
        toggleBtn.addEventListener('click', function () {
          var isPassword = passwordInput.type === 'password';
          passwordInput.type = isPassword ? 'text' : 'password';
          toggleIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
          toggleBtn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
        });
      }

      if (loginForm && feedback) {
        loginForm.addEventListener('submit', function (e) {
          e.preventDefault();
          feedback.removeAttribute('hidden');
        });
      }
    })();
  </script>


</body></html>
```
