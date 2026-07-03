# Laravel Client Notes API Exercise

## Context

This is a small anonymized Laravel exercise. It uses real Laravel routing, validation, Eloquent models, migrations, and feature tests through Orchestra Testbench. It is not copied from any production project.

The API manages notes that belong to clients.

## Task

Implement the missing behavior in `app/Http/Controllers/ClientNoteController.php` so the feature tests pass.

## Requirements

- `GET /api/clients/{client}/notes` returns only notes owned by the route client.
- Listed notes are ordered by newest first.
- `POST /api/clients/{client}/notes` creates a note for the route client.
- The request body must not be allowed to choose or override `client_id`.
- `PATCH /api/clients/{client}/notes/{note}` updates only a note owned by the route client.
- Cross-client note updates must return 404.
- `title` is required, must be a non-empty string, and must be at most 120 characters.
- `body` is nullable and must be a string when present.
- `due_date` is nullable and must be formatted as `YYYY-MM-DD` when present.
- `is_resolved` is optional boolean and defaults to `false` on create.

## Run Tests

```bash
composer install
vendor/bin/phpunit
```

## Senior Discussion After Implementation

Be prepared to explain:

- How you would add authentication and client authorization.
- Why the route client should own `client_id` instead of the request body.
- Whether this should use Form Request classes or stay in the controller.
- What additional tests you would add before shipping.
- How this API should behave if notes later trigger non-blocking side effects.
