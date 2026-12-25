# AGENTS.md

## Project: Personal Portfolio Website

This file contains the development rules and instructions for AI coding agents working on this project.

The project is a modern personal portfolio website with a public portfolio and an admin panel.

---

# 1. SOURCE OF TRUTH

Before making any implementation or architectural decision, read and understand these files:

1. `PRD.md`
2. `database-schema.md`
3. `implementation-plan.md`
4. Files inside `stitch-design/`

These documents are the primary project references.

Do not invent features that are not defined in the project requirements unless they are necessary for implementation.

If there is a conflict between implementation assumptions and the project documents, prioritize:

1. `PRD.md`
2. `database-schema.md`
3. `implementation-plan.md`
4. Stitch design/code

---

# 2. PROJECT GOAL

Build a personal portfolio website that is:

- Modern
- Minimalist
- Professional
- Personal
- Responsive
- Fast
- Easy to maintain
- Content-manageable through an admin panel

The website must not look like a generic AI-generated portfolio template.

The design should preserve the identity of the existing Stitch design.

---

# 3. TECHNOLOGY STACK

Use the following stack:

- Laravel
- PHP
- Blade
- Tailwind CSS
- MySQL
- Laravel Authentication
- Laravel Storage

Do NOT introduce React, Vue, Next.js, or another frontend framework unless explicitly requested.

The current Stitch export is HTML + Tailwind and should be converted/adapted into Laravel Blade.

---

# 4. STITCH DESIGN RULE

The files inside:

`stitch-design/`

are the primary visual reference for the website.

Do not redesign the website from scratch.

Preserve as much as reasonably possible:

- Layout
- Typography
- Colors
- Spacing
- Borders
- Buttons
- Cards
- Icons
- Image proportions
- Responsive behavior
- Animations
- Navigation structure

However, Stitch-generated HTML is considered a design prototype, not final production code.

The code should be cleaned and adapted for Laravel.

---

# 5. DESIGN STYLE

The visual direction is:

- Modern
- Minimal
- Clean
- Personal
- Professional
- Blue and white
- Strong typography
- Generous whitespace
- Subtle borders
- Subtle animation

Primary visual colors should remain consistent with the Stitch design.

Avoid excessive:

- Gradients
- Glassmorphism
- 3D effects
- Floating decorative elements
- Particle backgrounds
- Excessive shadows
- Excessive animations
- Generic AI illustrations
- Stock images

Do not add visual elements merely to make the website look more complex.

---

# 6. PUBLIC WEBSITE

The public portfolio consists of:

- Home
- About
- Projects
- Experience
- Skills
- Contact

The navigation should allow users to access these sections/pages.

The homepage must include:

- Personal identity
- Role
- Short introduction
- Social media icons
- CV access
- CTA to projects

---

# 7. ABOUT

About must contain:

- Personal photo
- Name
- Personal description
- Education
- Focus / field

About content must be retrieved from the database.

Do not hardcode personal information in production Blade templates.

Example:

```blade
{{ $about->name }}
```

instead of:

```blade
<h1>Jane Developer</h1>
```

---

# 8. PROJECTS

Projects must be dynamic.

Each project contains:

- Title
- Description
- Image
- Technologies
- Year
- GitHub URL
- Sort order
- Active status

Projects must come from the `projects` database table.

Use Blade loops.

Example:

```blade
@foreach($projects as $project)
    ...
@endforeach
```

Do not hardcode portfolio projects in production views.

When the user clicks a project GitHub button, open the configured GitHub URL.

---

# 9. EXPERIENCE

Experience must be dynamic.

Each experience contains:

- Position
- Organization
- Period
- Photo
- Description
- Sort order
- Active status

Experience data must come from the `experiences` table.

---

# 10. SKILLS

Skills must be dynamic.

Each skill contains:

- Name
- Icon
- Sort order
- Active status

Skills must come from the `skills` table.

The public Skills section should preserve the horizontal scrolling/moving skill animation from the Stitch design.

The animation must:

- Be smooth
- Be continuous
- Not cause horizontal page overflow
- Work on mobile
- Not interfere with page scrolling

Use appropriate overflow handling.

---

# 11. CONTACT

Contact must display:

- Email
- WhatsApp
- Social media

Email should use:

```text
mailto:
```

WhatsApp should use an appropriate WhatsApp URL.

Social media must come from the `social_links` table.

Do not hardcode social media URLs in production templates.

---

# 12. CV

The portfolio must provide access to the current CV.

The CV:

- Must be a PDF
- Must be managed from the admin panel
- Must be stored using Laravel Storage
- Must not rely on an external temporary URL

Admin must be able to:

- Upload CV
- Replace CV
- Delete CV
- View current CV

Public users must be able to:

- Open CV
- Download CV

---

# 13. ADMIN PANEL

The project includes an admin panel.

Admin routes must be protected by authentication.

Admin functionality includes:

- Login
- Dashboard
- About management
- Project management
- Experience management
- Skills management
- Social media management
- Contact management
- CV management

---

# 14. ADMIN AUTHENTICATION

Admin authentication is required.

Admin must be able to:

- Login
- Logout

Unauthenticated users must not be able to access admin pages.

Use Laravel authentication and middleware.

Never store passwords as plain text.

Use Laravel's password hashing.

---

# 15. ADMIN DASHBOARD

Dashboard should remain simple.

Display summary information such as:

- Total projects
- Total experiences
- Total skills
- CV status

Do not create complicated analytics unless explicitly requested.

---

# 16. CRUD REQUIREMENTS

## About

Create:

- Not required as multiple records

Read:

- Yes

Update:

- Yes

Delete:

- No

About should function as a single profile record.

---

## Projects

Create:

- Yes

Read:

- Yes

Update:

- Yes

Delete:

- Yes

---

## Experiences

Create:

- Yes

Read:

- Yes

Update:

- Yes

Delete:

- Yes

---

## Skills

Create:

- Yes

Read:

- Yes

Update:

- Yes

Delete:

- Yes

---

## Social Media

Create:

- Yes

Read:

- Yes

Update:

- Yes

Delete:

- Yes

---

## Contact

Create:

- Not required for MVP

Read:

- Yes

Update:

- Yes

Delete:

- No

---

## CV

Create:

- Yes

Read:

- Yes

Update:

- Yes

Delete:

- Yes

---

# 17. DATABASE

Use the database schema defined in:

`database-schema.md`

The MVP contains:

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

Do not create unnecessary tables.

Do not change the database structure without a clear reason.

If a database change is necessary, update:

`database-schema.md`

as well.

---

# 18. MODELS

Expected Laravel models:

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

Use Eloquent.

Keep models simple and maintainable.

---

# 19. CONTROLLERS

Use controllers to separate application logic from Blade views.

Expected public controllers may include:

```text
HomeController
AboutController
ProjectController
ExperienceController
SkillController
ContactController
```

Admin controllers should be grouped under:

```text
App\Http\Controllers\Admin
```

Examples:

```text
DashboardController
AboutController
ProjectController
ExperienceController
SkillController
SocialLinkController
ContactController
CvController
```

Do not put complex business logic directly inside Blade templates.

---

# 20. ROUTING

Public routes should be clean and readable.

Example:

```text
/
 /about
 /projects
 /experience
 /skills
 /contact
```

Admin routes should use:

```text
/admin
```

Example:

```text
/admin
/admin/about
/admin/projects
/admin/experiences
/admin/skills
/admin/social-links
/admin/settings
```

Protect admin routes with authentication middleware.

Use named routes where appropriate.

Avoid hardcoded URLs in Blade templates.

Prefer:

```blade
route('projects.index')
```

instead of:

```blade
href="/projects"
```

---

# 21. BLADE STRUCTURE

Use reusable layouts and components.

Recommended:

```text
resources/views/

layouts/
    app.blade.php
    admin.blade.php

components/
    navbar.blade.php
    footer.blade.php
    project-card.blade.php
    experience-card.blade.php
    skill-item.blade.php

public/
    home.blade.php
    about.blade.php
    projects.blade.php
    experience.blade.php
    skills.blade.php
    contact.blade.php

admin/
    login.blade.php
    dashboard.blade.php

    about/
        edit.blade.php

    projects/
        index.blade.php
        create.blade.php
        edit.blade.php

    experiences/
        index.blade.php
        create.blade.php
        edit.blade.php

    skills/
        index.blade.php
        create.blade.php
        edit.blade.php

    settings/
        index.blade.php
```

Use components when the same UI appears multiple times.

---

# 22. ASSETS

Do not permanently depend on Stitch's external image URLs.

Images uploaded by the admin must use Laravel Storage.

Recommended structure:

```text
storage/app/public/

profile/
projects/
experiences/
skills/
cv/
```

Create the storage link:

```bash
php artisan storage:link
```

Use Laravel asset/storage helpers when displaying files.

---

# 23. FILE UPLOAD

Validate every upload.

Images should only allow appropriate image formats.

CV must only allow:

```text
PDF
```

Never trust the original file extension alone.

Validate MIME type and file size.

Do not allow executable files to be uploaded as images or CVs.

---

# 24. VALIDATION

All admin forms must have server-side validation.

Examples:

Project:

```text
title        required
description  required
year         nullable
github_url   nullable|url
image        nullable|image
```

Experience:

```text
position       required
organization   required
period         nullable
description    required
photo          nullable|image
```

Skill:

```text
name     required
icon     nullable
```

Social media:

```text
platform   required
url        required|url
```

CV:

```text
file   required|mimes:pdf
```

---

# 25. SECURITY

Follow Laravel security best practices.

Requirements:

- Authentication
- Authorization
- CSRF protection
- Password hashing
- Server-side validation
- Secure file uploads
- Escaped Blade output
- Protected admin routes

Do not expose sensitive information.

Do not commit:

```text
.env
database passwords
API secrets
private credentials
```

---

# 26. RESPONSIVE DESIGN

The website must work on:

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

Always test both:

- Desktop
- Mobile

Check for:

- Horizontal overflow
- Text overflow
- Broken images
- Buttons outside viewport
- Navigation problems
- Incorrect grid behavior
- Skill animation overflow

Mobile navigation should use the mobile menu pattern from the Stitch design.

---

# 27. ACCESSIBILITY

Use semantic HTML where possible.

Examples:

```html
<header>
  <nav>
    <main>
      <section>
        <footer></footer>
      </section>
    </main>
  </nav>
</header>
```

Images should have meaningful `alt` text.

Buttons should use `<button>` when performing actions.

Links should use `<a>` when navigating.

Form fields should have labels.

Do not rely only on color to communicate information.

---

# 28. PERFORMANCE

Keep the portfolio lightweight.

Avoid unnecessary:

- JavaScript libraries
- Animation libraries
- Large images
- External dependencies

Optimize uploaded images where practical.

Use lazy loading for non-critical images when appropriate.

---

# 29. CODE QUALITY

Write clean and maintainable code.

Prefer:

- Reusable components
- Clear naming
- Small controllers
- Form validation
- Eloquent models
- Named routes
- Blade components
- Meaningful variable names

Avoid:

- Huge Blade files
- Repeated HTML
- Inline business logic
- Duplicate CSS
- Duplicate JavaScript
- Unnecessary dependencies

---

# 30. STITCH HTML CONVERSION

When converting Stitch HTML:

1. Preserve visual structure.
2. Extract reusable sections into Blade components.
3. Replace hardcoded content with database values.
4. Replace static links with Laravel routes.
5. Replace external images with Laravel Storage where appropriate.
6. Keep Tailwind classes where useful.
7. Remove unnecessary duplicated code.
8. Keep responsive classes.
9. Preserve the original visual appearance.

Do not blindly copy every line of Stitch HTML into one Blade file.

---

# 31. NO HARD-CODED CONTENT

Production portfolio content must come from the database.

Do not hardcode:

- Name
- Description
- Projects
- Experience
- Skills
- Email
- WhatsApp
- Social media
- CV path

Static design labels are allowed.

Dynamic portfolio data must not be hardcoded.

---

# 32. ACTIVE STATUS

Tables that contain `is_active` must only display active records on the public website.

Example:

```php
Project::where('is_active', true)
    ->orderBy('sort_order')
    ->get();
```

Inactive content remains available in the admin panel.

---

# 33. SORT ORDER

For tables containing:

```text
sort_order
```

display content using:

```php
orderBy('sort_order')
```

Lower values appear first.

---

# 34. ERROR HANDLING

When encountering an error:

1. Read the complete error.
2. Identify the root cause.
3. Inspect related files.
4. Fix the root cause.
5. Run the relevant command/test again.
6. Confirm the fix.

Do not hide errors with temporary workarounds.

Do not remove functionality just to make an error disappear.

---

# 35. DEVELOPMENT PROCESS

Work incrementally.

Recommended order:

### Phase 1

Laravel setup.

### Phase 2

Database configuration.

### Phase 3

Migrations and models.

### Phase 4

Integrate Stitch public UI.

### Phase 5

Connect public UI to database.

### Phase 6

Admin authentication.

### Phase 7

Admin layout.

### Phase 8

CRUD Projects.

### Phase 9

CRUD Experience.

### Phase 10

CRUD Skills.

### Phase 11

About management.

### Phase 12

Contact and social media management.

### Phase 13

CV upload.

### Phase 14

Responsive testing.

### Phase 15

Final testing and cleanup.

---

# 36. IMPORTANT AGENT BEHAVIOR

Before implementing a feature:

1. Read the relevant project documentation.
2. Inspect existing code.
3. Reuse existing components when possible.
4. Do not duplicate functionality.
5. Follow the existing architecture.
6. Make the smallest reasonable change.
7. Test after implementation.

Do not rewrite the entire project when only one component needs modification.

---

# 37. DO NOT ADD UNREQUESTED FEATURES

Do not add:

- Blog
- Testimonials
- Services
- Visitor accounts
- Comments
- Analytics
- Multi-admin
- Messaging system
- Complex dashboard analytics
- Project categories
- Newsletter
- Dark mode

unless explicitly requested.

---

# 38. DESIGN PERSONALITY

The final website should feel like a real developer's personal portfolio.

Avoid generic AI portfolio patterns such as:

- Huge gradient hero
- Excessive glass cards
- Floating blobs
- Excessive 3D elements
- Generic AI-generated illustrations
- Excessive animations
- Excessive card grids
- Fake statistics
- Fake testimonials

The design should communicate:

```text
Personal
Professional
Simple
Modern
Developer-focused
```

---

# 39. FINAL QUALITY CHECK

Before considering the project complete, verify:

## Public

- [ ] Home works
- [ ] About works
- [ ] Projects works
- [ ] Experience works
- [ ] Skills works
- [ ] Contact works
- [ ] Social links work
- [ ] CV works
- [ ] GitHub links work
- [ ] Mobile navigation works
- [ ] Skills animation works
- [ ] No horizontal overflow

## Admin

- [ ] Login works
- [ ] Logout works
- [ ] Dashboard works
- [ ] About CRUD/update works
- [ ] Projects CRUD works
- [ ] Experience CRUD works
- [ ] Skills CRUD works
- [ ] Social media CRUD works
- [ ] Contact update works
- [ ] CV upload works
- [ ] CV replacement works
- [ ] File validation works

## Database

- [ ] Migrations work
- [ ] Seeders work
- [ ] Models work
- [ ] Database relationships are correct
- [ ] No unnecessary tables

## Code

- [ ] No dummy Stitch content remains
- [ ] No broken links
- [ ] No broken images
- [ ] No hardcoded dynamic content
- [ ] No secrets committed
- [ ] No unnecessary dependencies
- [ ] No major console errors
- [ ] No Laravel errors

---

# 40. FINAL PRINCIPLE

The goal is not to generate as much code as possible.

The goal is to build a clean, maintainable personal portfolio that faithfully implements the existing Stitch design while converting it into a real Laravel application with a functional database and admin panel.

Always prefer:

```text
Simple
+
Maintainable
+
Responsive
+
Dynamic
+
Secure
```

over unnecessary complexity.

````

### Struktur folder yang saya sarankan

Setelah `AGENTS.md` dibuat, posisi file kamu kira-kira:

```text
personal-portfolio/
│
├── AGENTS.md                 ← aturan untuk Cursor Agent
├── PRD.md
├── database-schema.md
├── implementation-plan.md
│
└── stitch-design/
    ├── home_personal_portfolio/
    ├── projects_personal_portfolio/
    ├── about_me_personal_portfolio/
    ├── experience_personal_portfolio/
    ├── skills_personal_portfolio/
    ├── contact_personal_portfolio/
    ├── admin_login_portfolio_panel/
    ├── admin_dashboard_portfolio_panel/
    ├── admin_manage_projects/
    ├── admin_manage_experience/
    ├── admin_manage_skills/
    └── admin_cv_contact_settings/
````

**Penting:** jangan masukkan hasil Stitch ke Laravel dulu. Taruh sebagai `stitch-design/` seperti di atas, lalu buka **folder `personal-portfolio` sebagai root project di Cursor**.
