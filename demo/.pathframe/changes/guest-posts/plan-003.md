---
schema: pathframe.plan/v2
change_id: guest-posts
revision: 3
mode: standard
---

# Track and publish the guest posts demo

## Intent
Publish the completed guest-posts implementation as a coherent Laravel demo project on the requested repository branch.

## Requirements
- Track the complete `demo/` project because the remote `main` branch currently has no `demo/` directory.
- Include the existing demo scaffold and the approved guest-posts changes so the committed API can be installed, run, and tested from a fresh checkout.
- Exclude generated Composer dependencies (`demo/vendor/`) and the local SQLite database file (`demo/database/database.sqlite`).
- Commit and push the resulting project to `origin/main`, as requested by the user.

## Design
Stage the complete `demo/` directory, relying on its `.gitignore` to exclude Composer dependencies and the generated local SQLite file. Preserve the current completed implementation and its Pathframe records. Create one commit and push it to the configured `origin` remote's `main` branch. Do not force-push or rewrite history.

## Scope
- In scope: adding the existing demo scaffold, guest API implementation, tests, docs, and Pathframe records under `demo/` to Git; committing; pushing to `origin/main`; verifying the commit and remote branch.
- Out of scope: changing application behavior, modifying files outside `demo/`, changing remotes or branch targets, force-pushing, or publishing packages.

## Tasks
### T01 — Implement and verify guest-scoped post CRUD

```yaml
executor: brain
depends_on: []
context:
  required:
    - demo/.pathframe/changes/guest-posts/plan-002.md
    - demo/app/Http/Controllers/PostController.php
    - demo/tests/ApiTest.php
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
Deliver the approved SQLite-backed anonymous guest identity and post CRUD API.

**Constraints**
No authentication or external dependencies; scope post access to the resolved guest token.

**Acceptance criteria**
- AC01: Guest issuance and ownership-scoped CRUD work as tested.
- AC02: SQLite setup and API use are documented.
- AC03: Existing and new API tests pass.

### T02 — Track and publish the complete demo project

```yaml
executor: brain
depends_on: [T01]
context:
  required:
    - demo/
    - .gitignore
  optional: []
write_scope:
  - Git index for demo/
  - Git commit on current main branch
  - Push current main branch to origin
verification:
  - id: V01
    kind: command
    argv: ["git", "diff", "--cached", "--check"]
    cwd: "."
    timeout_seconds: 30
    required: true
  - id: V02
    kind: command
    argv: ["git", "ls-remote", "origin", "refs/heads/main"]
    cwd: "."
    timeout_seconds: 30
    required: true
```

**Objective**
Publish a complete, runnable version of `demo/` to the configured `origin/main`.

**Constraints**
Stage only `demo/`; rely on `demo/.gitignore` to exclude `vendor/` and the generated SQLite database. Do not modify the remote, force-push, or rewrite history. Stop if the remote branch has advanced incompatibly or push is rejected.

**Acceptance criteria**
- AC01: The commit contains the demo scaffold, approved guest API, tests, documentation, and Pathframe records, but not generated vendor or SQLite database files.
- AC02: The commit passes `git diff --cached --check` before commit.
- AC03: The requested commit is present on `origin/main` and the local worktree is clean after push.

## Acceptance
- AC01: The completed implementation retains the revision 2 acceptance evidence for guest ownership, validation, SQLite setup, and passing tests.
- AC02: The full demo project is committed on the current `main` branch and pushed to `origin/main` without force.
- Final verification: Confirm the staged whitespace check, commit contents, clean local status, and remote `main` commit ID after push.

## Assumptions
- The user wants the previously untracked demo scaffold tracked alongside the feature because the remote contains no demo project to serve as its base.
- The prior revision 2 implementation acceptance remains applicable; only repository tracking and publication are added by this revision.
