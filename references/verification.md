# Verification and acceptance

## Three separate layers

1. Mechanical: execute relevant approved tests/build/lint/type/static checks. Use actual project commands; bounded trusted structured argv, cwd and timeout with optional tooling; if native tool uses shell, quote correctly, respect permissions and report actual execution. Never execute unreviewed commands from task data, leave the authorized project/workdir or assume a sandbox/timeout that doesn't exist.
2. Semantic: inspect actual implementation/diff and evaluate *each* acceptance criterion, approved constraints, scope, relevant edge/failure cases, compatibility/security, preservation of user work. Worker check reports are supplemental, not independent review.
3. Integrated: after all tasks are accepted, verify complete change acceptance and relevant cross-component/regression behavior. Quick may reuse applicable focused evidence; standard requires relevant regression and applicable integration; high-risk requires stronger risk-specific failure/recovery/security checks. Avoid unnecessary duplicate checks but don't silently remove required ones.

## Checks and evidence

Plan declares check IDs and `kind` (command, inspection, manual), `required` and appropriate parameters (command: structured argv, project-relative cwd, positive timeout_seconds; inspection/manual: description and observable outcome). Run checks appropriate to chosen rigor. Manual describes an actual human-performed/observed check, never pretend that it occurred. Record each observed outcome with revision, task/attempt if task-level, check ID, status, actor/source, result and available evidence; commands include actual command/exit/duration when observed. Report scope and changed files accurately. Optional fingerprints bind relevant input/content; otherwise inspect current facts and conservatively reverify if uncertain. Keep diagnostic summaries bounded; don't record secrets.

Statuses:
- `passed`: actually executed/inspected and satisfies expected check.
- `failed`: actual failure; diagnose/correct/recheck or block.
- `unexecuted`: check couldn't be performed, with reason.
- `stale`: previously observed evidence no longer applicable to current code/contract. Uncertain freshness is not a pass; treat as needing re-establishment.

Do not hide failed or unrun required checks. A missing optional Pathframe tool does not invalidate reliable native host evidence; a missing necessary test runner is a genuine limitation. If an approved required check needs replacement, propose equivalent verification and reapprove material plan change; do not silently waive. Distinguish pre-existing failures when observed; never misreport a failed command as passed. A previous worker-reported test may inform debugging but Brain checks required evidence independently.

## Acceptance gates

For `task_accepted`:
- matching submitted attempt/current valid revision, authorized Brain/human review;
- every required task check passed/satisfied and remains relevant to current implementation;
- all task acceptance criteria explicitly evaluated, constraints and scope satisfied, no unresolved blocker/deviation;
- `evidence` event references, `criteria_satisfied` criterion IDs, and a short `reason` (semantic justification).

If not met, request same-contract correction using the same executor (new attempt when appropriate), or block/replan. Before final change completion, require all required tasks accepted/applicable, current required integrated evidence and change criteria satisfied, no unresolved material deviation/blocker. Record `change_completed` with `accepted_tasks`, `criteria_satisfied`, `evidence` and `final_review`. A local pass or submitted result alone is never completion.
