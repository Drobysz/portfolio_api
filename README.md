# Portfolio API

Laravel API for the portfolio public site and admin panel.

## Environment

Required storage values:

```env
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=
AWS_BUCKET=portfolio-drobysz
AWS_URL=
AWS_ENDPOINT=
AWS_USE_PATH_STYLE_ENDPOINT=false
```

The admin panel should point to this API with `NEXT_PUBLIC_API_BASE_URL`, for
example `http://127.0.0.1:8000/api` during local development.

Allow the admin panel origin through CORS:

```env
CORS_ALLOWED_ORIGINS=http://localhost:3000,http://localhost:3001
```

## Routes

Public, read-only routes:

- `GET /api/projects`
- `GET /api/projects/{slug-or-id}`
- `GET /api/stacks`
- `GET /api/stacks/{id}`

Admin routes use Sanctum bearer tokens and require an admin user:

- `POST /api/admin/login`
- `POST /api/admin/logout`
- `GET /api/admin/me`
- `apiResource /api/admin/users`
- `apiResource /api/admin/projects`
- `apiResource /api/admin/stacks`

## Image Storage

The S3 bucket screenshot shows `portfolio-drobysz` with `covers/` and legacy
singular `project/` folders. This implementation keeps that structure:

- Cover image: `covers/{project_id}/{project-slug}-cover.{ext}`
- Main project image: `project/{project_id}/{project-slug}-project.{ext}`

Only object keys are stored in the database. API resources derive public URLs
from the configured Laravel filesystem disk when available.

Both media inputs are validated up to 20 MB. `public/.user.ini` also sets
`upload_max_filesize=20M` and `post_max_size=22M` for PHP environments that
honor per-directory PHP settings.

## Database Notes

The screenshot model showed admins, projects, and stacks. The implementation
uses the existing `users` table for admins with `role = admin`, plus `projects`
and project-local `stacks`. Projects may include a `tag`, for example
`pet-project`, `game`, or `soon`. A stack belongs to one project and has a
`name` plus `technologies` text line, for example `front-end` with
`react, tailwind, sass, framer-motion`.

## Local Commands

```bash
php artisan migrate
php artisan test
./vendor/bin/pint --dirty
```

Seed or create at least one admin user before using `/admin_panel`.
