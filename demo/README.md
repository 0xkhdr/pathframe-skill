# Pathframe Laravel demo

A minimal Laravel 12 JSON API with SQLite-backed guest-owned posts and fixed sample
tasks. There are no user accounts or login endpoints; guests use a private API
token to identify which posts belong to them.

## Run locally

Requires PHP 8.2+ with Laravel's required PHP extensions and Composer.
From the repository root:

```sh
cd demo
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

| Endpoint | Behavior |
| --- | --- |
| `GET /api/health` | Returns `{"status":"ok"}` |
| `GET /api/tasks` | Lists the sample tasks under `data` |
| `GET /api/tasks/1` | Returns one task under `data`; unknown IDs return JSON `404` |
| `POST /api/guests` | Creates an anonymous guest record and returns its token once |
| `GET /api/posts` | Lists posts belonging to the guest token |
| `POST /api/posts` | Creates a post with `title` and `body` |
| `GET /api/posts/{id}` | Returns one of the guest's posts |
| `PUT/PATCH /api/posts/{id}` | Updates a guest's post |
| `DELETE /api/posts/{id}` | Deletes a guest's post |

```sh
curl http://127.0.0.1:8000/api/tasks
curl -X POST http://127.0.0.1:8000/api/guests
vendor/bin/phpunit --bootstrap vendor/autoload.php tests
```

Save the token returned by `POST /api/guests` on the client. Send it on every
post request in the `X-Guest-Token` header. Anyone who obtains that token can
access the guest's posts, so clients should store it privately. Missing or
invalid tokens return `401`; a post not owned by the guest returns `404`.
Post create requires a string `title` (maximum 255 characters) and string
`body`. Updates accept either or both fields.

## Practice with Pathframe

Use the repository's [`SKILL.md`](../SKILL.md) to plan a change. A small first
exercise is adding an optional `completed` filter to `GET /api/tasks`. The routes
live in `routes/api.php`, and the API behavior is covered in `tests/ApiTest.php`.
