# `implementation-plan.md`

````md
# Implementation Plan — Personal Portfolio

## 1. Project Overview

Project ini merupakan personal portfolio website dengan dua sisi:

1. Public Portfolio
2. Admin Panel

Desain awal dibuat menggunakan Google Stitch dan diekspor dalam bentuk HTML + Tailwind CSS.

Implementasi akhir menggunakan Laravel sebagai aplikasi utama sehingga:

- Portfolio public menggunakan Blade.
- Admin panel menggunakan Blade.
- Data portfolio disimpan di database.
- Konten dapat dikelola melalui admin panel.
- File gambar dan CV dikelola melalui Laravel Storage.

---

# 2. Source Design dari Stitch

Hasil export Stitch memiliki screen:

## Public Portfolio

- Home
- About
- Projects
- Experience
- Skills
- Contact

## Admin Panel

- Admin Login
- Admin Dashboard
- Manage Projects
- Manage Experience
- Manage Skills
- CV & Contact Settings

Design system tersedia pada:

`precision_portfolio_admin/DESIGN.md`

Design menggunakan:

- Professional Blue
- White background
- Plus Jakarta Sans
- Inter
- 8px spacing system
- 1280px maximum container
- Responsive layout
- Minimal shadow
- Thin borders
- Modern minimalism

---

# 3. Technology Stack

## Backend

Laravel

## Frontend

Laravel Blade
Tailwind CSS

## Database

MySQL

## Authentication

Laravel Authentication

## File Storage

Laravel Storage

## Icons

Material Symbols / icon library yang digunakan pada hasil Stitch.

---

# 4. Architecture

```text
Browser
   |
   v
Laravel Routes
   |
   +----------------------+
   |                      |
   v                      v
Public Portfolio       Admin Panel
   |                      |
   v                      v
Blade Views           Blade Views
   |                      |
   +----------+-----------+
              |
              v
         Controllers
              |
              v
           Models
              |
              v
          Database
```
````

---

# 5. Public Pages

## Home

Route:

`/`

Menampilkan:

- Nama
- Role
- Deskripsi singkat
- Social media
- CV
- CTA menuju project
- Navigasi

Data berasal dari:

- about
- social_links
- cvs

---

## About

Route:

`/about`

Menampilkan:

- Foto
- Nama
- Role
- Deskripsi
- Background
- Education

Data berasal dari:

`about`

---

## Projects

Route:

`/projects`

Menampilkan katalog project.

Setiap project:

- Image
- Title
- Description
- Technologies
- Year
- GitHub URL

Data berasal dari:

`projects`

GitHub dibuka pada halaman eksternal.

---

## Experience

Route:

`/experience`

Menampilkan:

- Position
- Organization
- Period
- Photo
- Description

Data berasal dari:

`experiences`

---

## Skills

Route:

`/skills`

Menampilkan:

- Skill name
- Skill icon

Skill ditampilkan menggunakan animasi horizontal.

Data berasal dari:

`skills`

---

## Contact

Route:

`/contact`

Menampilkan:

- Email
- WhatsApp
- Social media

Data berasal dari:

`contacts`
`social_links`

---

# 6. Admin Pages

Semua route admin menggunakan prefix:

`/admin`

Dan wajib menggunakan authentication middleware.

---

## Admin Login

Route:

`/admin/login`

Fungsi:

- Login admin
- Validasi username/email
- Validasi password
- Redirect ke dashboard

---

## Admin Dashboard

Route:

`/admin`

Dashboard menampilkan ringkasan:

- Total Projects
- Total Experiences
- Total Skills
- Status CV

Tidak membutuhkan analytics kompleks.

---

# 7. Admin Project Management

Route:

```text
/admin/projects
/admin/projects/create
/admin/projects/{project}/edit
```

Fitur:

- List project
- Create project
- Edit project
- Delete project
- Upload image
- Input GitHub URL
- Input technology
- Input year
- Set active/inactive
- Set ordering

---

# 8. Admin Experience Management

Route:

```text
/admin/experiences
/admin/experiences/create
/admin/experiences/{experience}/edit
```

Fitur:

- List experience
- Create
- Edit
- Delete
- Upload photo
- Position
- Organization
- Period
- Description
- Active/inactive
- Ordering

---

# 9. Admin Skills Management

Route:

```text
/admin/skills
/admin/skills/create
/admin/skills/{skill}/edit
```

Fitur:

- List skills
- Create skill
- Edit skill
- Delete skill
- Upload/select icon
- Active/inactive
- Ordering

---

# 10. Admin CV & Contact

Route:

`/admin/settings`

Mengelola:

## CV

- Upload CV
- Replace CV
- Delete CV
- Preview CV

Format:

`PDF`

## Contact

- Email
- WhatsApp

## Social Media

- GitHub
- LinkedIn
- Instagram

Admin dapat:

- Add
- Edit
- Delete
- Activate/deactivate

---

# 11. About Management

About hanya memiliki satu data utama.

Admin dapat mengubah:

- Name
- Photo
- Description
- Education
- Focus

Route:

`/admin/about`

---

# 12. Database

Database menggunakan tabel:

```text
users
about
projects
experiences
skills
social_links
contacts
cvs
```

---

# 13. Laravel Models

Models:

```text
User
About
Project
Experience
Skill
SocialLink
Contact
Cv
```

---

# 14. Laravel Controllers

Public:

```text
HomeController
AboutController
ProjectController
ExperienceController
SkillController
ContactController
```

Admin:

```text
Admin\DashboardController
Admin\AboutController
Admin\ProjectController
Admin\ExperienceController
Admin\SkillController
Admin\SettingController
Admin\CvController
Admin\SocialLinkController
```

Controller dapat digabung jika struktur project lebih sederhana.

---

# 15. Blade Structure

Recommended structure:

```text
resources/
└── views/
    │
    ├── layouts/
    │   ├── app.blade.php
    │   └── admin.blade.php
    │
    ├── components/
    │   ├── navbar.blade.php
    │   ├── footer.blade.php
    │   ├── project-card.blade.php
    │   ├── experience-card.blade.php
    │   └── skill-item.blade.php
    │
    ├── public/
    │   ├── home.blade.php
    │   ├── about.blade.php
    │   ├── projects.blade.php
    │   ├── experience.blade.php
    │   ├── skills.blade.php
    │   └── contact.blade.php
    │
    └── admin/
        ├── login.blade.php
        ├── dashboard.blade.php
        │
        ├── about/
        │   └── edit.blade.php
        │
        ├── projects/
        │   ├── index.blade.php
        │   ├── create.blade.php
        │   └── edit.blade.php
        │
        ├── experiences/
        │   ├── index.blade.php
        │   ├── create.blade.php
        │   └── edit.blade.php
        │
        ├── skills/
        │   ├── index.blade.php
        │   ├── create.blade.php
        │   └── edit.blade.php
        │
        └── settings/
            └── index.blade.php
```

---

# 16. Assets

```text
public/
├── css/
├── js/
├── images/
│   ├── profile/
│   ├── projects/
│   ├── experiences/
│   └── skills/
└── storage/
```

Namun file upload sebaiknya menggunakan:

`storage/app/public`

dan diakses melalui:

`public/storage`

menggunakan:

`php artisan storage:link`

---

# 17. Components

Komponen yang digunakan berulang:

## Navbar

Digunakan pada seluruh public page.

Desktop:

- Logo/name
- Home
- About
- Projects
- Experience
- Skills
- Contact
- CV

Mobile:

- Logo/name
- Hamburger menu

---

## Footer

Berisi:

- Nama
- Copyright
- GitHub
- LinkedIn
- Instagram
- Back to Top

---

## Project Card

Data:

```text
image
title
description
technologies
year
github_url
```

---

## Experience Card

Data:

```text
photo
position
organization
period
description
```

---

## Skill Item

Data:

```text
icon
name
```

---

# 18. Responsive Design

Design Stitch sudah menggunakan responsive utility seperti:

```text
md:
lg:
```

dan layout mobile menggunakan satu kolom pada beberapa bagian.

Contoh About menggunakan:

```text
grid-cols-1
lg:grid-cols-12
```

sehingga layout berubah dari satu kolom pada mobile menjadi grid pada desktop.

Navigasi desktop juga menggunakan `hidden md:flex`, sedangkan tombol mobile menggunakan `md:hidden`.

Responsive tetap harus diuji pada:

```text
320px
375px
390px
430px
768px
1024px
1280px
1440px
```

---

# 19. Design Rules

Pertahankan design system Stitch:

## Primary

`#2563EB`

## Background

`#FFFFFF`

## Heading

`#1E293B`

## Body

`#475569`

## Accent

`#F0F9FF`

## Border

`#E2E8F0`

Typography:

```text
Heading:
Plus Jakarta Sans

Body:
Inter
```

Stitch mendefinisikan container maksimum 1280px, margin mobile 16px, margin desktop 48px, gutter 24px, dan section padding 80px.

---

# 20. Important UI Adjustments

Hasil Stitch masih memiliki beberapa konten dummy.

Contoh pada About:

```text
Jane Developer
Full Stack Engineer & UI Designer
```

dan data pendidikan:

```text
M.S. Computer Science
B.S. Software Engineering
```

Data tersebut harus diganti dengan data portfolio sebenarnya.

Hasil Stitch juga menggunakan URL gambar eksternal untuk foto profil sehingga pada implementasi final gambar harus dipindahkan ke Laravel Storage.

Navbar hasil export masih menggunakan `href="#"`, sehingga harus diganti menjadi Laravel route.

---

# 21. Content Source

Konten portfolio tidak boleh lagi hardcode pada Blade.

Contoh:

Jangan:

```blade
<h2>Jane Developer</h2>
```

Gunakan:

```blade
<h2>{{ $about->name }}</h2>
```

Project:

```blade
@foreach($projects as $project)
    ...
@endforeach
```

Skill:

```blade
@foreach($skills as $skill)
    ...
@endforeach
```

Dengan demikian admin dapat mengubah konten tanpa mengubah kode.

---

# 22. Development Order

Implementasi dilakukan secara bertahap.

## Phase 1 — Laravel Setup

- Create Laravel project
- Configure database
- Configure Tailwind
- Configure storage
- Setup environment

---

## Phase 2 — Stitch Integration

Masukkan HTML hasil Stitch ke Blade.

Prioritas:

1. Home
2. About
3. Projects
4. Experience
5. Skills
6. Contact

Jangan langsung menghubungkan database.

Tujuan:

Memastikan desain hasil implementasi sama dengan desain Stitch.

---

## Phase 3 — Database

Buat:

- migrations
- models
- seeders

Masukkan data dummy.

---

## Phase 4 — Dynamic Portfolio

Hubungkan Blade dengan database.

```text
Database
    ↓
Model
    ↓
Controller
    ↓
Blade
```

---

## Phase 5 — Authentication

Implementasi:

- Admin login
- Logout
- Protected routes

---

## Phase 6 — Admin Dashboard

Implementasi:

- Dashboard
- Sidebar
- Navigation
- Summary cards

---

## Phase 7 — CRUD

Implementasi secara berurutan:

1. Projects
2. Experience
3. Skills
4. About
5. Contact
6. Social Media
7. CV

---

## Phase 8 — File Upload

Implementasi:

- Profile photo
- Project image
- Experience photo
- Skill icon
- CV PDF

Gunakan Laravel Storage.

---

## Phase 9 — Responsive Testing

Test:

- Desktop
- Tablet
- Mobile

Pastikan tidak ada:

- horizontal overflow
- image overflow
- text overflow
- button overflow
- broken navigation

---

## Phase 10 — Final Testing

Test:

### Public

- Home
- Navigation
- About
- Projects
- GitHub links
- Experience
- Skills animation
- Contact
- Social media
- CV

### Admin

- Login
- Logout
- Dashboard
- Create
- Read
- Update
- Delete
- Upload
- Validation
- Authentication

---

# 23. Final Architecture

```text
portfolio/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Requests/
│   │
│   └── Models/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│   ├── css/
│   ├── js/
│   └── images/
│
├── resources/
│   └── views/
│       ├── layouts/
│       ├── components/
│       ├── public/
│       └── admin/
│
├── routes/
│   └── web.php
│
└── storage/
    └── app/
        └── public/
```

---

# 24. Development Principle

Implementasi harus mempertahankan desain Stitch sebagai referensi visual.

Namun HTML hasil Stitch bukan final application code.

Yang perlu dilakukan:

```text
Stitch HTML
    ↓
Clean HTML
    ↓
Blade Component
    ↓
Dynamic Data
    ↓
Laravel
```

Jangan melakukan redesign besar kecuali diperlukan untuk:

- responsive
- usability
- accessibility
- maintainability
- database integration

---

# 25. MVP Completion Criteria

Project dianggap selesai apabila:

- Public portfolio dapat diakses.
- Semua halaman utama berfungsi.
- Responsive pada mobile dan desktop.
- Project berasal dari database.
- Experience berasal dari database.
- Skills berasal dari database.
- About berasal dari database.
- Contact berasal dari database.
- Social media berasal dari database.
- CV dapat di-download.
- Admin dapat login.
- Admin dapat mengelola seluruh konten.
- Upload gambar berfungsi.
- Upload CV berfungsi.
- Tidak ada horizontal overflow.
- Tidak ada konten dummy Stitch yang tersisa.
