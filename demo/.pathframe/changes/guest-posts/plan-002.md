---
schema: pathframe.plan/v2
change_id: guest-posts
revision: 2
mode: standard
---

# Guest-owned posts API

## Intent
Add persistent post CRUD endpoints to the Laravel demo and associate each post with one anonymous guest record, without account authentication.

## Requirements
- Guests can create one durable guest record and retain an opaque token for subsequent API calls.
- Post create, list, read, update, and delete operations are scoped to the guest identified by the token; a guest cannot read or modify another guest's posts.
- Persist guest and post data in SQLite.
- Validate post input and return JSON responses with appropriate success, validation, and not-found statuses.
- Existing health and task endpoints continue to work.
- Make the existing API test harness resolve Laravel's `api` middleware group, which currently fails before executing any request.

## Design
Use Laravel's database and migration facilities with SQLite. A guest-creation endpoint issues an unguessable token once and stores only its hash. Clients send the token in an `X-Guest-Token` header; it is an anonymous ownership capability, not account authentication. Posts are related to the guest row and all post queries are constrained by that relation. This API-token approach supports browser and non-browser clients without relying on cookie middleware. Define the API middleware group in the Laravel bootstrap configuration so the existing and new HTTP tests can execute.

## Scope
- In scope: SQLite configuration suitable for local setup, guest and post migrations/models, guest issuance, guest-scoped post CRUD endpoints, input validation, API middleware group bootstrap configuration, API tests, and concise README endpoint/setup documentation.
- Out of scope: user accounts, login/authentication, frontend or cookie-based identity, deployment, and production database operations.

## Tasks
### T01 — Implement and verify guest-scoped post CRUD

```yaml
executor: brain
depends_on: []
context:
  required:
    - demo/routes/api.php
    - demo/tests/ApiTest.php
    - demo/bootstrap/app.php
    - demo/composer.json
    - demo/README.md
  optional: []
write_scope:
  - demo/app/
  - demo/routes/api.php
  - demo/database/
  - demo/bootstrap/app.php
  - demo/tests/ApiTest.php
  - demo/.env.example
  - demo/README.md
verification:
  - id: V01
    kind: command
    argv: ["vendor/bin/phpunit", "--bootstrap", "vendor/autoload.php", "tests"]
    cwd: "demo"
    timeout_seconds: 180
    required: true
```

**Objective**
Deliver a working SQLite-backed anonymous guest identity and post CRUD API, and repair the minimal bootstrap's API middleware configuration so the regression suite can run.

**Constraints**
Do not add authentication or external dependencies. Never accept a guest identifier from the post body as proof of ownership. Store the guest token hash rather than the raw token. Keep all post operations scoped to the resolved guest.

**Acceptance criteria**
- AC01: A guest can be created once and receives an opaque token usable through the documented API header.
- AC02: A guest can create, list, retrieve, update, and delete only their own persisted posts; another guest cannot access those posts.
- AC03: Invalid input and missing/invalid guest tokens produce appropriate JSON error responses.
- AC04: SQLite migrations and documented local setup support a fresh demo installation.
- AC05: Existing health and task endpoints pass their tests, and tests cover guest isolation and CRUD behavior.

## Acceptance
- AC01: The implemented endpoints satisfy the guest issuance and ownership-scoped CRUD behavior described above.
- AC02: Fresh SQLite schema setup and README instructions are consistent with the API.
- AC03: The existing API test harness can execute HTTP requests, and all existing and new API tests pass.
- Final verification: Run `vendor/bin/phpunit --bootstrap vendor/autoload.php tests` from `demo`; review the changed files and verify all ACs, including isolation behavior.

## Assumptions
- The intended guest identity is API-client-managed: the client stores the issued token and sends it as `X-Guest-Token`. This avoids assuming a browser cookie and is suitable for both browser and non-browser API clients.
- “Each guest should have single record” means one guest row per issued token, not an automatically deduplicated identity across different browsers or devices.
- The existing test harness failure is a minimal-app bootstrap configuration defect; fixing it is required to execute the plan's regression checks.
