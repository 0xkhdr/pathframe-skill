# Pathframe v2 — Deterministic Tooling Specification

**Status:** Proposed optional tooling design; not implemented.  
**Parent specification:** Pathframe v2 — Complete Repository Analysis and Design Specification  
**Related project:** [0xkhdr/pathframe](https://github.com/0xkhdr/pathframe)  
**Core skill:** Pathframe v2 (dependency-free Markdown skill)

> The agent reasons. Pathframe makes the path visible, packages the work, validates transitions, and preserves recovery.

## 1. Purpose

Pathframe v2 is designed as a skill-first hybrid engineering protocol. Its core workflow must operate using the coding agent's available native capabilities, without a mandatory executable, MCP server, scripting runtime, or external service.

Deterministic tooling is an **optional reliability layer**, not a replacement for Brain, Pinky, or the skill.

The intended tools automate checks and operations that benefit from repeatability, exact validation, and observable evidence. They should reduce agent interpretation errors, not introduce a second workflow that must be followed.

### Accepted architectural constraints

- Skill-first hybrid architecture.
- Adaptive persistence: conversation for appropriate quick changes, workspace records for standard/high-risk changes.
- Adaptive autonomy: routine approved tasks proceed independently; consequential actions require explicit human checkpoints.
- Sequential delegation: one active code-writing Pinky at a time; no conflicting writer when activity is uncertain.
- The same Pathframe v2 protocol and artifact contracts apply with and without tooling.
- Missing optional tools must not prevent native engineering work when prerequisites are otherwise available.
- An actually enforced authority boundary or active lease must not be bypassed by falling back to the skill.

### Scope

This document defines the deterministic capabilities we intend to build, their proposed command contracts, safety constraints, integration with the skill, and implementation sequence. It is a roadmap/technical specification, not a report of implemented features. Exact command flags and response schemas below are proposed design choices; they need implementation and compatibility tests before becoming stable.

---

## 2. Architecture

```mermaid
flowchart TD
    H[Human: intent, approval, checkpoints] --> B[Brain: Pathframe skill]
    B --> N[Native host capabilities]
    B --> T[Optional deterministic tooling]
    N --> W[Project workspace]
    T --> A[Canonical artifact reader and validator]
    A --> W
    T --> O[Observed facts and typed diagnostics]
    O --> B
    B --> P[Optional Pinky: one bounded task]
    P --> W
```

### Responsibilities

| Layer | Responsibility |
| --- | --- |
| Human | Approve a specific plan revision, authorize consequential actions, decide material scope and ownership changes |
| Pathframe skill / Brain | Interpret intent, choose mode, design plans, coordinate execution, evaluate semantic correctness, recover and explain the next action |
| Deterministic tools | Parse, validate, derive status, fingerprint content, assemble context, execute approved checks, diagnose structural inconsistencies |
| Host | Provide actual filesystem, terminal, permission, sandbox and worker capabilities |
| Workspace | Store the canonical plan revisions and observed event records |

The tool layer must not:

- Reason about product intent or implementation choices.
- Decide whether code semantically satisfies user requirements.
- Approve plans on behalf of the human.
- Launch coding agents or own the agent runtime.
- Treat its own passing checks as task acceptance.
- Introduce a mandatory project-management server, database, Git lifecycle or separate state authority.

### One protocol, two execution paths

| Operation | Core skill without tooling | Skill with deterministic tools |
| --- | --- | --- |
| Orient | Inspect plan and progress | Derive structured status |
| Validate | Review contract, DAG, scope and prerequisites | Parse and validate mechanically |
| Detect drift | Inspect approved version and observed changes | Compare recorded fingerprints |
| Package context | Select appropriate reads and assemble packet | Materialize bounded reproducible packet |
| Verify | Run approved native checks and record results | Run approved structured commands and return precise evidence |
| Recover | Inspect facts and reconcile | Produce deterministic Doctor diagnostics |
| Coordinate delegation | Record active attempt and check actual host status | Optionally enforce an exclusive managed execution claim |

---

## 3. Tool inventory

The original design identified six public operations and an optional future lease capability.

| Operation | Primary component | Purpose | Side effects |
| --- | --- | --- | --- |
| `status` | Navigator | Discover and derive current workflow state and next legal action | Read-only |
| `validate` | Planner / Navigator | Validate artifact structure, references, dependencies, authority and event integrity | Read-only |
| `fingerprint` | Verifier / Recovery | Identify plan/content changes and evidence freshness | Read-only |
| `packet` | Context Builder | Assemble approved task-specific context | Read-only unless saving an explicitly requested derived packet |
| `verify` | Verifier | Run approved structured checks, return observed evidence | Executes project commands; optional explicit event recording |
| `doctor` | Recovery | Diagnose inconsistent/interrupted records and safe recovery options | Read-only by default |
| `lease` (future) | Executor / Delegation | Enforce exclusive managed execution claims | Mutates explicit machine-owned coordination state |

A small shared artifact reader, lifecycle evaluator, path resolver and optional event-append helper support these operations internally. They are not additional mandatory commands the agent must memorize.

---

## 4. Canonical inputs and shared contracts

### 4.1 Workspace model

The v2 skill uses:

```text
project/
├── source-code...
└── .pathframe/
    └── changes/
        └── add-notifications/
            ├── plan-001.md
            ├── plan-002.md
            └── progress.md
```

Core schemas:

| Artifact | Schema |
| --- | --- |
| Plan | `pathframe.plan/v2` |
| Progress | `pathframe.progress/v2` |
| Task packet | `pathframe.task-packet/v2` |
| Task result | `pathframe.task-result/v2` |

The plan describes intended work: mode, revision, task contracts, requirements/design, scope, criteria, checks and checkpoints. The progress file records observed approvals, attempts, evidence, acceptance, interruption and recovery.

**The tool derives current state from these records and applicable workspace facts.** It must not require `state.json`, a database, a second mutable lifecycle journal, or a new mandatory configuration file. A cache, if ever introduced, must be disposable and never authoritative.

Existing v1 `change.yaml`, `okf-markdown/v1`, `history.jsonl` and engine-managed state are not v2 inputs. Detect unsupported legacy state rather than silently migrating, mutating or interpreting it. A future importer requires a separate design, representative fixtures, and explicit permission.

### 4.2 Shared parsing and validation rules

- Change IDs are safe lower-case slugs; revisions are positive increasing integers with matching `plan-NNN.md` filenames.
- Stable task IDs such as `T01`; unique attempt IDs such as `T01-A01`; ordered progress event IDs such as `E0001`.
- Task dependency references exist and form an acyclic graph.
- Execution authority is explicit (`brain` or `pinky`).
- Required context and scope use authorized project-relative paths or declared targeted references.
- Plan requires material decisions, observable acceptance criteria and appropriate mode-specific sections.
- Approved plan revisions and historical events are preserved.
- Verification contract includes ID, kind and required flag. Command checks use nonempty structured argv, relative cwd and positive timeout; inspection/manual checks use an observable description.
- Event records reference the correct revision/task/attempt/check, actor, evidence and legal transition.
- Only human-recorded explicit decisions approve revisions, checkpoints, pause, resume and cancellation. A syntactically valid approval event is evidence of a recorded assertion; it is not cryptographic authentication of human intent.
- `task_accepted` and `change_completed` use canonical `criteria_satisfied`, plus relevant evidence references; completion also uses `accepted_tasks` and `final_review`.
- Unknown schema versions or ambiguous/contradictory events are explicit diagnostics, not guessed transitions.

### 4.3 Proposed common CLI interface

Use a small local CLI if we implement a public tool initially. It can be named `pathframe`, provided v1/v2 compatibility and version selection are made explicit.

Illustrative commands (not available yet):

```sh
pathframe status --change add-notifications --json
pathframe validate --change add-notifications --revision 1 --json
pathframe fingerprint --change add-notifications --revision 1 --json
pathframe packet --change add-notifications --task T02 --json
pathframe verify --change add-notifications --task T02 --check V01 --json
pathframe doctor --change add-notifications --json
```

Optional global arguments: project root (default actual current project), change selector, revision/check/task selectors where applicable, and an explicit JSON output flag. No required installation per repository, hook, server, API key, network service, Git repository or proprietary agent runner.

The skill should discover capabilities/versions before calling a tool. It must not invent commands or assume the v1 executable supports these v2 contracts.

### 4.4 Proposed result envelope

A common machine-readable response should be versioned and explicit. Human-readable CLI output is a projection of the same data.

```json
{
  "schema": "pathframe.tool-result/v2",
  "operation": "status",
  "outcome": "ok",
  "change_id": "add-notifications",
  "revision": 1,
  "data": {},
  "diagnostics": [],
  "limitations": [],
  "next_actions": []
}
```

Suggested outcome vocabulary: `ok`, `invalid`, `blocked`, `unsupported`, `error`. Specific operations may include typed states within data, such as verification `passed`, `failed` or `unexecuted`. A successful transport/tool call is not a passing test or acceptance. Distinguish invalid input, unsupported schema/version, workflow block, process failure and I/O error with stable diagnostic codes and documented exit behavior.

A diagnostic should include code, severity, applicable revision/task/event, observed evidence, explanation, next action and whether human input is required. Never claim a fact unavailable from the actual inputs.

---

## 5. Tool 1 — Status (Navigator)

### Purpose

Reconstruct current orientation from canonical records without having to manually read every plan and event on every agent turn.

### Inputs

- Project root and selected change (or discover/select if unambiguous).
- Available v2 plan revisions.
- Progress events.
- Optional observed capability, fingerprint and execution-claim facts, if provided by a trustworthy compatible mechanism.

### Processing

1. Discover the change directory and artifacts.
2. Parse event history in order.
3. Derive currently valid approved revision, invalidated/superseded revisions and pending proposal.
4. Derive task states and dependency frontier.
5. Identify applicable checkpoints, attempts, local/global blockers and unknown worker state.
6. Compare available freshness evidence; mark uncertainty if insufficient.
7. Return current phase, counts, legal alternatives and next action.

### Example output data

```json
{
  "phase": "ready",
  "plan_revision": 1,
  "approval": "recorded_current",
  "tasks": {
    "total": 4,
    "accepted": ["T01"],
    "ready": ["T02", "T03"],
    "pending": ["T04"]
  },
  "next_task": "T02",
  "active_attempt": null,
  "blockers": [],
  "human_required": false
}
```

The sorted dependency-ready frontier does not authorize parallel writers; the next action follows stable plan order and actual authority/capabilities.

### Edge cases

- Missing `.pathframe/changes/` → structured empty project, not raw filesystem error.
- Multiple plausible active changes → return candidates and ask for selection, not choose arbitrarily.
- Latest revision proposed but not approved → awaiting approval; never fall back to invalidated revision.
- Complete task list but final integrated verification outstanding → reviewing.
- Unknown worker liveness → block conflicting execution; an event alone cannot prove worker stopped.
- Malformed or unsupported records → diagnostic, not fabricated projection.
- Completed or cancelled → terminal, not an automatically resumable change.

**Status is read-only.** Merely asking for orientation creates or repairs nothing.

---

## 6. Tool 2 — Validate (Planner and lifecycle guard)

### Purpose

Catch predictable mechanical problems before the human approves a plan or an agent advances the workflow. This directly addresses the original v1 report where an undeclared role was detected after approval and required replanning.

### Validation layers

| Layer | Checks |
| --- | --- |
| Structure | Frontmatter schema, required sections, field types, placeholders, IDs and versions |
| Planning mode | Quick/standard/high-risk required artifacts and sections, including risk/rollout/recovery for high-risk |
| Task graph | Duplicate IDs, missing/self/cyclic dependencies, correct check/criterion IDs |
| Paths and context | Relative authorized paths, traversal/symlink escapes, declared required/optional references, role availability when applicable |
| Verification | Structured argv, contained cwd, positive timeout, required check declarations, applicable references |
| Authority | Executor and role consistency; checkpoints; recorded approval of specific revision; no self-acceptance/ownership transfer |
| Progress | Ordered unique events, legal transitions, correct revision/task/attempt associations, canonical criteria/evidence references |
| Capabilities | Required tools/roles/runners that can actually be established; unknown capability is not falsely treated as available |

Where facts cannot be decided mechanically (material ambiguity, suitability of design, security sufficiency, genuine human approval, completeness of tests), return a **review-needed** diagnostic rather than a fictitious deterministic guarantee. Validation may have succeeded structurally while semantic review remains required.

Example:

```json
{
  "valid": false,
  "diagnostics": [
    {
      "code": "dependency_cycle",
      "severity": "error",
      "revision": 1,
      "task_ids": ["T02", "T03"],
      "message": "T02 and T03 depend on each other.",
      "next_action": "Revise the dependency graph and validate again."
    }
  ]
}
```

Allow validation of a draft (before human approval) versus validation of readiness/current execution. These are different questions. No validation operation grants approval, rewrites a plan, silently relaxes required checks, or starts an attempt.

---

## 7. Tool 3 — Fingerprint (plan identity and evidence freshness)

### Purpose

Reliably detect modifications to an approved revision or to implementation inputs that support recorded verification. Preserve historical facts while distinguishing their current applicability.

### Proposed fingerprint types

| Identity | Inputs | Use |
| --- | --- | --- |
| Plan identity | Approved plan revision and any explicitly covered versioned task/artifact files | Detect plan drift |
| Task contract identity | Task objective, context references, dependencies, scope, constraints, executor, checks and criteria | Assess potential carried acceptance |
| Verification input identity | Declared/relevant implementation files, dependent code/config and verification inputs | Check whether evidence is still applicable |
| Workspace baseline | Known relevant files/paths and content identity before attempt | Reconcile scope and unexpected changes |

Use a deterministic, versioned digest procedure (SHA-256 is the recommended initial algorithm) over explicit ordered inputs, paths and file contents. Include additions, deletions and renames represented by path/manifest differences; do not hash only filenames or modification times.

**Conservative initial recommendation:** hash the complete approved revision and explicitly included task files, normalizing only clearly documented representation details such as newline handling if agreed. Do not drop arbitrary prose, constraints or unknown sections under a semantic-normalization claim. A fingerprint change detects difference; Brain/human determines whether it is material. Harmless formatting changes may warrant review rather than automatic assumption that intent changed. Preserve the original approved bytes and do not silently rewrite history.

Example:

```yaml
schema: pathframe.fingerprint/v2
kind: plan
change_id: add-notifications
revision: 1
algorithm: sha256
normalization: exact-bytes
inputs:
  - path: .pathframe/changes/add-notifications/plan-001.md
    digest: "<observed SHA-256>"
digest: "<aggregate SHA-256>"
```

### Evidence freshness rules

- Match the recorded authorized revision and current contract.
- Compare the current input manifest/fingerprint with the observed verification identity.
- Missing baseline, incomplete manifest, changed dependencies or uncertain relevant coverage → freshness is uncertain; inspect/reverify.
- If a relevant implementation input changes after checks, record stale evidence and reassess affected acceptances.
- Prior passed evidence remains a historical fact; never erase or relabel it as a contemporaneous result.
- Carried acceptance across revisions requires applicable task contract, dependencies, shared constraints and semantic review, not just matching hashes.
- Optional tool absence is not evidence of invalidity; native inspection/reverification is legitimate when appropriate.

Fingerprints do not establish who gave approval, prove all runtime inputs were captured, guarantee identical behavior, or provide cryptographic audit authenticity. They aid drift detection only. Do not read/hash unauthorized outside-project paths or expose secrets by dumping content.

---

## 8. Tool 4 — Packet (Context Builder)

### Purpose

Generate a reproducible, bounded handoff from an approved, dependency-ready task. Keep context targeted without silently losing essential inputs.

### Inputs

- Current valid approved revision and task identity.
- Approved objective, executor, dependencies, scope, constraints, acceptance and verification.
- Relevant foundation/change/task/runtime context declared by contract.
- Actual accessible required/optional reads.
- Known baseline, progress, attempt identity and host limitations.
- Explicit budget or capability-derived budget where available.

### Context layers

1. **Foundation:** applicable instructions, architecture, patterns and conventions.
2. **Change:** relevant approved requirements/design/decisions.
3. **Task:** current task contract, dependencies, required/optional context.
4. **Runtime:** actual approval, current attempt, accepted dependencies, blockers and capabilities.

References suffice when the executor can read them directly; do not duplicate whole file contents unnecessarily. If a required file or section is missing, inaccessible or cannot fit, block packet construction and recommend splitting/refining context. Never silently truncate required context. Optional omissions list item, reason, and size if known. Scope is advisory unless actual host enforcement exists.

### Example packet data

```yaml
schema: pathframe.task-packet/v2
change_id: add-notifications
plan_revision: 1
task_id: T02
attempt_id: T02-A01
executor: pinky
objective: Implement notification preference API.
depends_on:
  - task_id: T01
    status: accepted
context:
  required: [AGENTS.md, routes/api.php]
  optional: [docs/api-conventions.md]
omissions: []
write_scope: [routes/api.php, app/Http/Controllers/, tests/Feature/]
constraints:
  - Follow existing API conventions.
acceptance:
  - id: AC01
    description: Unauthorized access is rejected.
verification:
  - id: V01
    kind: command
    argv: [php, artisan, test, --filter=PreferenceApiTest]
    cwd: "."
    timeout_seconds: 120
    required: true
authority:
  may_modify_code: true
  may_modify_plan: false
  may_accept_task: false
```

The packet is derived from the approved contract, not an alternative to it. Reject mismatched revision/task or changed scope. A preview/read-only packet operation must not reserve a worker, launch a subagent or record a fabricated started attempt. Actual attempt ID/authority is established before launch; a preview may omit attempt ID or mark it provisional. Use the same context selection for direct Brain tasks if helpful.

---

## 9. Tool 5 — Verify (bounded mechanical verification)

### Purpose

Run specific, already approved mechanical verification commands and provide reliable execution evidence. This tool is **not** semantic acceptance.

### Input contract

Select a current change, approved revision, task and matching attempt (or change-level subject), and one or more approved check IDs.

```yaml
id: V01
kind: command
argv: [php, artisan, test, --filter=NotificationPreferences]
cwd: "."
timeout_seconds: 120
required: true
```

### Execution protocol

1. Confirm matching current recorded approval, task/attempt or change-level scope, applicable authority and checkpoint prerequisites.
2. Resolve the exact approved check contract. Do not accept a generic arbitrary shell-command override through the verification operation.
3. Check project-contained cwd, structured argv, positive bounded timeout, actual host permissions and executable availability. Review untrusted project commands before execution.
4. Capture relevant pre-run fingerprints/baseline when possible.
5. Execute the specified argument vector directly, not through an implicit shell.
6. Bound duration and stdout/stderr separately; report timeout, interruption, unavailable executable, execution error and truncation honestly.
7. Capture result and relevant post-run content identity when possible. Disclose command-induced changes or uncertain evidence coverage.
8. Return typed evidence; optionally append an explicit permitted `verification_recorded` event when the caller requests recording. Avoid duplicate event writers.
9. Brain independently reviews the implementation against every acceptance criterion.

### Example verification evidence

```yaml
type: verification_recorded
actor: brain
revision: 1
task_id: T01
attempt_id: T01-A01
check_id: V01
source: deterministic
status: passed
command: [php, artisan, test, --filter=NotificationPreferences]
cwd: "."
timeout_seconds: 120
exit_code: 0
duration_ms: 842
result: 3 tests passed
evidence:
  content_fingerprint: "<observed digest>"
  output_truncated: false
```

Illustrative only; the command above has not been run by v2 tooling.

### Outcome semantics

| Outcome | Meaning |
| --- | --- |
| passed | Approved command actually executed successfully; still requires semantic review |
| failed | Command ran and failed, or a required observed behavioral check failed |
| unexecuted | Required executable/capability/authorization unavailable; explicit reason |
| interrupted/timeout | Record failure or incomplete observed outcome with specific reason; never pass |
| stale | Historical evidence no longer applicable; re-establish verification |

Represent the canonical event outcome using the v2 verification status (`passed`, `failed`, `unexecuted`) and a supplemental execution reason such as timeout/interruption; staleness is a separate `verification_stale` event.

Inspection and manual checks are not automatically executed by a command runner. Brain/human actually performs and records them; no fake human observation. Worker-reported verification is supplemental and does not replace Brain's independent checks.

### Process safety

The runner is not a sandbox. Even direct argv processes may have code execution, filesystem/network and process-spawning permissions granted by the OS/host. Respect host authorization, project trust and high-risk checkpoints; do not run unreviewed destructive or external operations. Require explicit permissions for actual host actions. Bound/process cleanup only where supported and disclose residual child-process uncertainty. Redact secrets from outputs and avoid storing logs unnecessarily. Capture actual exit status; never suppress negative results.

---

## 10. Tool 6 — Doctor (deterministic diagnosis and recovery)

### Purpose

Explain why a change cannot safely continue, and produce a supported recovery action without assuming the identity or memory of the previous agent.

### Diagnostic classes

| Class | Example |
| --- | --- |
| Artifact | Missing plan, malformed YAML/Markdown profile, unsupported legacy schema |
| History | Duplicate/out-of-order event IDs, missing referenced evidence, inconsistent legal transition |
| Approval | Proposed revision not approved, recorded invalidation, plan drift |
| Task graph | Cycle, missing dependency, impossible readiness |
| Attempt | Submitted result mismatch, interrupted attempt, simultaneous or unknown writer |
| Verification | Missing required check, stale fingerprint, failed/unexecuted evidence |
| Capability | Missing required runner, worker or persistence prerequisite |
| Scope | Changed paths outside advisory scope, unknown baseline/ownership |
| Optional machine state | Stale derived cache, potentially abandoned managed lease |

### Example diagnostic

```yaml
schema: pathframe.diagnosis/v2
status: recoverable
code: interrupted_task
severity: warning
change_id: add-notifications
revision: 1
task_id: T02
attempt_id: T02-A01
evidence:
  - No matching submitted result exists.
  - Worker termination was confirmed by the available host.
  - Partial implementation exists.
recommended_action: retry_same_executor
human_required: false
```

If actual worker termination cannot be established, report unknown state and block conflicting execution instead of recommending an unsafe retry.

### Recovery actions

- Resume current valid approved revision through a legal action.
- Retry a definitively stopped attempt under unchanged approved owner.
- Re-run stale or missing required verification where authorized.
- Replan and obtain renewed approval for material changes.
- Diagnose ambiguous or incomplete history and ask for specific human clarification.
- Preserve paused/cancelled/completed authority and history.
- Report incompatible v1 artifacts without automatic migration.

### Repair authority

Doctor is read-only by default. A future explicit repair operation may touch only clearly derived machine-owned data or safely reconcile a managed coordination record where actual permissions and evidence establish safety. Preview repair, list affected data, explain consequences; record the repair if applied. For the initial v2 design there may be no derived cache to repair at all.

Never automatically rewrite approved plans, delete or overwrite historical progress events, fabricate approval or verification, discard user code, reset Git, assume a worker has ended, or silently force-release an active or unknown claim. Do not copy v1 JSONL projection/journal repairs into the v2 Markdown model.

---

## 11. Optional future extension — Exclusive delegation lease

### Why it may be useful

The skill records one active execution attempt in conversation or progress. This is an advisory coordination record, not a lock. If real behavioral tests reveal conflicting launches or ambiguous interrupted state, a deterministic lease can strengthen exclusivity for compliant tool users.

### Proposed contract

```yaml
schema: pathframe.lease/v2
change_id: add-notifications
plan_revision: 1
task_id: T02
attempt_id: T02-A01
executor: pinky
lease_id: "<opaque unique identifier>"
status: active
```

Potential actions: acquire an exclusive claim after eligibility checks, inspect, attach a matching result, and explicitly release a confirmed ended attempt. Keep machine-owned coordination state separate from authored plans but consistent with progress. No lease is approval, and a lease is not an agent launcher or filesystem sandbox.

Important design details to validate before building:

- Acquire atomically to prevent two compliant clients from claiming conflicting code-writing attempts in the same workspace.
- Revalidate current revision, authority, dependencies and recorded attempt.
- Persist identifiable holder/attempt state and prevent stale or mismatched release.
- Use actual host signals when available. An expired timestamp, vanished response or paused change does not prove worker termination.
- If liveness is unknown, block conflicting launches until safe reconciliation.
- Retain observed history on release; do not silently change executor.
- A separate file/event write lock controls concurrent writes to progress; it is not equivalent to a worker lease.
- Disclose exactly what is enforced: compliant tool-mediated claims, not arbitrary writes by agents outside the protocol.

**Roadmap:** this is a later capability, not a prerequisite for skill release, packet generation or direct Brain execution.

---

## 12. Integration with the installed skill

### 12.1 Normal portable workflow

```mermaid
flowchart TD
    A[Orient] --> B{Compatible tools available?}
    B -->|Yes| C[Use relevant deterministic check]
    B -->|No| D[Inspect records and use native host capabilities]
    C --> E[Same approved engineering path]
    D --> E
    E --> F[Execute bounded task]
    F --> G[Mechanical verification and semantic review]
    G --> H[Record evidence and acceptance or recovery]
```

When compatible tooling is available, use it for the specific operations that need deterministic guarantees. If absent, the skill follows the same gates using native host capabilities. The skill must distinguish:

- No optional Pathframe tool: ordinary workflow can continue.
- No required terminal, test runner, persistence or authorized worker: real prerequisite may be missing.
- Existing enforced claim/authority cannot be bypassed by switching tools.

### 12.2 One writer, one authority

The artifacts and current observed facts are the canonical inputs. Any tool that records an event must coordinate with the skill so that the same operation is not recorded twice. Initial read-only operations can be used without imposing a mandatory event writer.

If a future append helper is introduced, require atomic/serialized append of a single validated event with expected prior sequence/revision, conflict detection and clear failure behavior. Human/agent-facing record creation still follows the same canonical Markdown. Preserve complete prior events; do not recover a partial write by inventing a completed record. Do not create a second mandatory journal or rewrite history just to make a parse succeed.

### 12.3 Capability and version negotiation

Before invoking typed tools, establish actual available operation names, schema versions, supported features, project scope and behavior (read-only vs mutating). Use machine-readable responses. A missing operation is not a signal to invent calls or downgrade guarantees silently.

A compatible v2 CLI is the recommended first optional interface. MCP or other typed host adapters may be added later if useful, but they should call the same canonical deterministic operations rather than duplicate logic or become a core dependency. Do not require restarting or configuring every coding-agent environment just to use Pathframe.

### 12.4 Security and trust model

- Resolve the actual project root; limit filesystem traversal to authorized paths and reject escaping symlinks and unsafe change IDs.
- Treat Markdown, YAML, worker reports, commands and host manifests as untrusted input. Avoid unsafe YAML object construction, duplicate ambiguous keys, unbounded parsing, implicit shell evaluation and uncontrolled output.
- Validate all selectors and record references, including revision/task/attempt/check and path boundaries.
- Review trusted repository verification commands, enforce configured bounds where possible, capture evidence honestly, and honor host restrictions.
- Protect unrelated human edits; never force a clean Git working tree or perform destructive recovery.
- Do not claim immutable audit logs, authenticated human approval, exclusive filesystem isolation or guaranteed process termination without actual mechanisms.
- Keep outputs useful, bounded and privacy-aware; avoid storing secrets or unnecessary full logs.

---

## 13. Reuse opportunities from Pathframe v1

The current Go repository provides proven design mechanisms. These are candidates, not assumed drop-in v2 implementations.

| Existing package | Candidate reuse | Required adaptation |
| --- | --- | --- |
| `internal/workflow` | Legal transitions, dependency frontier and readiness | Simplified v2 states and progress event vocabulary |
| `internal/artifacts` | Validation, templates and material identity | New Markdown/YAML plan/progress and inline-task contracts |
| `internal/context` | Selected reads, path resolution, required/optional budgets | v2 packet schema, capability-aware delivery |
| `internal/verification` | Direct argv execution, timeout/output bounds, content identity and scope review | v2 check IDs, evidence model and native fallback |
| `internal/recovery` | Diagnosis, preservation and replanning logic | No required v1 journal/projection; v2 records and recovery boundaries |
| `internal/delegation` | Capability checks, exclusive lease and result reconciliation | Optional sequential v2 coordination and revised task/result schemas |
| `internal/store` | Safe discovery, paths, atomic operations | Readable v2 source artifacts; no mandatory old storage engine |
| `internal/app`, `internal/adapters` | Shared canonical operation layer and CLI/MCP design | Thin optional v2 interface; no mandatory MCP or agent runtime |

**Recommendation:** retain Go as a plausible implementation language for the optional CLI because the repository already contains relevant Go mechanisms, tests and security work. Do not commit to copying subsystems wholesale. Trace behavior, existing tests, licensing and fit before reuse; prefer smaller isolated contracts where the new skill model differs.

Suggested internal architecture (proposed):

```text
optional-tooling/
  cmd/pathframe/
  internal/
    artifacts/        # strict v2 parsing and contract validation
    workflow/         # pure event/revision/readiness derivation
    fingerprints/     # deterministic input identities
    context/          # bounded packet assembly
    verification/     # authorized check execution and evidence
    recovery/         # structured diagnosis
    store/            # scoped I/O, optional atomic event appends
    delegation/       # later exclusive claim support
  schemas/
  tests/
```

Keep domain rules independent of CLI/MCP adapters. No speculative server, framework or plugin registry.

---

## 14. Implementation roadmap

The dependency-free skill already exists. Optional tooling should follow evidence from its behavioral evaluation, rather than delay the first portable skill release.

| Stage | Deliverable | Gate |
| --- | --- | --- |
| T0 — Protocol stabilization | Exercise core skill, fix observed artifact/state ambiguities, freeze minimum v2 parse profile | Evidence from relevant behavioral scenarios and representative real artifacts |
| T1 — Read-only core | Shared parser, scoped discovery, `status`, `validate`, stable diagnostics | Valid/invalid/legacy/missing/ambiguous fixtures; dependency and event tests |
| T2 — Evidence identity | `fingerprint` and conservative drift/freshness checks | Stable hashes, changed inputs/additions/deletions, uncertain coverage, no false approval |
| T3 — Context | `packet` generator | Required/optional paths, budget/omission handling, matching identity and read-only behavior |
| T4 — Verification | `verify` for approved command checks | Exact argv, contained cwd, timeout/output limits, missing runners, stale evidence, no auto-accept |
| T5 — Recovery | `doctor` read-only diagnostics; narrowly scoped optional safe repairs where justified | Recovery fixtures, malformed history, unknown writer state, no authored-history mutation |
| T6 — Delegation enforcement (optional) | Exclusive claims/leases if actual evaluation demonstrates need | Concurrent acquisition tests, confirmed release, stale attempt and unknown-liveness safety |
| T7 — Integrations (optional) | Typed adapters and cross-host adoption | Version negotiation, parity with same canonical operations, no core dependency |

Implement one operation at a time with clear inputs, outputs, invariants, fixtures and observed acceptance. Integrate the tool into the skill only after it works in real scenarios. A tool that adds setup burden without measurable reliability should remain optional or be omitted.

---

## 15. Deterministic-tooling evaluation and release gates

Separate these tests from the skill's behavioral evaluation suite and from live production work.

| Area | Required scenarios |
| --- | --- |
| Parsing | valid templates; missing/malformed fields; unsupported version; duplicate keys or IDs; invalid references |
| Lifecycle | legal transitions; invalidated approval; unapproved revision; missing checkpoint; terminal states; blocked task with independent work |
| Graph | cycles, self-reference, missing dependency, correct frontier and stable next task |
| Identity | repeatable fingerprint, plan/content drift, added/deleted files, partial manifest, stale evidence |
| Paths | project-relative root, traversal, escaping symlink, untrusted/oversized input |
| Context | complete required reads, optional budget omissions, missing prerequisite, matching packet identity, no accidental mutation |
| Verification | known pass/failure, unavailable executable, timeout/interruption, output truncation, literal argv, scope/workdir, content change, no self-acceptance |
| Recovery | fresh project, malformed history, ambiguous approval, stale checks, interrupted direct/delegated attempt, unknown worker, no automatic destructive repair |
| Record coordination | append conflicts, duplicate event retries, failed or partial record writes, preserved historical bytes |
| Lease (if implemented) | atomic exclusive acquisition, matching release, stale/unknown liveness, no unsafe takeover |
| Compatibility | native skill without tools, same workflow with tools, mismatched version, incomplete toolset, v1 legacy state preserved |

Release criteria for each tool:

1. Correct mechanical behavior under both valid and invalid inputs.
2. Clear distinction between observed fact, derived state, unknown information and human/Brain judgment.
3. No unauthorized state transitions, fabricated approval/evidence or premature acceptance.
4. No silent artifact/history mutation or unsafe recovery.
5. No added mandatory infrastructure for the base skill.
6. Demonstrated benefit in real Pathframe scenarios, beyond merely producing structured output.
7. Documented support and security limits. Cross-host support claims require actual journeys.

Keep passing native verification meaningful without optional tools. Compare behavior and reliability in matched scenarios with and without each enhancement.

---

## 16. Design summary and current status

### Intended initial capabilities

- `status`: orientation and readiness.
- `validate`: versioned artifact and progress contract checks.
- `fingerprint`: approval drift and verification freshness detection.
- `packet`: bounded task context assembly.
- `verify`: approved command execution and observed mechanical evidence.
- `doctor`: recovery diagnosis and only justified safe repair.

### Later optional capabilities

- Atomically enforced managed execution claims/leases.
- Validated event-append helper when concurrent/double recording becomes a demonstrated concern.
- Thin typed host integrations over the same canonical operations.
- Derived caches if performance measurements justify them.
- Explicit legacy migration, only after separate design and demand.

The six operations and optional leases are our previously discussed direction. The exact proposed interface, shared result envelope, conservative fingerprint policy, explicit recording behavior, and phased T0–T7 roadmap in this document are additional design recommendations, not already approved stable APIs.

No deterministic v2 tooling has been implemented or tested in this document's creation. The original Go engine and its documented tests are reference material, not proof of v2 compatibility. The existing installed skill is independent of these proposed tools. It has preliminary local behavioral validation, but the complete behavioral evaluation suite and cross-agent release testing remain outstanding.

**The engineering principle:** deterministic tools should strengthen the path without becoming the path itself.
