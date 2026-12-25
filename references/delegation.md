# Delegation — Brain and Pinky

## Choose before approval

Brain is default. Pinky is an optional host-native executor for meaningful independent, bounded work. Keep ambiguous requirements, architecture, coordination and final acceptance with Brain. Check host support and permission to launch, return results and access the required workspace/context. If incapable, propose Brain before approval. A mandatory role registry is not needed; the task mission and contract suffice. Declared role/context must be available if used.

Do not launch workers unless host/tool instructions permit. Do not infer sandbox, cancellation, isolation, parallel editing, worktree, lease or shared workspace guarantees. The initial baseline permits one active code-writing Pinky and no conflicting writer.

## Preflight and launch

1. Verify current plan approval, delegated task ownership and dependencies, checkpoint permission, required context, worker ability and bounded scope. Check no conflicting active/unknown writer.
2. Inspect baseline/known user edits and derive [task packet](../assets/task-packet.md) (Context). Specify plan revision, task and unique attempt, constraints, acceptance, verification, authority and return contract. A worker with a separate workspace needs explicit safe reconciliation; don't assume merge support.
3. Record `task_started`/attempt before launch. Use the host-native delegation interface (if permitted), passing only necessary context and the packet: implement this approved task only; read required context; report result including discoveries, changes, observed checks, blockers, deviations; do not alter plan/progress, change owner, accept yourself or begin other tasks.
4. Receive [task result](../assets/task-result.md). Check revision/task/attempt/executor exactly, actual worker status and actual workspace changes. Missing/mismatched return, unverifiable scope or unknown worker liveness require reconciliation, not acceptance.
5. Record submitted result only for matching submission, then Brain independently verifies and semantically reviews. Worker-reported checks are supplemental. Request changes under same approved ownership when correction is needed; record a new attempt if a genuinely new invocation follows. Never mark worker's self-reported success as acceptance.

## Failure

- Definitively failed before mutation: record failed/blocked attempt and retry same authority when prerequisites hold.
- Worker ended with partial change: preserve it, inspect actual files and safely resume/retry under same contract.
- Worker active: observe/resume same attempt when host actually supports it; no overlapping writer.
- Worker end state unknown: block conflicting edits until quiescence or safe non-conflicting state is established. A vanished response, pause, or cancellation request is not proof of termination.
- Missing capability after approval: block delegated task; retry later or explicitly replan/reapprove changed executor. Brain must not fix delegated implementation silently.
- Scope deviation: inspect, preserve user changes, get decision for material expansion and reapprove. Unsafe/uncertain state is blocker.

Attempt records are advisory coordination only; optional tooling may enforce exclusive claims/leases. Never invent that mechanism or bypass an actually enforced lock. Reconcile actual state before releasing/retrying. New worker identity for a new attempt within the same approved authority does not by itself require reapproval; changing ownership does.
