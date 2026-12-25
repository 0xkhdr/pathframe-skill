# Recovery

## Start with read-only orientation

Recover on explicit resume, persistent reopen, interruption, capability loss, inconsistent records, stale approval/evidence or uncertain worker state. Discover plan revisions and progress (Artifacts). Missing folder = empty project. Never migrate legacy formats or create duplicate change silently.

1. Read recorded plans/events in order; establish latest valid *current* approved revision, proposal/invalidation, accepted tasks, attempt status, pause/cancel/checkpoints and blockers.
2. Inspect actual repository state, baseline/known user edits and host capabilities/activity. Recorded progress is evidence, not proof code remains unchanged. Git is supplemental; conversation-only quick changes can recover only honestly available context.
3. Diagnose discrepancies, missing references, approval ambiguity, unsupported capability, incomplete execution or stale evidence. Preserve all authored plans and prior events. Do not reconstruct unverifiable events as facts.
4. Reconcile known facts through appended events, preserve valid progress, recommend legal next action. If history is malformed/ambiguous, stop affected advancement and ask for specific clarification or safe correction. Do not silently edit complete past records or delete workflow data.
5. Report phase, revision, tasks, active attempt/unknowns, blocker/evidence, next action and whether human required. Continue routine approved work only when safe and current; human must explicitly resume paused work.

## Interruption and recovery routes

| Finding | Action |
| --- | --- |
| Approved task not started | Recompute readiness |
| Interrupted Brain attempt | Inspect partial work and known user changes; resume actual same attempt if continuity established or record interruption and start new attempt after safe reconciliation |
| Submitted result | Inspect/reverify and finish review, not automatic acceptance |
| Confirmed stopped Pinky | Reconcile actual partial changes; retry under same executor if ready or review matching submission |
| Active/unknown Pinky | Observe same worker if supported; block conflicting writers until safe |
| Missing capability | Reassess; missing optional tooling alone is not blocker; required prerequisites need resolution or replan |
| Required test failed/unexecuted | Correct/retry or block; replacement needs applicable revised approval |
| Stale/uncertain evidence | Keep historical fact, record stale/uncertain applicability, rerun appropriate checks |
| Material plan drift or ambiguous approval | Invalidate affected execution approval; new revision/human approval, or confirm ambiguity without inventing |
| Paused | Preserve known prior state and reconcile on human resume; do not schedule work |
| Cancelled/completed | Terminal; preserve records, report unresolved worker state if any; new work ordinarily new change |

Pause/cancel are scheduling/authority decisions, not automated worker termination or destructive revert. If worker stop unsupported/uncertain, disclose and avoid overlapping writes. Never delete `.pathframe/`, restore code/reset Git, fabricate approval or mark tasks accepted from code existence.

## Replan and carry acceptance

Material changes to scope, requirements, constraints, verification requirements, dependencies/authority, or increased risk invalidate execution approval. Record `plan_invalidated` with revision/reason; stop new execution, reconcile active writer safely. Preserve prior plans/progress and present new incremented revision with meaningful difference/risk/affected tasks; check DAG, capability and approval. Before new approval do not fall back to old invalidated revision.

After explicit new approval, record `acceptance_carried` for each previously accepted task whose material contract, relevant dependencies, shared constraints and current evidence still apply (cite original acceptance and reason). Evaluate in dependency order. Uncertain/changed work is not carried; reverify/review/reexecute as needed without gratuitously discarding valid implementation. If evidence becomes stale within same revision, record `verification_stale` and `task_reopened` as needed; assess dependent acceptances, do not pretend unchanged criteria prove current behavior. Terminal historical changes are not reopened silently.

## Optional Doctor boundary

If compatible optional deterministic diagnosis exists, use it when helpful; preview and understand its evidence. Only narrowly safe machine-owned derived state can be repaired with actual authorization. Never automatically rewrite authored intent/history, release an actually active lease, reset/delete code or invent missing approval. If no tool, use native inspection with honest weaker guarantees.

Example orientation: 'Standard change, revision 1 approved; T01 accepted, T02 interrupted in attempt T02-A01. Worker confirmed stopped; partial controller exists; tests incomplete. Next: retry Pinky as T02-A02 under same contract after reconciliation.' If worker state unknown, say blocked instead.
