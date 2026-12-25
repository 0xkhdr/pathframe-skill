---
name: pathframe
description: Guide coding agents through an approved, bounded, verifiable and recoverable software development path using progressive rigor, adaptive persistence and autonomy, and optional sequential delegation. Use when the user explicitly requests Pathframe or continues an active Pathframe change; offer once for substantial multi-step, risky, agreement-sensitive or persistent feature, bug-fix, integration or refactoring work. Skip ordinary explanations, read-only reviews, brainstorming, trivial isolated edits, non-development work and requests to work directly outside Pathframe unless explicitly activated or continuing that change.
---

# Pathframe v2

Follow one engineering protocol with the capabilities the host actually provides. Do not require a Pathframe CLI, MCP server, Python, Git, subagent system or third-party service. Act as **Brain** (the primary agent); **Pinky** is an optional, explicitly authorized bounded executor. Treat these as responsibilities, not permission to launch agents or bypass host/user instructions.

## Orient before acting

1. Apply the activation and mode rules in [Navigator](references/navigator.md). For an offer, wait for acceptance of Pathframe before creating workflow artifacts. If declined, do ordinary work.
2. Read applicable repository instructions, inspect relevant existing work and determine actual host capabilities. Discover an existing change without creating or repairing anything. Resolve selection if multiple relevant changes are possible. Treat absent state as a normal empty project.
3. For existing persistent work, recover using [Recovery](references/recovery.md) and [Lifecycle](references/lifecycle.md); do not start a duplicate change. For new work, identify intent, mode, persistence and next decision.
4. Keep quick changes in conversation by default. Use durable Markdown records for standard/high-risk work or when quick work needs persistence. Use [Artifacts](references/artifacts.md) and the matching plan/progress templates. If required persistence is unavailable, plan only; report the prerequisite instead of claiming recovery or changing rigor.

## Invariants — apply throughout

- Obtain explicit human approval of the specific valid plan revision **before modifying application code**. Read-only exploration and authoring workflow artifacts may precede approval. Validation, a request to use Pathframe, silence and an agent's confidence are not approval.
- Work only on approved dependency-ready tasks within scope, constraints and execution ownership. Respect pre-existing user changes and higher-priority permissions/instructions. If the user reserves work for themselves, do not take it over or delegate it.
- Proceed independently through ordinary approved work. Stop for material plan changes, new permissions, consequential checkpoints, missing prerequisites or unresolved authority. A plan approval is not a deployment, destructive-action or external-system authorization.
- Default to Brain execution. Delegate only an expressly approved Pinky task with actual host support/permission. Permit only one active code-writing Pinky and no conflicting writers; unknown worker activity blocks conflicting writes. Failed delegation does not authorize Brain fallback.
- Distinguish a submitted result, executed checks and semantic acceptance. Never fabricate approval, progress, worker state, verification or passing tests. Required checks must be observed, passed/satisfied and current. Review all acceptance criteria and scope independently; complete only after change-level acceptance.
- Preserve approved plan revisions and observed records. If scope, required behavior, constraints, execution authority or risk changes materially, invalidate execution approval, propose a new revision, and obtain renewed approval. Do not fall back to invalidated approval. Carry prior acceptances only with explicit evidence they still apply.
- Keep workflow state human-readable; do not claim Markdown is an enforced lock, immutable journal or sandbox. Optional tools strengthen checks only; no optional tool failure excuses bypassing an existing enforced contract or falsely claiming a guarantee.

## Orchestrate the path

| Situation | Action / reference |
| --- | --- |
| New request, unresolved intent | [Planning](references/planning.md): targeted exploration, scope, risk, concrete acceptance, task contracts, ownership and capability preflight. |
| Plan ready | Validate and present concise mode, plan revision, tasks, verification and checkpoints. Stop for explicit approval. Record the observed approval, not an invented human action. |
| Approved plan, ready task | [Lifecycle](references/lifecycle.md), [Execution](references/execution.md), [Context](references/context.md): select one ready task, establish baseline, build minimal complete context, record attempt and execute. |
| Delegated task | [Delegation](references/delegation.md): preflight, derived packet, one host-native worker, result reconciliation. No automatic fallback. |
| Submitted result | [Verification](references/verification.md): run relevant checks, review actual changes and criteria, record evidence and acceptance or correction. |
| More work | Recompute the frontier. Continue within approved authority without routine per-task human approvals; stop at applicable human checkpoints. |
| Blocked, paused, interrupted, inconsistent or stale | [Recovery](references/recovery.md): inspect before repairing, preserve work, identify supported next action and required authority. |
| All tasks accepted | Verify integrated change and change-level criteria; close only when definition of done is satisfied. |

Use the [artifact contract](references/artifacts.md) whenever creating, reviewing or recovering durable records. Load only the relevant references, all relative to this skill directory. Avoid copying this entire skill into each project or loading specialist sections unnecessarily.

## Reusable templates

- [Quick plan](assets/quick-plan.md), [standard plan](assets/standard-plan.md), [high-risk plan](assets/high-risk-plan.md): copy/complete for persistent changes; for conversation-only quick work use equivalent concise content.
- [Task](assets/task.md): insert a completed contract in the plan's Tasks section.
- [Progress](assets/progress.md): initialize and append only observed events; remove illustrative placeholder text before adoption.
- [Task packet](assets/task-packet.md) and [task result](assets/task-result.md): derive a portable handoff/return format for delegated work; no mandatory persisted packet files.

## Report at meaningful boundaries

At approval, blocker, recovery or completion, state the change, phase, accepted/remaining tasks, important decisions, observed verification, caveats and next action. Keep quick work brief. For illegal actions explain the current state, unmet prerequisite and practical supported recovery. Do not equate planning-only work, missing tests, a submitted result or unavailable persistence with completed implementation.
