# Execution

## Task loop

1. Reconstruct current authorization; ensure selected task is approved, dependency-ready, within scope, and assigned to the actual executor. Resolve blockers/checkpoints before acting.
2. Inspect relevant existing file changes and user edits before writing. Use available observational tools; record a task baseline (relevant paths, known pre-existing changes, useful identity if available). Git is optional and not lifecycle authority.
3. Read targeted context per Context. Record a unique started attempt with revision, task, executor and baseline. For persistent work record before launching/editing. If recording is required but unavailable, stop before further mutation.
4. Brain implements Brain-owned work; for Pinky read Delegation before launch. Do not launch any unapproved worker or conflicting writers. Preserve unrelated edits; avoid speculative refactors/dependencies.
5. Submit result with summary, actual changed evidence, verification done, discoveries, blockers and deviations. Inspect actual changes, not only claimed paths. If result/ownership uncertain, recover.
6. Run independent verification and semantic review (Verification). Record evidence, then accept, request same-contract correction, or block/replan.
7. Recompute frontier and continue with approved work; when all accepted, perform integrated acceptance. Report meaningful progress rather than narrating routine tool calls.

## Adaptive autonomy

Continue ordinary implementation decisions and small corrections within the approved contract without extra approvals. Stop for material changes to requirements, constraints, risk, scope, dependencies, verification requirements or execution authority, missing prerequisite, unresolved unrelated changes, host permissions or a human checkpoint.

Before a checkpoint, identify the specific action and consequence, obtain actual authorization and record `checkpoint_approved` with revision/checkpoint, scope of decision and evidence. Plan approval alone never authorizes deployment, irreversible operations, arbitrary destructive commands or external changes. Platform and project permissions still apply. A proposed production migration can be planned/tested without running against production.

Inspect out-of-scope changes and distinguish user edits from task edits. Exclude/correct unintended task changes only when safe and permitted; never destructively revert unrelated work. Report uncertain authorship; obtain explicit decision for necessary expansion and replan. Scope is advisory unless actual host enforcement exists. If plan material changes, preserve prior revision and use Recovery; do not continue under invalidated authority.

## Close

Only close when all required tasks are accepted against current plan, integrated criteria and required checks pass/satisfy with current evidence, deviations resolved, no blockers, and records accurate. Present actual delivered work, changed files, commands and observed results, unresolved limitations, decisions and durable record location if applicable. If blocked or awaiting human action, report the precise state and actionable next step instead of claiming completion.
