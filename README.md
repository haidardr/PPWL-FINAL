# PPWL-FINAL — Portfolio Projects
Nama: Haidar Daffa Rasyiqin

NIM: 25/562020/SV/26719

Kelas: PL3B1

Aplikasi web manajemen portfolio project berbasis Laravel 13 yang mencakup autentikasi berbasis role, CRUD + Soft Deletes, upload thumbnail & gallery, search/filter/sorting dinamis, REST API + rate limiting, cache invalidation, queue worker, automated feature tests, dan konfigurasi Docker Compose.

## Akun Contoh
- **Admin:** `admin@example.com` / `password123`
- **User:** `user@example.com` / `password123`

## Instalasi Lokal
1. `composer install && npm install && npm run build`
2. `cp .env.example .env && php artisan key:generate`
3. `php artisan storage:link`
4. `php artisan migrate:fresh --seed`
5. `php artisan serve` dan `php artisan queue:work`

## Daftar Endpoint API
- `GET /api/projects` (mendukung `?search=` dan `?category=`)
- `GET /api/projects/{slug}`
- `GET /api/categories` (beserta `projects_count`)
- `GET /api/technologies` (beserta `projects_count`)

## Deployment (Docker Compose)
Salin `.env.example` ke `.env`, sesuaikan kredensial MariaDB (`DB_HOST=db`), lalu jalankan:
`docker compose up -d --build`
`docker compose exec -u www-data app php artisan migrate --force`
`docker compose exec -u www-data app php artisan optimize`

## ERD
```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email
        string role
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug
    }
    TECHNOLOGIES {
        bigint id PK
        string name
        string slug
    }
    PROJECTS {
        bigint id PK
        bigint category_id FK
        string title
        string slug
        string author
        bigint price
        string status
        date project_date
        boolean is_featured
        string thumbnail
        timestamp deleted_at
    }
    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        int sort_order
    }
    CONTACTS {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
    }
    CATEGORIES ||--o{ PROJECTS : has_many
    PROJECTS ||--o{ PROJECT_IMAGES : has_many
    PROJECTS }o--o{ TECHNOLOGIES : belongs_to_many
```

## Link Video UAS

- Video Demo & Bedah Kode: https://drive.google.com/drive/folders/1f5kERQZhF_2n6F0pnCImH9dYnAIy0-15?usp=sharing
