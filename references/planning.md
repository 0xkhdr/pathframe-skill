# Planning

## Explore, then resolve intent

Read relevant project instructions and inspect existing code, conventions, dependencies, user changes, actual test/build commands and current risks. Exploration does not modify application code. Investigate available evidence before asking questions. Distinguish requirements, constraints, preferences, assumptions, non-goals and open decisions; clarify only material unknowns. Do not manufacture decisions or ask the human for facts the repo establishes.

## Design and decompose

- Quick: compact intent, scope, task contract(s), focused acceptance and verification; use existing patterns.
- Standard: add requirements, approach/trade-offs, dependency-aware tasks, integrated behavior and regression checks.
- High-risk: add risk/failure analysis, rollout/recovery, safeguards, verification of important failure paths and consequential checkpoints. Distinguish a proposed production operation from authorization to execute it.

Use [the artifact contract](artifacts.md) and plan/task templates for persistent plans. Tasks deliver identifiable outcomes, not arbitrary file creation/coding/testing steps. Choose clear objectives and observable acceptance; design the technical approach without over-specifying internal code decisions. Reuse existing abstractions rather than introduce unnecessary layers/dependencies. Declare explicit ownership (`brain` default, `pinky` only where supported and meaningful), bounded write scope, required and optional context, verification and dependencies. Respect other human-owned work under applicable agreements; do not assign it to Brain or Pinky without the human's authorization.

Validate before presenting: unique IDs, valid references, acyclic dependency graph (each dependency exists, no self/cycles), coherent scope, requirements and change-level acceptance; all material decisions resolved; actual capability to access essential context, edit, run required checks, return workers and persist if required; no undeclared mandatory specialist roles. Verify required commands are known/trusted and appropriate to the project. Don't invent a runner, lease, role or unavailable tool. Resolve missing capabilities before approval or explicitly block. A contract may use a justified manual/inspection check when automated testing is unavailable and that meets actual risk/behavior needs; never lower rigor by replacing necessary executed tests with unsupported claims.

## Approval gate

Present a reviewable proposal with mode/reason, persistence, plan revision when applicable, goal, scope/non-goals, important technical decisions/risks, tasks and identities, verification, executor and checkpoints. For quick changes keep it compact. Wait for clear explicit user approval of that proposal; a clear approval response after presenting it is sufficient. Initial implementation request, skill invocation, silence, validation, tool success or a worker response is not approval. Record the actual human decision with reference/quote or faithful summary. If approval is ambiguous, ask a focused question rather than self-approving.

No application implementation before approval. Persist workflow artifacts before the gate when required; optional validators may run read-only checks. Treat proposed revisions as distinct records; material changes to a presented proposal need a new proposal/revision. Approved plan material is never overwritten. Human plan approval supports ordinary work in scope, not separate consequential action permissions. See Execution and Recovery for checkpoints and replanning.
