# Artifact contracts — pathframe v2

Use these human-readable files as the v2 canonical durable representation. A pure skill follows them without any parser. Optional tooling must implement the same rules; no alternate truth or claimed mechanical enforcement. Conversation-only quick work has equivalent facts and gates without literal file/ID ceremony. Do not interpret legacy v1 files as these contracts.

## Identity, location and ownership

- `.pathframe/changes/<change-id>/plan-NNN.md` and `progress.md` under the actual project root; no mandatory configuration/init, state projection, journal, database or Git commit. Create only for accepted persistent Pathframe use. Keep existing files and user work intact.
- change_id: safe lower-case slug of letters/digits/hyphens, no separators/traversal. Revision: positive increasing integer starting at 1; filename zero-padded to at least three digits. Task ID: T plus digits, stable across revisions for the same logical work; never reuse for unrelated task. Attempt ID: task ID plus -A and increasing digits, unique by change even across revisions. Event: E plus increasing digits, unique ordered in progress.
- Material plan and decisions are authored by human/Brain; historical proposed/approved files and observed records preserved. Folder paths and read/write references are scoped to the authorized project; no traversal/symlink escape. Only use an isolated large-plan layout after explicitly defining what versioned task files are covered by approval; inline tasks are the initial portable default.
- On promotion from conversation, persist only reliably established proposal/approval/observed events. If material content or authority is uncertain, obtain renewed approval rather than invent history.

## Plan

Use [mode templates](../assets/quick-plan.md) ([standard](../assets/standard-plan.md), [high-risk](../assets/high-risk-plan.md)). YAML frontmatter required: schema `pathframe.plan/v2`, change_id, revision, mode (quick|standard|high-risk); optional checkpoints list. Title heading, sections below. Complete all placeholders before proposal. Each plan has at least one task, coherent scope/non-goals, and observable change-level criteria with AC identifiers (unique within change-level acceptance); plan may define integrated check IDs. Required sections:
- All: Intent, Scope, Tasks, Acceptance (include final verification strategy).
- Standard/high-risk: Requirements, Design.
- High-risk: Risks, Rollout, Recovery.
- Assumptions or additional sections when informative; no unresolved *material* questions at approval.

Checkpoint: id (CP plus digits, unique per revision), applicable before/after task or clearly stated trigger, reason and requires: human_approval. Record explicit decision at the boundary; earlier plan approval is not checkpoint approval. Preserve approved plan; draft changes before presentation fine, but after presentation material revision must increment and be proposed/approved anew. No implicit carry of old approval.

## Inline task

Heading `### T01 — Short title`; ID from heading. Immediately follow by fenced YAML with executor (brain|pinky), depends_on (list of existing IDs, no cycle), context.required/optional (arrays of paths or targeted references), write_scope (project-relative paths/areas; explicit empty list for read-only), verification (list of check contracts). Use **Objective**, **Constraints**, **Acceptance criteria** text (observable AC IDs unique within task). At least one criterion and an appropriate required verification strategy. Empty lists only when genuinely empty. Optional role if defined and accessible; no unnecessary role field. Check contract: id V plus digits unique in its task or change-level subject, kind command|inspection|manual, required boolean; command uses nonempty argv array, relative cwd, positive timeout_seconds; inspection/manual uses description. Optional check fields may be omitted only when not applicable. Change-level checks may be specified in a fenced YAML verification block under Acceptance, or reference applicable task checks explicitly with criteria mapping; scope is distinct from task check IDs. See [task](../assets/task.md). Reject missing placeholders, invalid references/cyclic dependencies, material ambiguities and infeasible capabilities before approval.

## Progress

[Template](../assets/progress.md). Frontmatter schema `pathframe.progress/v2`, change_id. Append `## E0001 — Short description` plus one fenced YAML block per event. Heading is identity; fields: type, actor (human|brain|pinky), recorded_by when different from actor; revision when applicable; task_id and attempt_id when related to an execution attempt; evidence, reason and other relevant refs as below. Time optional only if known. Narrative may follow for human clarity, but structured fields carry event facts. Record verifiable observed events only; human approval recorded by Brain is `actor: human, recorded_by: brain` plus actual approval evidence, not Brain impersonation. Evidence may be a referenced event ID, observed result/file/command, or faithful quote/summary of explicit human decision with locator when available. Do not claim an audit-proof transcript or cryptographic signature. No secrets or giant logs.

| Type | Essential additional facts |
| --- | --- |
| change_opened, planning_started | change/goal or reason, applicable revision if assigned |
| plan_proposed | revision, valid proposal summary/path |
| plan_approved | revision, explicit human approval evidence |
| plan_invalidated | revision, material reason and affected work |
| task_started | revision, task_id, attempt_id, executor, observed baseline/scope |
| task_submitted | matching revision/task/attempt, executor, observed result, changed files, reported checks/discoveries/deviations |
| task_interrupted | attempt, known/unknown worker state, evidence, next action |
| verification_recorded | revision, task_id/attempt_id for task-level or subject: change, check_id, status passed/failed/unexecuted, source (native/deterministic/inspection/manual/worker), result, actual command/exit if observed |
| verification_stale | affected verification event(s), reason, relevant tasks |
| task_accepted | revision, task_id, attempt_id, evidence (event IDs), criteria_satisfied (criterion IDs), reason (semantic review); Brain/human |
| changes_requested, task_reopened | revision/task, reason, relevant evidence and next action, same authority unless replan |
| acceptance_carried | new approved revision, task, original acceptance event, evidence applicability and dependency basis |
| blocked, unblocked | revision/task/attempt if applicable; reason, observed prerequisite status, next action; task scope vs change scope unambiguous |
| recovery_diagnosed, recovery_resolved | evidence, diagnosis, actual resolution or next action; no automatic authority change |
| checkpoint_approved | revision, checkpoint id, human decision evidence and permitted action |
| paused, resumed, cancelled | human decision evidence, known phase/attempt state and reason if available |
| change_completed | revision, accepted_tasks (task IDs), evidence (event IDs), criteria_satisfied (change criterion IDs), final_review, limitations (if any) |

Use the exact key `criteria_satisfied` for both `task_accepted` and `change_completed` (not `satisfied_criteria`). Use `evidence` for cited event IDs; `accepted_tasks` lists task IDs at completion. Example task acceptance (illustrative, not an event to copy into history):

```yaml
type: task_accepted
actor: brain
revision: 1
task_id: T01
attempt_id: T01-A01
evidence: [E0003]
criteria_satisfied: [AC01]
reason: Independent review confirms the criterion and required check.
```

Source `worker` verification is supplemental. Evidence freshness and state are derived from events and observed files, not event headings alone. For machine tools enforce legal lifecycle sequence, positive ordered IDs, matching revisions/attempts/dependencies, actor authorization and applicable checks. If an event is incomplete or contradictory, diagnose affected state; preserve history and do not silently fabricate a fix. No independent mutable state file is required. If no parse tool, use native reads and the same logic.

## Packet and result

Use [packet](../assets/task-packet.md) (schema `pathframe.task-packet/v2`) derived from approved current task: change_id, plan_revision, task_id, attempt_id, executor, objective, depends_on with accepted runtime facts, context (required/optional or delivery refs), write_scope, constraints, acceptance (IDs and descriptions), verification (same check contracts), applicable checkpoint/authority, baseline/context omissions where needed. It does not supersede plan. Worker cannot modify/approve plan or accept own task. No mandatory packet file.

Use [result](../assets/task-result.md) (schema `pathframe.task-result/v2`): matching identifiers/executor, status submitted|failed|blocked|interrupted, summary, observed changed_files (report unknown/limitations explicitly), reported verification, discoveries, blockers, scope_deviations. Validate identity and actual workspace; no self-acceptance. Record attempt/result in progress or conversation. Optional fingerprint, timeout details, host capability declarations and lease IDs only if actually available.
