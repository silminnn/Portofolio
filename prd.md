Tentu. Saya buatkan ulang **`PRD.md` versi final** yang bisa langsung kamu copy ke Cursor. Saya buat tetap **simple**, sesuai konsep yang kamu inginkan: portfolio modern biru-putih, tidak terasa seperti template AI, public portfolio + admin panel, dan tidak menambahkan fitur yang tidak diperlukan.

````md
# PRD — Personal Portfolio Website

## 1. Product Overview

Personal Portfolio Website adalah website portfolio pribadi yang digunakan untuk menampilkan profil, project, skill, pengalaman, serta informasi kontak pemilik portfolio.

Website memiliki dua bagian utama:

1. Public Portfolio
2. Admin Panel

Public Portfolio digunakan oleh pengunjung untuk melihat informasi portfolio.

Admin Panel digunakan oleh pemilik portfolio untuk mengelola seluruh konten website tanpa harus mengubah kode secara langsung.

---

# 2. Product Goals

Tujuan utama website:

- Menampilkan portfolio pribadi secara profesional.
- Menampilkan project yang pernah dibuat.
- Menampilkan pengalaman dan skill.
- Memudahkan recruiter atau client mengenal pemilik portfolio.
- Menyediakan akses CV.
- Menyediakan informasi kontak dan social media.
- Memungkinkan seluruh konten dikelola melalui admin panel.
- Memiliki tampilan modern, sederhana, dan personal.
- Responsive pada desktop, tablet, dan mobile.

---

# 3. Design Direction

Website harus memiliki desain:

- Modern
- Minimalis
- Profesional
- Personal
- Clean
- Tidak terlihat seperti template AI
- Tidak terlalu banyak dekorasi
- Tidak terlalu banyak gambar
- Mengutamakan typography, whitespace, dan layout

## Color

Warna utama:

- Blue
- White

Gunakan warna biru sebagai primary color dan putih sebagai background utama.

Gunakan warna abu-abu/slate untuk teks sekunder dan border.

---

# 4. Design Principles

Website harus menghindari:

- Excessive gradients
- Glassmorphism berlebihan
- 3D elements
- Floating blobs
- Particle background
- Excessive shadows
- Terlalu banyak animasi
- Terlalu banyak card
- Stock image yang tidak relevan
- Dekorasi yang tidak memiliki fungsi

Website harus terasa seperti portfolio pribadi developer, bukan template landing page AI.

Prioritaskan:

- Typography
- Whitespace
- Alignment
- Consistent spacing
- Clean navigation
- Simple animation
- Responsive layout

---

# 5. Target Users

## Primary User

Recruiter, HR, client, developer, atau orang lain yang ingin mengetahui kemampuan dan pengalaman pemilik portfolio.

## Secondary User

Pemilik portfolio yang menggunakan Admin Panel untuk mengelola konten.

---

# 6. Website Structure

Public website terdiri dari:

```text
Home
About
Projects
Experience
Skills
Contact
````

Admin Panel terdiri dari:

```text
Login
Dashboard
About
Projects
Experience
Skills
Social Media
Contact
CV
```

---

# 7. Public Portfolio

## 7.1 Home

Route:

```text
/
```

Homepage merupakan halaman utama portfolio.

### Content

Menampilkan:

* Nama
* Role / profesi
* Short introduction
* Social media icons
* CV button
* CTA menuju project

### Social Media

Homepage menampilkan icon social media yang berasal dari data admin.

Contoh:

* GitHub
* LinkedIn
* Instagram

Social media dapat dikelola melalui Admin Panel.

### CV

Homepage memiliki tombol:

```text
View CV
```

atau:

```text
Download CV
```

CV berasal dari file yang dikelola melalui Admin Panel.

---

# 8. About

Route:

```text
/about
```

Halaman About digunakan untuk memperkenalkan pemilik portfolio.

### Content

Menampilkan:

* Foto pribadi
* Nama
* Role
* Deskripsi pribadi
* Pendidikan
* Fokus / bidang

Layout menggunakan foto dan teks.

Jumlah gambar dibuat seminimal mungkin.

Foto utama cukup menggunakan satu foto profile.

### Admin

Admin dapat mengubah:

* Nama
* Role
* Foto
* Short description
* Description
* Education
* Focus

---

# 9. Projects

Route:

```text
/projects
```

Halaman Projects menampilkan katalog project.

### Project Card

Setiap project menampilkan:

* Project image
* Project title
* Short description
* Technologies
* Year
* GitHub button

### Project Interaction

Ketika user memilih project atau tombol GitHub:

User diarahkan ke repository GitHub project tersebut.

Tidak diperlukan sistem project detail yang kompleks untuk MVP.

GitHub menjadi sumber detail project.

### Admin

Admin dapat:

* Menambah project
* Mengubah project
* Menghapus project
* Mengubah urutan project
* Mengaktifkan / menonaktifkan project

Data project:

```text
Title
Description
Image
Technologies
Year
GitHub URL
Sort Order
Active Status
```

---

# 10. Experience

Route:

```text
/experience
```

Halaman Experience menampilkan pengalaman pemilik portfolio.

### Content

Setiap experience menampilkan:

* Foto
* Position
* Organization
* Period
* Description

Experience dapat berupa:

* Work experience
* Internship
* Organization
* Relevant experience

### Admin

Admin dapat:

* Menambah experience
* Mengubah experience
* Menghapus experience
* Mengubah urutan
* Mengaktifkan / menonaktifkan experience

---

# 11. Skills

Route:

```text
/skills
```

Halaman Skills menampilkan skill yang dimiliki.

### Content

Skill ditampilkan menggunakan:

* Icon
* Nama skill

Contoh:

```text
HTML
CSS
JavaScript
React
Laravel
PHP
MySQL
Git
GitHub
Tailwind CSS
```

### Animation

Icon skill memiliki animasi bergerak secara horizontal.

Animasi harus:

* Smooth
* Continuous
* Tidak mengganggu user
* Responsive
* Tidak menyebabkan horizontal page overflow

### Admin

Admin dapat:

* Menambah skill
* Mengubah skill
* Menghapus skill
* Mengubah urutan
* Mengaktifkan / menonaktifkan skill

---

# 12. Contact

Route:

```text
/contact
```

Halaman Contact digunakan agar pengunjung dapat menghubungi pemilik portfolio.

### Content

Menampilkan:

* Email
* WhatsApp
* Social media

### Email

Email harus dapat diklik menggunakan:

```text
mailto:
```

### WhatsApp

WhatsApp dapat diklik dan diarahkan ke WhatsApp.

### Social Media

Social media ditampilkan dalam bentuk icon/link.

Social media dikelola dari Admin Panel.

---

# 13. Navigation

Public website menggunakan navigation sederhana.

Menu:

```text
Home
About
Projects
Experience
Skills
Contact
CV
```

Desktop menggunakan horizontal navigation.

Mobile menggunakan mobile menu.

Navigation harus responsive.

---

# 14. Footer

Footer dibuat sederhana.

Content:

* Nama
* Copyright
* Social media icons
* Back to top jika diperlukan

Tidak perlu membuat footer yang terlalu kompleks.

---

# 15. Responsive Design

Website wajib responsive.

Target:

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

## Mobile

Layout harus berubah menjadi single-column apabila diperlukan.

Navigation menggunakan mobile menu.

Project cards dapat menjadi satu kolom atau grid sesuai ukuran layar.

Experience harus tetap mudah dibaca.

Skill animation tidak boleh menyebabkan horizontal overflow.

## Desktop

Gunakan layout yang lebih luas dengan whitespace yang cukup.

Maximum content width sekitar:

```text
1280px
```

---

# 16. Admin Panel

Admin Panel digunakan untuk mengelola seluruh content portfolio.

Route utama:

```text
/admin
```

Admin Panel harus menggunakan authentication.

---

# 17. Admin Login

Route:

```text
/admin/login
```

Admin dapat login menggunakan:

* Email
* Password

Password harus disimpan menggunakan Laravel password hashing.

User yang belum login tidak dapat mengakses halaman admin.

---

# 18. Admin Dashboard

Route:

```text
/admin
```

Dashboard menampilkan informasi sederhana:

```text
Total Projects
Total Experiences
Total Skills
CV Status
```

Dashboard tidak membutuhkan analytics kompleks.

---

# 19. Admin About

Route:

```text
/admin/about
```

Admin dapat mengubah:

```text
Name
Role
Photo
Short Description
Description
Education
Focus
```

About hanya memiliki satu profile utama.

---

# 20. Admin Projects

Route:

```text
/admin/projects
/admin/projects/create
/admin/projects/{project}/edit
```

### Features

* List projects
* Create project
* Edit project
* Delete project
* Upload image
* Input GitHub URL
* Input technologies
* Input year
* Set active/inactive
* Set sort order

---

# 21. Admin Experience

Route:

```text
/admin/experiences
/admin/experiences/create
/admin/experiences/{experience}/edit
```

### Features

* List experience
* Create experience
* Edit experience
* Delete experience
* Upload photo
* Position
* Organization
* Period
* Description
* Set active/inactive
* Set sort order

---

# 22. Admin Skills

Route:

```text
/admin/skills
/admin/skills/create
/admin/skills/{skill}/edit
```

### Features

* List skills
* Create skill
* Edit skill
* Delete skill
* Icon
* Set active/inactive
* Set sort order

---

# 23. Admin Social Media

Admin dapat mengelola social media.

### Data

```text
Platform
URL
Icon
Sort Order
Active Status
```

Contoh:

```text
GitHub
LinkedIn
Instagram
```

Admin dapat:

* Add
* Edit
* Delete
* Activate
* Deactivate
* Change order

---

# 24. Admin Contact

Admin dapat mengubah:

```text
Email
WhatsApp
```

Contact menggunakan satu data utama.

---

# 25. Admin CV

Admin dapat mengelola CV.

### Features

* Upload CV
* Replace CV
* Delete CV
* View CV
* Set active CV

CV harus berupa:

```text
PDF
```

Maximum recommended file size:

```text
5 MB
```

Public website hanya menggunakan CV yang aktif.

---

# 26. Content Management

Semua content portfolio harus bersifat dynamic.

Data berikut tidak boleh hardcoded pada production Blade:

```text
Profile
Projects
Experience
Skills
Social Media
Contact
CV
```

Data harus berasal dari database.

Contoh:

```blade
{{ $about->name }}
```

bukan:

```blade
<h1>Nama Developer</h1>
```

---

# 27. Database

Database menggunakan MySQL.

Table utama:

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

Detail struktur database mengikuti:

```text
database-schema.md
```

Jangan membuat tabel tambahan yang tidak diperlukan.

---

# 28. File Storage

File yang diupload melalui admin menggunakan Laravel Storage.

File:

```text
Profile Photo
Project Image
Experience Photo
Skill Icon
CV
```

Recommended storage:

```text
storage/app/public/
```

Folder:

```text
profile/
projects/
experiences/
skills/
cv/
```

---

# 29. Technology Stack

## Backend

```text
Laravel
PHP
```

## Frontend

```text
Blade
Tailwind CSS
```

## Database

```text
MySQL
```

## Authentication

```text
Laravel Authentication
```

## Storage

```text
Laravel Storage
```

Tidak menggunakan React/Vue/Next.js untuk MVP.

---

# 30. Design System

Gunakan design system dari hasil Google Stitch sebagai referensi utama.

### Primary Color

Blue

### Background

White

### Text

Dark Slate / Gray

### Border

Light Gray / Slate

### Typography

Gunakan typography yang telah digunakan pada desain Stitch.

Prioritaskan:

* Clean typography
* Strong heading
* Readable body text
* Consistent spacing

---

# 31. Animation

Animasi digunakan secara terbatas.

Animasi utama:

* Skill horizontal scrolling
* Hover pada button
* Hover pada project
* Mobile menu transition
* Subtle page interaction

Hindari animasi berlebihan.

Animasi tidak boleh mengurangi readability atau performance.

---

# 32. Images

Website tidak membutuhkan banyak gambar.

Gunakan gambar hanya jika memiliki fungsi.

Prioritas gambar:

1. Profile photo
2. Project image
3. Experience photo
4. Skill icon

Jangan menambahkan gambar dekoratif yang tidak diperlukan.

---

# 33. GitHub

Setiap project dapat memiliki GitHub URL.

GitHub URL dikelola melalui Admin Panel.

Contoh:

```text
https://github.com/username/project
```

URL harus divalidasi.

Jika project tidak memiliki GitHub URL, tombol GitHub tidak perlu ditampilkan.

---

# 34. Security

Admin Panel harus memiliki:

* Authentication
* CSRF protection
* Password hashing
* Server-side validation
* Secure file upload
* Protected routes

File upload harus divalidasi.

CV hanya menerima PDF.

Image hanya menerima format gambar yang valid.

---

# 35. Performance

Website harus ringan.

Hindari dependency yang tidak diperlukan.

Hindari:

* Large JavaScript libraries
* Excessive animations
* Unnecessary images
* Large unoptimized assets

Gunakan lazy loading untuk gambar non-critical jika diperlukan.

---

# 36. Accessibility

Gunakan semantic HTML.

Contoh:

```html
<header>
<nav>
<main>
<section>
<footer>
```

Semua gambar harus memiliki `alt`.

Form harus memiliki label.

Button dan link harus digunakan sesuai fungsinya.

---

# 37. SEO Basic

Website minimal memiliki:

* Page title
* Meta description
* Semantic HTML
* Proper heading hierarchy
* Descriptive image alt

Setiap halaman dapat memiliki title yang sesuai.

Contoh:

```text
Home — Salman
About — Salman
Projects — Salman
Experience — Salman
Skills — Salman
Contact — Salman
```

---

# 38. Project Scope

## Included

```text
Public Portfolio
├── Home
├── About
├── Projects
├── Experience
├── Skills
└── Contact

Admin Panel
├── Login
├── Dashboard
├── About
├── Projects
├── Experience
├── Skills
├── Social Media
├── Contact
└── CV
```

## Not Included

Fitur berikut tidak termasuk MVP:

```text
Blog
Testimonials
Comments
Newsletter
Visitor accounts
Client accounts
Messaging system
Complex analytics
Multi-admin
Payment system
Project category system
Dark mode
```

Fitur tambahan hanya dibuat jika diminta secara eksplisit.

---

# 39. Development Priority

Implementasi dilakukan dengan urutan:

### Phase 1 — Project Setup

* Laravel
* Tailwind
* MySQL
* Environment
* Storage

### Phase 2 — Database

* Migrations
* Models
* Seeders

### Phase 3 — Public UI

* Home
* About
* Projects
* Experience
* Skills
* Contact

Gunakan desain Stitch sebagai referensi.

### Phase 4 — Dynamic Content

Hubungkan public website dengan database.

### Phase 5 — Admin Authentication

* Login
* Logout
* Middleware

### Phase 6 — Admin Panel

* Dashboard
* About
* Projects
* Experience
* Skills
* Social Media
* Contact
* CV

### Phase 7 — File Upload

* Profile
* Projects
* Experience
* Skills
* CV

### Phase 8 — Responsive Testing

Test desktop, tablet, dan mobile.

### Phase 9 — Final Testing

Periksa seluruh public website dan admin panel.

---

# 40. Acceptance Criteria

Project dianggap memenuhi MVP apabila:

## Public

* [ ] Homepage dapat diakses
* [ ] About dapat diakses
* [ ] Projects dapat diakses
* [ ] Experience dapat diakses
* [ ] Skills dapat diakses
* [ ] Contact dapat diakses
* [ ] Social media dapat diklik
* [ ] GitHub project dapat dibuka
* [ ] CV dapat dibuka/download
* [ ] Responsive mobile
* [ ] Responsive desktop
* [ ] Tidak ada horizontal overflow

## Admin

* [ ] Admin dapat login
* [ ] Admin dapat logout
* [ ] Dashboard dapat diakses
* [ ] About dapat diedit
* [ ] Project dapat ditambah
* [ ] Project dapat diedit
* [ ] Project dapat dihapus
* [ ] Experience dapat ditambah
* [ ] Experience dapat diedit
* [ ] Experience dapat dihapus
* [ ] Skill dapat ditambah
* [ ] Skill dapat diedit
* [ ] Skill dapat dihapus
* [ ] Social media dapat dikelola
* [ ] Contact dapat diedit
* [ ] CV dapat diupload
* [ ] CV dapat diganti
* [ ] CV dapat dihapus

## Technical

* [ ] Database berjalan
* [ ] Migration berhasil
* [ ] Seeder berhasil
* [ ] Storage berjalan
* [ ] Authentication berjalan
* [ ] Tidak ada data dummy Stitch yang tersisa
* [ ] Tidak ada hardcoded dynamic content
* [ ] Tidak ada broken image
* [ ] Tidak ada broken route
* [ ] Tidak ada Laravel error

---

# 41. Final Product Principle

Website harus tetap sederhana.

Tujuan utama bukan membuat website dengan fitur sebanyak mungkin.

Tujuannya adalah membuat personal portfolio yang:

```text
Modern
+
Professional
+
Personal
+
Responsive
+
Fast
+
Easy to manage
```

Desain Stitch digunakan sebagai dasar visual.

Laravel digunakan sebagai aplikasi utama.

Database digunakan untuk menyimpan content.

Admin Panel digunakan untuk mengelola content.

Public website menampilkan content yang dikelola oleh admin.

Tidak menambahkan kompleksitas yang tidak diperlukan.

````

### Struktur file final kamu

Setelah ini sebaiknya root project-mu menjadi:

```text
personal-portfolio/
│
├── AGENTS.md
├── PRD.md
├── database-schema.md
├── implementation-plan.md
│
└── stitch-design/
    ├── home/
    ├── about/
    ├── projects/
    ├── experience/
    ├── skills/
    ├── contact/
    └── admin/