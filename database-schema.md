# Database Schema — Personal Portfolio

## 1. Overview

Database ini digunakan untuk menyimpan seluruh konten dinamis pada personal portfolio dan admin panel.

Database harus mendukung:

- Informasi profil
- Project
- Experience
- Skill
- Social media
- Contact
- CV
- Admin authentication

Database menggunakan:

- MySQL
- Laravel Eloquent ORM

---

# 2. Database Tables

Database terdiri dari tabel:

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

# 3. Entity Relationship

Relasi utama:

```text
users
  │
  │ authentication
  │
  └── admin access


about
  │
  └── single profile


projects
  │
  └── portfolio projects


experiences
  │
  └── work / organization experiences


skills
  │
  └── technical skills


social_links
  │
  └── social media accounts


contacts
  │
  └── contact information


cvs
  │
  └── uploaded CV
```

Tidak ada relasi foreign key antar konten portfolio pada MVP.

---

# 4. Table: users

Digunakan untuk autentikasi admin.

Laravel dapat menggunakan struktur users bawaan Laravel dan menyesuaikannya jika diperlukan.

## Columns

| Column            | Type            | Attributes         | Description                 |
| ----------------- | --------------- | ------------------ | --------------------------- |
| id                | BIGINT UNSIGNED | PK, AUTO_INCREMENT | ID user                     |
| name              | VARCHAR(255)    | NOT NULL           | Nama admin                  |
| email             | VARCHAR(255)    | UNIQUE, NOT NULL   | Email admin                 |
| email_verified_at | TIMESTAMP       | NULLABLE           | Waktu verifikasi email      |
| password          | VARCHAR(255)    | NOT NULL           | Password yang sudah di-hash |
| remember_token    | VARCHAR(100)    | NULLABLE           | Remember token              |
| created_at        | TIMESTAMP       | NULLABLE           | Waktu dibuat                |
| updated_at        | TIMESTAMP       | NULLABLE           | Waktu diperbarui            |

## Notes

Password tidak boleh disimpan dalam bentuk plain text.

Gunakan hashing Laravel.

---

# 5. Table: about

Digunakan untuk menyimpan informasi utama pemilik portfolio.

About hanya memiliki satu record aktif.

## Columns

| Column            | Type            | Attributes         | Description            |
| ----------------- | --------------- | ------------------ | ---------------------- |
| id                | BIGINT UNSIGNED | PK, AUTO_INCREMENT | ID profile             |
| name              | VARCHAR(255)    | NOT NULL           | Nama pemilik portfolio |
| role              | VARCHAR(255)    | NOT NULL           | Role / profesi         |
| photo             | VARCHAR(255)    | NULLABLE           | Path foto profile      |
| short_description | TEXT            | NULLABLE           | Deskripsi singkat      |
| description       | TEXT            | NOT NULL           | Deskripsi pribadi      |
| education         | VARCHAR(255)    | NULLABLE           | Pendidikan             |
| focus             | VARCHAR(255)    | NULLABLE           | Fokus / bidang         |
| created_at        | TIMESTAMP       | NULLABLE           | Waktu dibuat           |
| updated_at        | TIMESTAMP       | NULLABLE           | Waktu diperbarui       |

## Example

```text
name:
Salman

role:
Frontend Developer

education:
Universitas Ahmad Dahlan

focus:
Frontend Development
```

## Notes

Table `about` tidak digunakan sebagai data collection.

Admin hanya mengedit profile yang sudah ada.

---

# 6. Table: projects

Digunakan untuk menyimpan project portfolio.

## Columns

| Column       | Type            | Attributes         | Description              |
| ------------ | --------------- | ------------------ | ------------------------ |
| id           | BIGINT UNSIGNED | PK, AUTO_INCREMENT | ID project               |
| title        | VARCHAR(255)    | NOT NULL           | Nama project             |
| description  | TEXT            | NOT NULL           | Deskripsi project        |
| image        | VARCHAR(255)    | NULLABLE           | Path gambar project      |
| technologies | TEXT            | NULLABLE           | Teknologi yang digunakan |
| year         | YEAR            | NULLABLE           | Tahun project            |
| github_url   | VARCHAR(500)    | NULLABLE           | URL repository GitHub    |
| sort_order   | INT             | DEFAULT 0          | Urutan tampil            |
| is_active    | BOOLEAN         | DEFAULT TRUE       | Status project           |
| created_at   | TIMESTAMP       | NULLABLE           | Waktu dibuat             |
| updated_at   | TIMESTAMP       | NULLABLE           | Waktu diperbarui         |

## Display Rule

Public portfolio hanya menampilkan:

```text
is_active = true
```

Urutan:

```text
ORDER BY sort_order ASC
```

## Technologies

Untuk MVP, teknologi dapat disimpan sebagai text.

Contoh:

```text
Laravel, PHP, MySQL, Tailwind CSS
```

Tidak perlu membuat tabel `technologies` terpisah.

---

# 7. Table: experiences

Digunakan untuk menyimpan pengalaman kerja, organisasi, internship, atau pengalaman relevan lainnya.

## Columns

| Column       | Type            | Attributes         | Description                |
| ------------ | --------------- | ------------------ | -------------------------- |
| id           | BIGINT UNSIGNED | PK, AUTO_INCREMENT | ID experience              |
| position     | VARCHAR(255)    | NOT NULL           | Posisi                     |
| organization | VARCHAR(255)    | NOT NULL           | Nama organisasi/perusahaan |
| period       | VARCHAR(255)    | NULLABLE           | Periode pengalaman         |
| photo        | VARCHAR(255)    | NULLABLE           | Path foto                  |
| description  | TEXT            | NOT NULL           | Deskripsi pengalaman       |
| sort_order   | INT             | DEFAULT 0          | Urutan tampil              |
| is_active    | BOOLEAN         | DEFAULT TRUE       | Status experience          |
| created_at   | TIMESTAMP       | NULLABLE           | Waktu dibuat               |
| updated_at   | TIMESTAMP       | NULLABLE           | Waktu diperbarui           |

## Example

```text
position:
Frontend Developer

organization:
ABC Company

period:
2025 - 2026

description:
Mengembangkan interface website menggunakan...
```

## Display Rule

Public portfolio hanya menampilkan:

```text
is_active = true
```

Urutan:

```text
ORDER BY sort_order ASC
```

---

# 8. Table: skills

Digunakan untuk menyimpan skill yang ditampilkan pada portfolio.

## Columns

| Column     | Type            | Attributes         | Description      |
| ---------- | --------------- | ------------------ | ---------------- |
| id         | BIGINT UNSIGNED | PK, AUTO_INCREMENT | ID skill         |
| name       | VARCHAR(255)    | NOT NULL           | Nama skill       |
| icon       | VARCHAR(255)    | NULLABLE           | Path icon        |
| sort_order | INT             | DEFAULT 0          | Urutan skill     |
| is_active  | BOOLEAN         | DEFAULT TRUE       | Status skill     |
| created_at | TIMESTAMP       | NULLABLE           | Waktu dibuat     |
| updated_at | TIMESTAMP       | NULLABLE           | Waktu diperbarui |

## Example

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

## Display Rule

Public portfolio hanya menampilkan:

```text
is_active = true
```

Urutan:

```text
ORDER BY sort_order ASC
```

---

# 9. Table: social_links

Digunakan untuk menyimpan akun media sosial.

## Columns

| Column     | Type            | Attributes         | Description        |
| ---------- | --------------- | ------------------ | ------------------ |
| id         | BIGINT UNSIGNED | PK, AUTO_INCREMENT | ID social link     |
| platform   | VARCHAR(100)    | NOT NULL           | Nama platform      |
| url        | VARCHAR(500)    | NOT NULL           | URL akun           |
| icon       | VARCHAR(255)    | NULLABLE           | Icon platform      |
| sort_order | INT             | DEFAULT 0          | Urutan tampil      |
| is_active  | BOOLEAN         | DEFAULT TRUE       | Status social link |
| created_at | TIMESTAMP       | NULLABLE           | Waktu dibuat       |
| updated_at | TIMESTAMP       | NULLABLE           | Waktu diperbarui   |

## Example

```text
platform:
GitHub

url:
https://github.com/username
```

Platform yang dapat digunakan:

```text
GitHub
LinkedIn
Instagram
Facebook
TikTok
```

Tidak perlu membuat tabel khusus untuk setiap platform.

---

# 10. Table: contacts

Digunakan untuk menyimpan informasi kontak utama.

## Columns

| Column     | Type            | Attributes         | Description      |
| ---------- | --------------- | ------------------ | ---------------- |
| id         | BIGINT UNSIGNED | PK, AUTO_INCREMENT | ID contact       |
| email      | VARCHAR(255)    | NOT NULL           | Email            |
| whatsapp   | VARCHAR(50)     | NULLABLE           | Nomor WhatsApp   |
| created_at | TIMESTAMP       | NULLABLE           | Waktu dibuat     |
| updated_at | TIMESTAMP       | NULLABLE           | Waktu diperbarui |

## Notes

Table `contacts` hanya menyimpan informasi kontak.

Untuk social media gunakan table:

```text
social_links
```

---

# 11. Table: cvs

Digunakan untuk menyimpan informasi CV yang diupload melalui admin panel.

## Columns

| Column     | Type            | Attributes         | Description             |
| ---------- | --------------- | ------------------ | ----------------------- |
| id         | BIGINT UNSIGNED | PK, AUTO_INCREMENT | ID CV                   |
| file_name  | VARCHAR(255)    | NOT NULL           | Nama file               |
| file_path  | VARCHAR(500)    | NOT NULL           | Path file               |
| file_size  | BIGINT UNSIGNED | NULLABLE           | Ukuran file dalam bytes |
| is_active  | BOOLEAN         | DEFAULT TRUE       | Status CV               |
| created_at | TIMESTAMP       | NULLABLE           | Waktu upload            |
| updated_at | TIMESTAMP       | NULLABLE           | Waktu diperbarui        |

## Notes

CV harus berupa:

```text
PDF
```

Public portfolio hanya menggunakan CV yang:

```text
is_active = true
```

MVP hanya membutuhkan satu CV aktif.

Saat CV baru diupload, CV lama dapat dinonaktifkan.

---

# 12. Data Types

Gunakan tipe data berikut secara konsisten.

## ID

```sql
BIGINT UNSIGNED
```

## Text pendek

```sql
VARCHAR(255)
```

## URL

Gunakan:

```sql
VARCHAR(500)
```

## Description

Gunakan:

```sql
TEXT
```

## Status

Gunakan:

```sql
BOOLEAN
```

## Urutan

Gunakan:

```sql
INT
```

## File path

Gunakan:

```sql
VARCHAR(255)
```

atau:

```sql
VARCHAR(500)
```

untuk path yang lebih panjang.

---

# 13. Indexes

Gunakan index pada field yang sering digunakan untuk filtering atau ordering.

Recommended:

```text
projects.is_active
projects.sort_order

experiences.is_active
experiences.sort_order

skills.is_active
skills.sort_order

social_links.is_active
social_links.sort_order

cvs.is_active
```

---

# 14. Timestamps

Semua table portfolio menggunakan:

```text
created_at
updated_at
```

Laravel migration harus menggunakan:

```php
$table->timestamps();
```

---

# 15. Soft Delete

Soft delete tidak diperlukan pada MVP.

Jangan menambahkan:

```text
deleted_at
```

kecuali memang diperlukan kemudian.

Delete pada admin dilakukan menggunakan hard delete untuk MVP.

---

# 16. Database Seed

Buat seeder untuk data awal.

Minimal seed:

## About

Satu profile.

## Projects

Beberapa project contoh.

## Experiences

Beberapa experience contoh.

## Skills

Skill awal.

## Social Links

GitHub dan LinkedIn.

## Contact

Email dan WhatsApp.

## CV

Tidak perlu seed file fisik.

Admin dapat mengupload CV melalui panel.

---

# 17. Recommended Seeder Structure

Gunakan:

```text
DatabaseSeeder
├── AdminUserSeeder
├── AboutSeeder
├── ProjectSeeder
├── ExperienceSeeder
├── SkillSeeder
├── SocialLinkSeeder
└── ContactSeeder
```

Seeder harus menggunakan data dummy yang jelas.

Jangan memasukkan data personal asli tanpa instruksi.

---

# 18. Model Configuration

Setiap model harus mendefinisikan `$fillable` atau menggunakan pendekatan mass assignment yang aman.

Contoh:

```php
protected $fillable = [
    'title',
    'description',
    'image',
    'technologies',
    'year',
    'github_url',
    'sort_order',
    'is_active',
];
```

Jangan menggunakan:

```php
protected $guarded = [];
```

untuk semua model tanpa alasan.

---

# 19. Relationships

MVP tidak membutuhkan complex Eloquent relationships.

Tidak ada foreign key antar:

```text
about
projects
experiences
skills
social_links
contacts
cvs
```

Semua merupakan content independen.

`users` digunakan hanya untuk authentication/admin access.

---

# 20. Public Query Rules

Public website harus hanya mengambil data aktif.

## Projects

```php
Project::where('is_active', true)
    ->orderBy('sort_order')
    ->get();
```

## Experiences

```php
Experience::where('is_active', true)
    ->orderBy('sort_order')
    ->get();
```

## Skills

```php
Skill::where('is_active', true)
    ->orderBy('sort_order')
    ->get();
```

## Social Links

```php
SocialLink::where('is_active', true)
    ->orderBy('sort_order')
    ->get();
```

## CV

Ambil CV aktif.

---

# 21. Admin Query Rules

Admin dapat melihat seluruh data, termasuk data inactive.

Contoh:

```php
Project::orderBy('sort_order')->get();
```

Admin harus dapat:

- Create
- Read
- Update
- Delete
- Activate
- Deactivate
- Change order

untuk content yang mendukung fitur tersebut.

---

# 22. File Storage

File upload harus disimpan menggunakan Laravel Storage.

Recommended:

```text
storage/app/public/
│
├── profile/
├── projects/
├── experiences/
├── skills/
└── cv/
```

Kemudian gunakan:

```bash
php artisan storage:link
```

Public URL menggunakan Laravel storage helper.

---

# 23. Validation

## Project

```text
title
required|string|max:255

description
required|string

image
nullable|image

technologies
nullable|string

year
nullable|integer

github_url
nullable|url|max:500

sort_order
nullable|integer

is_active
boolean
```

---

## Experience

```text
position
required|string|max:255

organization
required|string|max:255

period
nullable|string|max:255

photo
nullable|image

description
required|string

sort_order
nullable|integer

is_active
boolean
```

---

## Skill

```text
name
required|string|max:255

icon
nullable|string|max:255

sort_order
nullable|integer

is_active
boolean
```

---

## Social Link

```text
platform
required|string|max:100

url
required|url|max:500

icon
nullable|string|max:255

sort_order
nullable|integer

is_active
boolean
```

---

## Contact

```text
email
required|email|max:255

whatsapp
nullable|string|max:50
```

---

## CV

```text
file
required|file|mimes:pdf|max:5120
```

Maximum file size:

```text
5 MB
```

---

# 24. Migration Order

Create migrations in this order:

```text
1. users
2. about
3. projects
4. experiences
5. skills
6. social_links
7. contacts
8. cvs
```

Laravel's default users migration can be used as the starting point.

---

# 25. Expected Final Database

```text
┌──────────────────────┐
│ users                │
├──────────────────────┤
│ id                   │
│ name                 │
│ email                │
│ password             │
│ timestamps           │
└──────────────────────┘


┌──────────────────────┐
│ about                │
├──────────────────────┤
│ id                   │
│ name                 │
│ role                 │
│ photo                │
│ short_description    │
│ description          │
│ education            │
│ focus                │
│ timestamps           │
└──────────────────────┘


┌──────────────────────┐
│ projects             │
├──────────────────────┤
│ id                   │
│ title                │
│ description          │
│ image                │
│ technologies         │
│ year                 │
│ github_url           │
│ sort_order           │
│ is_active            │
│ timestamps           │
└──────────────────────┘


┌──────────────────────┐
│ experiences          │
├──────────────────────┤
│ id                   │
│ position             │
│ organization         │
│ period               │
│ photo                │
│ description          │
│ sort_order           │
│ is_active            │
│ timestamps           │
└──────────────────────┘


┌──────────────────────┐
│ skills               │
├──────────────────────┤
│ id                   │
│ name                 │
│ icon                 │
│ sort_order           │
│ is_active             │
│ timestamps           │
└──────────────────────┘


┌──────────────────────┐
│ social_links         │
├──────────────────────┤
│ id                   │
│ platform             │
│ url                  │
│ icon                 │
│ sort_order           │
│ is_active             │
│ timestamps           │
└──────────────────────┘


┌──────────────────────┐
│ contacts             │
├──────────────────────┤
│ id                   │
│ email                │
│ whatsapp             │
│ timestamps           │
└──────────────────────┘


┌──────────────────────┐
│ cvs                  │
├──────────────────────┤
│ id                   │
│ file_name             │
│ file_path             │
│ file_size             │
│ is_active             │
│ timestamps            │
└──────────────────────┘
```

---

# 26. Database Design Principle

Database harus tetap sederhana.

Jangan membuat tabel terpisah untuk:

- project technologies
- project categories
- skill categories
- social platforms
- education
- contact types

kecuali fitur tersebut benar-benar dibutuhkan.

Untuk MVP, data portfolio disimpan secara langsung pada tabel masing-masing.

Tujuannya adalah:

```text
Simple
+
Easy to manage
+
Easy to understand
+
Easy to maintain
```

---

# 27. Final Requirement

Database harus mendukung seluruh kebutuhan berikut:

- Admin authentication
- About management
- Project CRUD
- Experience CRUD
- Skill CRUD
- Social media management
- Contact management
- CV management
- Image upload
- CV upload
- Active/inactive content
- Content ordering

Tidak ada fitur database tambahan yang diperlukan untuk MVP.

````

### Catatan penting untuk Cursor

Saya sengaja membuat schema ini **tidak terlalu rumit**. Misalnya `technologies` pada project masih berupa `TEXT`, bukan dibuat tabel `technologies` sendiri. Untuk portfolio pribadi, itu sudah cukup dan akan membuat pengerjaan CRUD jauh lebih mudah.

Jadi struktur root kamu sekarang:

```text
personal-portfolio/
│
├── AGENTS.md
├── PRD.md
├── database-schema.md
├── implementation-plan.md
│
└── stitch-design/
    ├── home_personal_portfolio/
    ├── about_me_personal_portfolio/
    ├── projects_personal_portfolio/
    ├── experience_personal_portfolio/
    ├── skills_personal_portfolio/
    ├── contact_personal_portfolio/
    └── admin_...
````
