# Pathframe v2 — Complete Repository Analysis and Design Specification

**Repository:** [0xkhdr/pathframe](https://github.com/0xkhdr/pathframe)  
**Original analysis date:** 2026-12-24  
**Consolidated update:** 2026-12-26  
**Document status:** Design history plus consolidated v2 implementation specification (Part II). Skill implementation and evaluation status are recorded at the end; no engine release is claimed.  
**Design direction:** Skill-first hybrid · Adaptive persistence · Adaptive autonomy · Sequential delegation

> Pathframe should be a protocol first, a skill second, and a collection of tools third.

This document consolidates the repository analysis and the design developed throughout our conversation. It records the original product's strengths, the reason for the redesign, the decisions we have accepted, the proposed component and workflow contracts, illustrative task and artifact examples, the optional tooling strategy, the evaluation plan, and the design work that remains. Repeated material has been merged without intentionally omitting its substantive content. Where ideas evolved over the conversation, the latest accepted decision takes precedence and earlier alternatives are recorded for context.

**Reading note:** Sections 1–20 preserve the earlier analysis and decisions as a design history. The later Part II (sections 21–25) contains the accepted sequential delegation decision and consolidated contracts; it supersedes earlier provisional names, layouts, transitions or open questions where they differ.

## Table of contents

1. [Executive summary](#1-executive-summary)
2. [Repository analysis](#2-repository-analysis)
3. [Product vision and principles](#3-product-vision-and-principles)
4. [Accepted design decisions](#4-accepted-design-decisions)
5. [System architecture and components](#5-system-architecture-and-components)
6. [Activation and progressive rigor](#6-activation-and-progressive-rigor)
7. [Lifecycle and transition authority](#7-lifecycle-and-transition-authority)
8. [Adaptive persistence and artifact architecture](#8-adaptive-persistence-and-artifact-architecture)
9. [Artifact and task contracts](#9-artifact-and-task-contracts)
10. [Planning protocol](#10-planning-protocol)
11. [Execution protocol](#11-execution-protocol)
12. [Verification protocol](#12-verification-protocol)
13. [Brain, Pinky, delegation and context packaging](#13-brain-pinky-delegation-and-context-packaging)
14. [Replanning and recovery](#14-replanning-and-recovery)
15. [Optional deterministic tooling and interoperability](#15-optional-deterministic-tooling-and-interoperability)
16. [Skill package structure and adoption](#16-skill-package-structure-and-adoption)
17. [Example user journeys](#17-example-user-journeys)
18. [Quality and behavioral evaluation](#18-quality-and-behavioral-evaluation)
19. [Development roadmap and remaining work](#19-development-roadmap-and-remaining-work)
20. [Sources, boundaries and limitations](#20-sources-boundaries-and-limitations)
21. [Final delegation and context protocol](#21-final-delegation-and-context-protocol)
22. [Final recovery protocol](#22-final-recovery-protocol)
23. [Behavioral evaluation suite](#23-behavioral-evaluation-suite)
24. [Consolidated Pathframe Protocol v2](#24-consolidated-pathframe-protocol-v2)
25. [Implementation and validation status](#25-implementation-and-validation-status)

---

## 1. Executive summary

Pathframe v1 is a local, deterministic development-path protocol designed to help humans and coding agents create, understand, execute, interrupt and recover structured software changes. Its strongest value is not its command-line interface (CLI), MCP server, or particular implementation language. It is the engineering methodology: development work should be visible, intentional, approved, bounded, verified and recoverable.

The current product implements this methodology using a Go workflow engine, canonical application operations, structured artifacts, local MCP tools, host integrations, and deterministic lifecycle transitions. This produces meaningful machine-enforced guarantees. It also introduces installation and host compatibility friction that works against adoption across arbitrary coding agents.

The proposed v2 shifts the center of gravity.

| Aspect | Existing Pathframe v1 | Proposed Pathframe v2 |
| --- | --- | --- |
| Product center | Deterministic local engine and host integrations | Portable engineering protocol interpreted by a skill |
| Adoption | Install executable and supported host integration | Make the skill available to an agent; explicitly invoke it if necessary |
| Required tooling | Engine and compatible typed operations for its native agent workflow | No mandatory Pathframe executable, MCP server or proprietary runtime |
| Enforcement | Engine validates transitions, artifacts, identities, delegation and verification | Skill-followed rules by default; optional deterministic checks for stronger guarantees |
| Persistence | Workflow artifacts and machine-maintained transition/run evidence | Adaptive: conversation for suitable quick changes, workspace records for longer or higher-risk changes |
| Execution | Approved tasks, direct Brain or sequential delegated Pinky | Same role distinction, capability-aware execution and adaptive autonomy |
| Recovery | Doctor, append-only records and replaceable projection | Human-readable plan revisions and progress records, optionally enhanced by deterministic tools |
| Portability | Codex and Claude Code integration contracts; limited production platform support | Core protocol designed for any coding agent with sufficient capabilities, without claiming universal automatic activation |

The recommendation is **skill-first hybrid**: preserve the existing philosophy while removing mandatory dependence on the infrastructure that implements it.

The skill and optional tools should implement the same protocol, not create competing versions of the development lifecycle.

---

## 2. Repository analysis

### 2.1 Existing product vision

The original repository describes Pathframe as:

> Pathframe is a local, deterministic development-path protocol that helps humans and coding agents create, understand, execute, interrupt, and recover structured software changes.

> The agent reasons. Pathframe makes the path visible, packages the work, validates transitions, and preserves recovery.

This boundary is an excellent foundation. Pathframe is not intended to be an LLM, proprietary agent runtime, general project-management system, or automatic deployment platform.

In the original architecture:

- Pathframe provides deterministic workflow truth, legal transitions, artifact validation, context packaging, task readiness, delegation contracts, verification records and recovery diagnosis.
- The primary coding agent, **Brain**, interprets requirements, makes semantic decisions, coordinates execution and reviews implementation.
- **Pinky** is a bounded, host-native delegated worker. Failed delegation never transfers implementation authority to Brain.
- Humans own explicit plan approval and human-only lifecycle decisions.
- Markdown remains human-readable while agents use typed operations.
- Git is observed where useful but is not the lifecycle authority.
- Every supported non-terminal state must have an executable recovery route.

### 2.2 What is implemented in v1

The repository's README reports that Stages 0–9 are implemented and approved. Its supported production platform is Linux amd64 using Go 1.26. Linux arm64, macOS amd64/arm64 and Windows amd64 are portability targets with cross-build evidence rather than full native support claims.

The repository describes Codex and Claude Code as supported host integration contracts. These claims are from the source documentation; the Go tests and complete host journeys were not independently run during our conversation.

The implementation separates adapters, application operations, domain rules and I/O:

```text
Human CLI / Codex / Claude Code
              |
       CLI and MCP adapters
              |
     canonical application operations
              |
workflow | artifacts | context | delegation | verification | recovery
              |
filesystem persistence | optional Git observation | host/process edges
```

Relevant code and repository areas:

| Area | Path | Responsibility |
| --- | --- | --- |
| CLI entry | `cmd/pathframe/` | Starts the executable |
| Adapters | `internal/adapters/{cli,mcp}/` | Human CLI and typed stdio MCP interface |
| Application | `internal/app/` | Canonical operations coordinating use cases |
| Workflow | `internal/workflow/` | Phases, actors, transitions, task states and readiness |
| Artifacts | `internal/artifacts/` | Templates, parsing, validation and plan identity |
| Context | `internal/context/` | Foundation/context resolution, packet construction and budgets |
| Delegation | `internal/delegation/` | Frontier, preflight, lease, worker results and reconciliation |
| Verification | `internal/verification/` | Bounded commands, content identity, scope and results |
| Recovery | `internal/recovery/` | Diagnosis, replay, repair, lease recovery and replanning |
| Persistence | `internal/store/` | Discovery, transition journal and projection |
| Integrations | `internal/integrations/{codex,claude}/` | Host-owned instructions, configurations and checks |
| Contracts | `schemas/` | Versioned persisted and cross-process schemas |
| Evidence | `tests/`, `testdata/` | Unit/journey/install/benchmark tests and fixtures |

The original implementation progressed through these milestones:

1. **Stage 1:** Navigator, legal transitions, journal replay, replaceable projection and orientation.
2. **Stage 2:** Mode-specific artifacts, strict Markdown profile, validation and explicit approval bound to material plan identity.
3. **Stage 3:** Codex skill and local stdio MCP planning integration.
4. **Stage 4:** Claude Code skill, command and MCP integration.
5. **Stage 5:** Roles, context layers, context budgets, dependency frontier and packet preview.
6. **Stage 6:** Exclusive sequential delegation leases, capability checks, worker result reconciliation and execution authority.
7. **Stage 7:** Approved bounded verification, relevant content identity, scope checks and independent semantic acceptance.
8. **Stage 8:** Doctor diagnosis, safe machine-state repair, interrupted-work recovery and preservation of accepted tasks after compatible replanning.
9. **Stage 9:** Installation, hardening, native Linux amd64 support evidence, compatibility boundaries and security tests.

The existing CLI uses standard Go flags. Its MCP adapter uses local stdio and the official Go MCP SDK. Both adapters call the same application operations instead of duplicating workflow rules.

### 2.3 Existing lifecycle, artifacts and guarantees

The original change phase model is:

```text
exploring -> planning -> ready -> executing -> reviewing -> ready or done
                    ^                    |
                    |                    +-> blocked -> executing
                    +----- replanning <--+

Any non-terminal phase -> paused -> prior phase
Any non-terminal phase -> cancelled
```

Initial task states are pending, ready, active, submitted, completed, blocked and changes_requested. Dependencies determine readiness, and the sorted frontier provides the next task for sequential execution. Dependency waves describe structure, not permission for simultaneous mutation.

The original artifact model uses `change.yaml`, the Pathframe-owned `okf-markdown/v1` profile, and task-per-file Markdown contracts.

| Original mode | Required artifacts |
| --- | --- |
| Quick | Intent and task files |
| Standard | Quick plus requirements and design |
| High-risk | Standard plus risks, rollout and recovery |

Task contracts include identity, title, execution policy, role, references, dependencies, objective, required reads, scope, constraints, structured verification, acceptance criteria, questions and assumptions.

Approval is bound to normalized material identity: whitespace-only normalization does not invalidate approval, but changes to content, references, mode or execution policy require validation and human reapproval. Pathframe runs only approved verification arguments directly, with a contained working directory, required timeout and bounded output. Worker-reported checks are supplemental; fresh engine-run verification and Brain semantic acceptance are separate requirements.

The original storage model includes human-authored artifacts, append-only `history.jsonl` transitions, bounded run records and replaceable `state.json`. Doctor can diagnose and safely rebuild a projection, discard an incomplete trailing journal fragment or record release of an abandoned lease. It does not repair authored plans or complete journal records, delete `.pathframe/`, or rewrite Git history.

Context is selected, not accumulated. A task packet combines foundation, change, task and runtime context. The default budget in v1 documentation is 65,536 bytes; required context must fit and optional omissions must be explicit. Roles and paths are checked, and scope is advisory unless host enforcement is declared.

The existing project deliberately does not provide a proprietary LLM, custom sandbox, mandatory Git lifecycle, guaranteed cryptographic audit evidence, parallel writing workers, broad compatibility layers, release orchestration or Specd import. Aido is optional read-only knowledge and does not share lifecycle state.

### 2.4 What Pathframe already gets right

| Principle | Assessment |
| --- | --- |
| Progressive rigor | Excellent: small changes should not require the same ceremony as architectural changes. |
| Human approval | Prevents implementation of misunderstood or unagreed requirements. |
| Brain and Pinky | Distinct primary reasoning and bounded delegation roles; a failed worker cannot silently change implementation authority. |
| Task contracts | Express objectives, scope, dependencies, constraints, verification and acceptance explicitly. |
| Context packaging | Reduces irrelevant context and makes work understandable to another executor. |
| Mechanical and semantic verification | Passing a test is evidence, not proof that the approved outcome was delivered. |
| Recovery | Addresses interrupted agents, context loss and incomplete work without destructive reset. |
| Deterministic mechanics | Validates transitions and artifacts and distinguishes authoring from machine-recorded facts. |
| Capability honesty | Avoids claiming host features, sandboxing or enforcement that do not exist. |
| Local, readable state | Maintains a workflow that is inspectable by a human engineer. |

These principles are the assets to preserve.

### 2.5 Evidence of friction: the Laravel workflow report

The repository's [PATHFRAME_WORKFLOW_REPORT.md](https://github.com/0xkhdr/pathframe/blob/main/PATHFRAME_WORKFLOW_REPORT.md) is the clearest evidence for the redesign.

The reported request was to implement a quick change named `demo-endpoint`:

- Add `GET /pathframe-demo`.
- Return HTTP 200 and the exact JSON object `{"status":"ok"}`.
- Add a focused Laravel feature test.
- Use Brain execution.
- Obtain explicit human approval before implementation.
- Record verification with a timeout and exact changed files, independently accept the task, and run Doctor.

The agent implemented the route in `routes/web.php` and added `tests/Feature/PathframeDemoTest.php`.

The report records a real host-side command:

```sh
timeout 120s php artisan test tests/Feature/PathframeDemoTest.php
```

Reported result: one test passed, two assertions, 0.46 seconds.

However, the reported final Pathframe state was `ready` with **0/1 tasks completed**. The connected host exposed planning tools but did not expose:

- `pathframe_run_verification`
- `pathframe_accept_task`
- `pathframe_request_changes`

The workflow report says that plan creation, validation, human approval, Brain edit authorization, replanning and Doctor were carried out using typed MCP operations. The intended verification and acceptance sequence could not be finished because the tools were missing. Valid host-side test evidence could not be recorded as Pathframe verification.

Other reported issues:

1. **Late role validation:** a task used undeclared role `laravel-implementer`, which passed plan validation but was discovered by Doctor after approval. Replanning and a second explicit approval were required. A direct Brain task could use `role: none`.
2. **Fresh-project orientation:** a missing `.pathframe/changes` directory caused a raw filesystem error instead of a structured empty-state result.
3. **Projection diagnosis:** a temporary `corrupt_projection` diagnostic during replanning lacked enough context to distinguish expected rebuild work from actual corruption.
4. **Incomplete host integration:** the agent could not inspect the missing operation's input schema or safely use the CLI as a bypass under the existing native typed-operation rules.

The original report recommends exposing the complete toolset atomically, adding capability/version handshake and preflight, checking roles before approval, structured empty states, clearer recovery diagnostics, a dedicated consistent Doctor operation, exact changed-file accounting, and preserving independent semantic acceptance.

The broader architectural finding is that **the development workflow depends on infrastructure whose presence is not necessary for the engineering work itself**. The code and focused test were ready, but the protocol could not close the change.

This does not invalidate the deterministic engine. It shows why the engine should become an optional enhancement when designing for broad agent adoption.

### 2.6 Main adoption barriers

- Dedicated executable installation and host-specific configuration.
- Limited native supported-platform coverage.
- Dependency on compatible MCP tool exposure.
- Many lifecycle calls for relatively small tasks.
- Strict artifact and role bookkeeping even when little information is needed.
- Capability errors discovered late instead of before approval.
- Integration-specific complexity that creates friction for new agents.

**Design response:** move the protocol into a portable skill, use available agent capabilities to carry out its ordinary operations, and preserve optional deterministic tooling for guarantees that a skill cannot honestly provide alone.

---

## 3. Product vision and principles

### 3.1 New vision

**Pathframe — An agent-agnostic software engineering protocol.**

A skill that transforms an engineering request into an agreed, structured and recoverable development path, guiding coding agents from intent to verified implementation without requiring a dedicated agent runtime.

The intended experience:

> Use Pathframe to implement this feature.

> Resume the Pathframe change for authentication.

The goal is agent-native, adaptive, verifiable and recoverable development.

- **Agent-native:** uses the coding agent's existing repository, editing, terminal and optional delegation capabilities.
- **Adaptive:** scales planning, persistence and autonomy to complexity and risk.
- **Verifiable:** requires observed evidence and semantic review before declaring completion.
- **Recoverable:** retains decisions and progress across sessions when applicable.

### 3.2 Core principles

| Principle | Meaning |
| --- | --- |
| Portability first | No mandatory runtime, MCP server, external service or host-specific feature. |
| Progressive rigor | Process complexity scales according to engineering impact, uncertainty and risk. |
| Explicit intent | Understand the problem before designing the solution. |
| Human authority | The user owns consequential decisions and plan approval. |
| Bounded execution | Implement approved work, not unrelated speculative improvements. |
| Evidence over claims | Completion requires observed verification and semantic agreement. |
| Recoverability | Interruptions should not lose the development path or accepted decisions. |
| Capability honesty | Never claim enforcement, persistence, verification or permissions the host does not supply. |
| Minimal ceremony | Every artifact and workflow step must justify its existence. |
| Context selection | Read and pass necessary context rather than accumulating everything. |
| Clear engineering | Prefer existing conventions, clarity, justified abstractions, proportionate changes and meaningful failure-path tests. |

The protocol should be opinionated about engineering correctness and flexible about ceremony.

### 3.3 Essential invariants

The following are proposed root-skill rules that apply regardless of host or planning mode:

1. Never implement an unapproved activated Pathframe plan.
2. Never silently expand approved scope.
3. Never execute a task with unmet dependencies.
4. Never invent approval, progress, human actions or verification evidence.
5. Never accept a task solely because implementation was submitted.
6. Never accept required verification that failed, was unexecuted or is stale.
7. Never silently transfer ownership of a failed delegated task.
8. Never discard accepted decisions during recovery or invent a missing history.
9. Material plan changes require renewed approval.
10. Risk may raise rigor; it must not silently lower it.
11. Never allow absence of optional Pathframe tooling to block unrelated work that the native host can lawfully and reliably perform.
12. Never confuse a skill's instructions with mechanically enforced isolation or integrity.

---

## 4. Accepted design decisions

### 4.1 Decision 1 — Skill-first hybrid (accepted)

The conversation considered three architectures.

| Alternative | Benefits | Trade-off |
| --- | --- | --- |
| Pure skill | Instructions, templates and project files; maximum portability | Enforcement and consistency depend heavily on agent behavior |
| **Skill-first hybrid — selected** | Complete portable Markdown-based workflow with optional deterministic tools | Must clearly distinguish instruction-followed rules from machine-enforced guarantees |
| Engine-first skill | Preserves the Go engine as a prerequisite with improved agent-facing interaction | Retains setup and integration friction |

One protocol should define correct behavior. The skill guides an agent through it. Optional tools strengthen guarantees where judgment or manual records are insufficient.

The existing Go engine is a source of proven mechanisms, not an assumed drop-in compatible v2 backend. Reuse must be justified, and compatibility or migration cannot be claimed before a shared contract is implemented and tested.

### 4.2 Decision 2 — Adaptive persistence (accepted)

| Alternative | Benefits | Trade-off |
| --- | --- | --- |
| **Adaptive persistence — selected** | Conversation for suitable quick changes; durable records for standard and high-risk work | Conversation-only quick changes have limited session recovery |
| Always persistent | All activated changes produce artifacts | Adds project-file overhead even for small tasks |
| User-controlled persistence | User chooses persistence each time | Additional interaction and less consistent defaults |

Planning rigor and persistence are distinct concepts: a quick change may need durable state, while an agent without filesystem access cannot honestly claim persistent standard/high-risk execution.

### 4.3 Decision 3 — Adaptive autonomy (accepted)

| Alternative | Behavior | Trade-off |
| --- | --- | --- |
| Autonomous execution | Run the approved path continuously, stopping for genuine blockers or changes | Could under-emphasize consequential checkpoints if not carefully defined |
| Checkpoint execution | Obtain human confirmation after every accepted task | Unnecessary friction on routine work |
| **Adaptive autonomy — selected** | Independently execute routine approved work; stop for consequential or irreversible operations and material decisions | Requires clear checkpoint and authority rules |

Human approval of a development plan does not override host permissions, authorize an arbitrary destructive action, or authorize deployment.

### 4.4 Decision state versus proposals

The three architecture/persistence/autonomy decisions above were explicitly selected in the conversation. The following are recommended design choices discussed but not implemented or independently validated:

- One root skill with modular references and templates.
- Six logical components, not mandatory subagents.
- Simplified change and task lifecycles.
- Two canonical persistent artifact types, versioned plan and progress record.
- Brain-default execution with bounded sequential Pinky delegation when supported and authorized.
- Three-layer verification.
- Optional tool contracts and gradual extraction of useful Go mechanisms.
- The exact Markdown schemas, event names, serialization, recovery behavior and compatibility policy.

---

## 5. System architecture and components

### 5.1 Architecture

```mermaid
flowchart TD
    H[Human: intent, decisions and approval] --> P[Pathframe protocol]
    P --> S[Root Pathframe skill]
    S --> C[Six logical workflow components]
    C --> A[Host agent capabilities]
    C --> T[Optional deterministic tools]
    A --> W[Project workspace / conversation]
    T --> W
    W --> C
```

The protocol defines the lifecycle, responsibilities, invariants and artifact contracts. The root skill interprets that protocol using available host capabilities. Native file tools, terminal execution, repository exploration and optional subagents perform the actual engineering work. Deterministic validators, packet assemblers and recovery tools increase reliability.

### 5.2 The six logical components

| Component | Responsibility | Inputs | Outputs |
| --- | --- | --- | --- |
| **Navigator** | Discover where the change is and what to do next | Incoming request, project, existing state, host capabilities | Activation decision, mode, current state, next action, blockers |
| **Planner** | Understand the repository, resolve requirements, design a solution and agree on executable work | Intent, constraints, findings, human decisions | Valid proposed/approved plan and task contracts |
| **Context Builder** | Select only relevant context for a task | Project guidance, plan, task, artifacts, runtime facts | Focused task packet/context with explicit missing prerequisites or omissions |
| **Executor / Execution Coordinator** | Manage task ownership, dependencies, bounded direct or delegated work | Approved task, execution authority, context and host capabilities | Implementation result, discoveries, changed files and blockers |
| **Verifier** | Execute checks and independently assess behavioral and contract correctness | Acceptance criteria, observed diff, test evidence, approved plan | Verification evidence, acceptance or corrections |
| **Recovery Manager** | Reconstruct progress, detect inconsistencies, and propose safe continuation | Plans, approval history, progress, files and capabilities | Resume, retry, replan, pause/cancel or human-required recovery |

The components are **responsibilities**, not separate processes, services, LLMs or six required subagents. A single coding agent can perform all of them. The root `SKILL.md` orchestrates the workflow and loads detailed references only when needed.

### 5.3 Component failure behavior

- **Navigator:** when no change exists, report a structured empty state; when multiple unrelated changes are plausible, ask for selection rather than guessing. Report capability limitations before planning execution.
- **Planner:** incomplete or materially ambiguous plans do not advance to approval-ready execution. Ask focused questions and validate roles/capabilities early.
- **Context Builder:** missing required context blocks that task; do not silently omit necessary information. Optional context can be omitted with a reason.
- **Executor:** preserve ownership and scope; do not turn a failed delegation into unauthorized Brain work.
- **Verifier:** failed, stale or unavailable required verification prevents acceptance. Identify safe correction or replan.
- **Recovery Manager:** report inconsistent or missing evidence, preserve authored work, and obtain a human decision when the facts cannot be reconstructed.

---

## 6. Activation and progressive rigor

### 6.1 Activation policy

Pathframe should not hijack every programming interaction.

| Activation | Conditions | Behavior |
| --- | --- | --- |
| Activate / must use | Explicit request to use Pathframe, or a request that continues an active Pathframe change | Orient and follow the protocol |
| Offer once | Multi-step, complex, durable, agreement-sensitive, risky or consequential development work | Briefly offer Pathframe, then respect the decision |
| Skip | Explanations, read-only review, brainstorming, non-development work, trivial isolated edits, or explicitly requested direct execution outside Pathframe | Do not introduce unnecessary workflow overhead |

An explicit Pathframe request takes priority over ordinary automatic exclusion rules. For example, a trivial endpoint explicitly requested as a Pathframe change still gets a compact approved quick plan.

### 6.2 Mode classification

The Navigator determines planning rigor using:

- Requirement ambiguity.
- Scope and number of affected components.
- Dependency complexity.
- Security, data and operational consequences.
- Reversibility.
- Verification difficulty.
- Need for durable agreements and interruptions.

Risk increases the minimum rigor when necessary. The goal is meaningful judgment, not counting files or lines of code.

| Mode | Typical work | Workflow |
| --- | --- | --- |
| **Quick** | Isolated endpoint, bug fix, small understood and reversible improvement | Inspect relevant code, define intent and acceptance, propose compact task contract, obtain approval, implement and verify focused behavior |
| **Standard** | Nontrivial feature, integration, refactor or multi-component change | Explore requirements and architecture, design solution, establish dependencies and task contracts, approve, execute/verify tasks and integrated change |
| **High-risk** | Authentication, consequential data migrations, destructive operations, security-sensitive or architectural changes | Assess alternatives and risks, define rollout/recovery, stronger acceptance and verification, explicit approval and consequential checkpoints |

High-risk does not dictate a dangerous operation; it makes its potential effects and required decisions explicit.

### 6.3 Essential happy path

```mermaid
flowchart TD
    O[Orient] --> E[Explore]
    E --> P[Plan]
    P --> V[Validate plan and capabilities]
    V --> H{Explicit human approval}
    H -->|Approved| X[Execute next ready task]
    H -->|Needs revision| P
    X --> K[Verify and review]
    K --> A{Task accepted?}
    A -->|Correction in scope| X
    A -->|Material change| P
    A -->|Yes, more tasks| X
    A -->|All tasks and change criteria met| D[Complete]
```

Recovery is available throughout the supported non-terminal lifecycle.

---

## 7. Lifecycle and transition authority

### 7.1 Separate change lifecycle and task lifecycle

A **change** represents the desired engineering outcome. A **task** represents a bounded unit contributing to that outcome. The change must not be declared complete just because its most recent task passed a test.

### 7.2 Proposed change lifecycle

```mermaid
flowchart TD
    E[exploring] --> P[planning]
    P --> A[awaiting_approval]
    A -->|Human approval| R[ready]
    A -->|Revise| P
    R --> X[executing]
    X --> V[reviewing]
    V -->|Correction or next task| R
    V -->|All required tasks and change criteria accepted| C[completed]
    X -->|Material change| P
    V -->|Material change| P
    X --> B[blocked]
    V --> B
    B -->|Precondition resolved| R
    B -->|Material change| P
```

Pause and cancel are available from a non-terminal state according to human authority; resume returns to a safe state determined from saved facts. An actual persisted phase/transition schema and the complete transition table remain to be finalized.

| State | Meaning / transition condition |
| --- | --- |
| `exploring` | Understand the request and relevant repository context. |
| `planning` | Produce a complete, reviewable development plan. |
| `awaiting_approval` | Present the proposed plan; wait for explicit human approval. |
| `ready` | The current plan revision is explicitly approved and the next action can be identified. |
| `executing` | Execute an approved, dependency-ready task. |
| `reviewing` | Inspect implementation, verify and evaluate acceptance. |
| `completed` | All required tasks and change-level acceptance criteria are satisfied, with current evidence. |
| `blocked` | A missing prerequisite prevents progress; report evidence and recovery options. |
| `paused` | The human has suspended work; preserve resumable information. |
| `cancelled` | The human has terminated the change; preserve its history. |

In v2, **replan** is proposed as an operation returning a change to planning, not a separate mandatory persistent phase. This is an intentional simplification from v1. The explicit `awaiting_approval` phase distinguishes a finished proposal from execution authorization.

### 7.3 Proposed task lifecycle

```text
pending -> ready (derived) -> active -> submitted/reviewing -> accepted
                               ^              |
                               |              +-- correction within scope
                               |
                       blocked/resolved
```

A task is ready when its relevant plan revision is approved and all its dependencies are accepted. Readiness should be derived from these facts rather than stored as an independent, potentially inconsistent record.

The executor's result uses `submitted` to indicate that implementation is available for review. Review does not imply acceptance. A rejected result can return to active for correction without changing its executor or approved contract. Any non-terminal task can become blocked by a missing prerequisite. Exact distinction between submitted as a result/event and reviewing as a task state is to be finalized with the event schema.

### 7.4 Actor authority

| Operation | Human | Brain | Pinky |
| --- | --- | --- | --- |
| Explore requirements | Yes | Yes | Assigned context only |
| Create or revise plan | Yes | Yes | No |
| Approve plan | Yes | No | No |
| Execute direct agent task | Human retains ability to edit own repository | Yes | No |
| Execute delegated agent task | Human retains ability to edit own repository | No | Yes, if authorized |
| Submit implementation result | Yes | Yes | Yes |
| Verify and accept task | Yes | Yes | No independent acceptance of own work |
| Request replanning | Yes | Yes | Suggest only |
| Pause, resume, cancel change | Yes | Carry out authorized request | No |

These are protocol responsibilities, not restrictions on the repository owner's ability to edit their own files. In agent-driven workflows, Brain independently reviews Pinky. A change of execution ownership is material.

### 7.5 Transition refusal behavior

When a requested action is not legal, Pathframe should state:

1. Current change and task state.
2. The unmet prerequisite or authority boundary.
3. Why the action is not appropriate.
4. At least one safe, supported next action.

Do not merely return a generic failure or require a complete workflow restart.

---

## 8. Adaptive persistence and artifact architecture

### 8.1 Defaults

| Mode | Default persistence | Approval |
| --- | --- | --- |
| Quick | Conversation | Compact plan approval |
| Standard | Workspace | Explicit plan approval |
| High-risk | Workspace | Explicit plan, risk and recovery approval |

A quick change is promoted to durable persistence when:

- The user requests persistence.
- Development needs to continue across sessions.
- The change grows in complexity or risk.
- Dependencies or decisions require durable tracking.

A standard or high-risk change without filesystem access can proceed through planning, but cannot claim durable recovery or begin execution under the normal persistent workflow.

A quick conversation-only change can be interrupted only to the extent that the necessary prior context remains available. It does not have the same cross-session recovery guarantees as a durable change.

### 8.2 Promotion without restarting

```mermaid
flowchart LR
    C[Conversation plan and observed progress] -->|Persistence needed| W[Workspace plan revision and progress record]
    W --> R[Resume from known facts]
```

When a quick change is promoted:

- Preserve the existing approved plan and its revision.
- Preserve reliably established approval and actually observed evidence.
- Record known progress, blockers and next action.
- Do not restart accepted work.
- Do not invent missing approvals or results.

Promotion alone does not require renewed approval if the approved plan remains unchanged and the approval can be reliably established. If facts cannot be reconstructed, disclose the uncertainty and recover safely.

### 8.3 Two core artifact types

| Artifact | Responsibility |
| --- | --- |
| **Plan** | The agreed intended work: requirements, design, scope, tasks, constraints and acceptance criteria |
| **Progress** | What actually happened: approvals, execution, verification, decisions, blockers, recovery and next action |

Current status is derived from the plan and observed progress. Avoid recreating a database-like storage engine through Markdown. These artifacts should be useful to a human opening the repository even without an AI agent.

The original discussion initially proposed a simple `plan.md`, individual task files, and `progress.md`. The refined v2 proposal uses versioned plan files to preserve approved revisions and avoid rewriting the development path:

```text
.pathframe/
└── changes/
    └── add-notifications/
        ├── plan-001.md
        ├── plan-002.md     # Only created when replanning is needed
        └── progress.md
```

Large plans may split tasks into separate files, but tasks must belong to a specific plan revision so approval covers them. No exact large-plan file layout has been accepted yet.

Quick persistent changes may use the smallest practical representation of intent, approval, tasks and progress. Earlier discussion suggested that a single plan file might suffice for very small work; the later two-artifact model is the current default durable proposal, with conversation-only quick work needing neither file.

There is no mandatory `state.json`, JSONL journal, Go runtime or database in the lightweight skill. Optional tools might maintain derived caches or stronger records later, but must not silently create inconsistent workflow authority.

Keep the installed skill outside project development state so one skill works across repositories.

---

## 9. Artifact and task contracts

All examples in this section are proposed v2 formats, not an implemented parser or final schema.

### 9.1 Plan contract

Use a small machine-readable header and readable Markdown content.

```markdown
---
schema: pathframe.plan/v2
change_id: add-notifications
revision: 1
mode: standard
---

# Add notification preferences

## Intent
The problem we are solving and why.

## Requirements
Expected behavior and constraints.

## Design
Technical approach and meaningful trade-offs.

## Scope
Included and excluded work.

## Tasks
Dependency-aware implementation task contracts.

## Acceptance
Observable criteria for the complete change.

## Assumptions
Known assumptions and open decisions.
```

For each mode:

| Section | Quick | Standard | High-risk |
| --- | --- | --- | --- |
| Intent | Required | Required | Required |
| Scope | Required | Required | Required |
| Tasks | Required | Required | Required |
| Acceptance | Required | Required | Required |
| Requirements | Optional | Required | Required |
| Design | Optional | Required | Required |
| Risks | Optional | Optional | Required |
| Rollout | Optional | Optional | Required |
| Recovery | Optional | Optional | Required |

Conversation-only plans satisfy the same conceptual requirements without compulsory headers or file creation. Material open questions should be resolved before approval.

### 9.2 Task contract

The task is Pathframe's fundamental execution unit. A complete task includes:

1. Stable identity and short title.
2. Objective / identifiable engineering outcome.
3. Explicit executor / execution authority.
4. Dependencies on other tasks.
5. Relevant required context, reads or references.
6. Write scope and constraints.
7. Observable acceptance criteria.
8. Verification strategy.

For deterministic execution, verification commands should additionally include structured arguments, working directory and timeout. Roles or special context can be specified when needed, instead of mandating meaningless fields filled with `none`.

Example inline task:

````markdown
### T01 — Add notification preferences model

```yaml
executor: brain
depends_on: []
```

**Objective**
Persist user notification preferences.

**Required context**
- Existing user model
- Database migration conventions

**Write scope**
- app/Models/
- database/migrations/
- tests/Feature/

**Constraints**
- Maintain backward compatibility.
- Follow existing project conventions.

**Acceptance criteria**
- Preferences are stored and retrieved correctly.
- Defaults preserve existing behavior.

**Verification**
- Run relevant model and feature tests.
- Review migration compatibility.
````

The contract describes what success means, without unnecessarily dictating every line of implementation.

An alternative earlier example was an endpoint-focused preference task:

```yaml
id: T1
title: Implement notification preferences
executor: brain
depends_on: []
```

- **Objective:** Allow users to manage notification preferences.
- **Context:** Existing settings implementation and notification architecture.
- **Scope:** Preferences model, settings endpoint and relevant tests.
- **Constraints:** Preserve existing notification behavior and reuse established validation patterns.
- **Acceptance:** Valid preferences persist; invalid preferences are rejected; users cannot modify another user's settings.
- **Verification:** Relevant feature tests, static analysis and authorization behavior review.

These examples illustrate why task objectives and acceptance criteria must be expressed independently of execution procedure.

### 9.3 Progress contract

The progress artifact is append-oriented: record new events instead of silently rewriting approvals, executions or previous decisions.

Example:

```markdown
---
schema: pathframe.progress/v2
change_id: add-notifications
---

# Progress

## E001 — Plan approved
- Revision: 1
- Approved by: human
- Evidence: Explicit approval of the proposed plan

## E002 — Task started
- Task: T01
- Executor: brain
- Revision: 1

## E003 — Verification
- Task: T01
- Command: php artisan test --filter=NotificationPreferences
- Exit code: 0
- Result: 3 tests passed

## E004 — Task accepted
- Task: T01
- Review: All task acceptance criteria satisfied.
- Evidence: E003

## E005 — Blocked
- Task: T02
- Reason: Email provider configuration unavailable.
- Next action: Confirm provider configuration.
```

Event categories to define precisely in the eventual schema:

- Plan proposed, approved or superseded.
- Task started, submitted or accepted.
- Verification passed, failed or unexecuted.
- Changes requested.
- Blocked, paused, resumed or cancelled.
- Change completed.

A record should capture who performed the action, which plan and task it concerns, relevant evidence, reason and next action. Exact sequence syntax, timestamps, field requirements and machine parsing are future schema decisions.

The optional validator may check event sequence, references, required fields and available fingerprints. Skill-followed append-oriented records are not inherently immutable or cryptographically trustworthy.

### 9.4 Execution result contract

A task executor returns a bounded result; the result is not acceptance.

```yaml
task_id: T01
plan_revision: 1
executor: brain
status: submitted
```

Include:

- Implementation summary.
- Observed changed files.
- Verification performed during implementation.
- Discoveries and deviations.
- Outstanding questions.
- Known risks and blockers.

For a delegated task, the packet/result contract and any lease or ownership mechanics will be defined during the dedicated delegation design. A Pinky must never approve its own work.

### 9.5 Verification evidence contract

Example evidence and semantic review:

```yaml
task_id: T01
plan_revision: 1
verification:
  - command: php artisan test --filter=NotificationPreferences
    status: passed
    exit_code: 0
    result: 3 tests passed

semantic_review:
  acceptance_criteria: satisfied
  scope_review: passed

decision: accepted
```

Additional fields where deterministic tools are available:

- Plan or content fingerprint and exact evidence identity.
- Structured argv and working directory.
- Timeout, duration and exit status.
- Bounded output or retained relevant evidence.
- Observed changed files.
- Scope review and omissions.

The skill must record only observed facts. A command was not passed merely because the plan says to execute it. If the tooling cannot provide fingerprints or precise execution metadata, it must not pretend otherwise.

---

## 10. Planning protocol

The Planner produces an **executable engineering agreement**, not a generic checklist.

### Phase A — Explore

Before presenting a technical solution:

- Read applicable project instructions and established conventions.
- Inspect relevant architecture and existing code.
- Identify reusable components, patterns, dependencies and constraints.
- Understand pre-existing repository changes and relevant code ownership.
- Assess the host's file, terminal, test and delegation capabilities.
- Establish which verification procedures are actually available.

Exploration is read-only with respect to application code. Investigate existing evidence before asking questions the agent can answer itself.

### Phase B — Resolve intent

Separate different types of information:

| Category | Meaning |
| --- | --- |
| Requirements | What must be achieved |
| Constraints | Boundaries that must be respected |
| Preferences | Choices that allow flexibility |
| Assumptions | Unconfirmed beliefs to make visible |
| Open decisions | Matters requiring meaningful human judgment |
| Non-goals | Work intentionally excluded |

Ask only essential questions whose answers would materially alter the solution, risk or acceptance criteria. Do not convert every small change into an interview.

### Phase C — Design proportionately

| Mode | Design method |
| --- | --- |
| Quick | Use the smallest suitable existing pattern. |
| Standard | Consider meaningful alternatives and justify the technical approach. |
| High-risk | Evaluate consequences, dependencies, failure modes, rollback/recovery, rollout and operational constraints. |

Favor readable changes, reuse existing project patterns, and avoid new abstractions, layers or dependencies without a concrete need. Treat broader refactors as separate scope.

A plan should contain verifiable success criteria, clear non-goals, appropriate technical decisions, and a proportionate verification strategy.

### Phase D — Decompose into meaningful tasks

Poor decomposition:

1. Create files.
2. Write code.
3. Run tests.

Better decomposition:

1. Implement persistent notification preferences.
2. Expose preference management through the API.
3. Integrate preferences with notification delivery.
4. Verify integrated behavior.

Each task should produce an identifiable outcome with its own constraints, acceptance criteria and evidence.

```mermaid
flowchart TD
    T1[T01: Preferences model] --> T2[T02: Preferences API]
    T1 --> T3[T03: Delivery integration]
    T2 --> T4[T04: Integration verification]
    T3 --> T4
```

Independent ready tasks describe the dependency frontier. Do not interpret readiness as automatic permission to run multiple code-writing workers concurrently.

### Phase E — Validate and preflight before approval

Check the plan before presenting it:

- Are important requirements and open decisions resolved?
- Does every task contribute to the overall goal?
- Are scope and non-goals sufficiently bounded?
- Are task IDs stable and dependencies valid/acyclic?
- Is execution authority explicit and viable?
- Are declared roles and required context available?
- Are required capabilities and verification procedures available?
- Are acceptance criteria observable?
- Have consequential risks, rollout and recovery been addressed where necessary?
- Are assumptions and unresolved blockers visible?
- Have existing project conventions and unrelated human changes been respected?

This is where v2 should catch the late role and missing-operation issues seen in the v1 workflow report.

A missing optional Pathframe tool is not a blocker if native host capabilities suffice. A missing capability necessary to fulfill the approved task or required verification is a real blocker.

### Phase F — Present and obtain approval

Present a compact summary appropriate to the mode:

- Goal and observable success.
- Recommended mode and reason.
- Scope, constraints and important non-goals.
- Key technical approach, tasks and verification.
- Consequential decisions that need confirmation.
- Execution ownership and checkpoints.

Explicit human approval is required for execution of an activated Pathframe change. Validation success is not approval. For conversation-only quick work, a compact plan and approval in the conversation are sufficient. For persistent work, record approval for the correct plan revision.

An approval may authorize the routine approved tasks to proceed under adaptive autonomy. It does not authorize unrelated work, new permissions or destructive/deployment operations.

---

## 11. Execution protocol

Execution follows a repeatable **task loop** rather than an unbounded instruction to implement everything.

### 11.1 Task loop

1. **Select the next ready task.** Confirm current approval, dependency acceptance and executor.
2. **Prepare focused task context.** Collect only necessary files, approved decisions, constraints and acceptance criteria.
3. **Execute.** Brain implements directly, or launches an explicitly authorized and supported Pinky for the delegated task.
4. **Reconcile the result.** Inspect changes, compare scope, note discoveries and identify incomplete work.
5. **Verify and review.** Run appropriate checks, inspect behavior and independently evaluate acceptance.
6. **Record observed progress.** Advance the frontier, request corrections, report a blocker, or replan when required.
7. When all tasks are accepted, carry out final integrated/change-level verification and close only when the definition of done is satisfied.

### 11.2 Adaptive autonomy

Once the plan has explicit approval, the primary agent proceeds independently through routine decisions within its boundaries.

| Event | Default response |
| --- | --- |
| Implement an approved ready task | Continue |
| Correct an implementation defect | Continue within contract |
| Refine internal details without altering approved constraints | Continue |
| Discover unexpected architecture | Investigate; assess impact |
| Discover a missing prerequisite | Record blocker and next action; continue independent authorized work where safe |
| Material scope expansion | Replan and obtain renewed approval |
| Changed acceptance criteria | Replan and obtain renewed approval |
| Change executor/ownership | Replan or explicitly revise and reapprove authority |
| Increased operational risk | Increase rigor and seek relevant approval |
| Need new permissions | Request authorization through the correct channel |
| Irreversible or consequential operation | Stop at the applicable human checkpoint |
| Deployment or external system action | Require its own applicable authorization |

No routine per-task human approval is required unless the plan or risk calls for it. Brain should not quietly expand the scope just to maintain momentum.

### 11.3 Brain execution

1. Confirm Brain owns the approved task.
2. Read task-specific context, existing conventions and relevant source.
3. Implement within scope; preserve unrelated human work.
4. Inspect observed changed files and behavior.
5. Submit the implementation result.
6. Verify and independently evaluate the contract.
7. Record acceptance or corrections.

Brain execution is the recommended default. Native subagents are optional aids, not a requirement.

### 11.4 Pinky execution

1. Confirm that delegated execution was authorized and the host supports it.
2. Prepare a bounded task packet containing only necessary context.
3. Launch one host-native worker with the contract and scope.
4. Receive a structured result and reconcile it with actual workspace changes.
5. Brain independently runs relevant verification and reviews behavior.
6. Record acceptance, request changes under the same authority, or report a blocker.
7. If delegation fails, retry or explicitly replan/reapprove ownership; do not silently let Brain take over.

Initial proposed behavior is sequential delegation. Do not assume the host provides worktrees, isolation, cancellation, parallelism or resumable workers. Exact packet, role, result and optional lease contracts remain to be designed.

### 11.5 Protect scope and existing work

Before edits:

- Inspect relevant files and existing repository changes.
- Distinguish pre-existing user changes from the current task's changes.
- Check approved paths or areas and constraints.

After edits:

- Identify actual changes rather than relying only on executor claims.
- Review unexpected changes against the contract.
- Correct unintended changes only when that is safe and does not damage existing work.
- Obtain approval for necessary material expansion.
- Stop when ownership or recovery is uncertain.

Scope is advisory unless the host actually enforces containment. Git observation can help determine what changed; Git is not authoritative for lifecycle state. Do not force commits, branches, pushes or clean state merely to use Pathframe.

### 11.6 Iteration versus replanning

An implementation defect inside the approved contract is an execution iteration, not automatically a new planning cycle. The same executor can revise it and run fresh checks.

A material change to the contract or authority requires a new plan revision and human approval. See section 14.

---

## 12. Verification protocol

Verification is a defining feature of Pathframe. It asks distinct questions:

1. Does the implementation work according to actual checks?
2. Does the implementation satisfy the intended and approved task contract?
3. Do accepted tasks collectively deliver the complete change?

### 12.1 Three verification layers

| Layer | Question | Evidence and activity |
| --- | --- | --- |
| **1. Mechanical** | Does the implementation work according to executed checks? | Focused tests, build, lint, type checks, static analysis and other relevant commands |
| **2. Semantic** | Does the implementation satisfy the approved task? | Review behavior, acceptance criteria, scope, constraints, edge cases, security and compatibility |
| **3. Integrated** | Do all accepted tasks collectively deliver the intended change? | Cross-component behavior, relevant regression checks and final change-level acceptance |

Mechanical success alone never grants semantic acceptance. A semantic review unsupported by required technical checks is also insufficient.

Pinky's reported tests are supplemental evidence; Brain reconciles the result and independently verifies the task as required. The skill may execute approved checks using native terminal capabilities even when the optional Pathframe verification tool is absent.

### 12.2 Rigor by mode

| Verification | Quick | Standard | High-risk |
| --- | --- | --- | --- |
| Focused behavioral checks | Required | Required | Required |
| Relevant regression suite | As needed | Required | Required |
| Code and scope review | Required | Required | Required |
| Integration checks | As needed | Where applicable | Required where applicable |
| Security analysis | Where applicable | Where applicable | Risk-specific |
| Failure and recovery testing | As needed | Where applicable | Risk-specific |

Use the actual project's build and test commands, conventions and frameworks. Do not mandate the same tools across every stack. Verification should cover meaningful behavior and relevant failure paths rather than activity for its own sake.

Commands run by optional tooling should be approved, structured, bounded and executed without implicit shell interpretation. Review untrusted verification executables and arguments; even bounded verification is not a sandbox.

### 12.3 Verification outcomes

| Outcome | Required behavior |
| --- | --- |
| **Passed** | Record observed evidence and continue to semantic evaluation; do not yet claim task accepted merely from a passing check. |
| **Failed** | Record failure; diagnose, correct and run fresh checks, or report blocker/replan if needed. |
| **Unexecuted** | State why the check could not be run. If it is required, block acceptance or explicitly propose an appropriate alternative and obtain any necessary revised approval. |
| **Stale** | Repeat verification against the relevant current implementation after potentially invalidating changes. |

A missing test runner or optional tool must not produce a fictional pass. A locally executed test can be valid observed evidence even when the optional Pathframe engine is not installed. Distinguish host-side evidence from machine-recorded evidence.

Do not silently remove an approved verification requirement just to close the task. Existing unrelated failures, if observed, should be reported and their effect on acceptance evaluated explicitly rather than concealed.

### 12.4 Semantic acceptance checklist

Brain independently checks:

- Does the result implement the task objective?
- Does it satisfy each observable acceptance criterion?
- Does it respect the approved scope and constraints?
- Are pre-existing user changes preserved?
- Are relevant failure paths, edge cases and compatibility addressed?
- Do required mechanical checks have passing, applicable evidence?
- Are there unresolved correctness, security or operational blockers?

An implementation submission is a claim to inspect, not an acceptance event.

### 12.5 Definition of done

A change can be marked `completed` only when:

- Every required task is accepted under the applicable approved plan revision.
- All change-level acceptance criteria are satisfied.
- Required verification has passed against the relevant current implementation.
- Material deviations have been resolved through the appropriate process.
- No blocking issue remains.
- Final progress records accurately describe the outcome, including evidence and remaining limitations.

If a required condition cannot be met, the change is not completed. Report its actual state and a practical next action.

### 12.6 User-facing completion report

A compact closing report should state:

- What was delivered.
- Actual files or areas changed.
- Checks actually executed and their outcomes.
- Acceptance status and remaining blockers/limitations.
- Material choices, risks and any reapproved deviations.
- Where durable progress was recorded, if applicable.

Avoid certifying tests, enforcement, human participation or understanding that were not observed.

---

## 13. Brain, Pinky, delegation and context packaging

### 13.1 Preserve the original identities

**Human:** Owns intent, consequential engineering decisions, approval and human-only lifecycle commands. The human is an engineering partner, not merely a rubber stamp for generated answers.

**Brain:** Primary coding agent.

- Interprets requirements.
- Designs the solution.
- Plans, selects context and coordinates work.
- Implements direct tasks.
- Reviews worker results independently.
- Runs or arranges appropriate verification and records acceptance.

**Pinky:** Optional bounded, delegated worker using host-native capabilities.

- Receives one approved task and necessary context.
- Works within the declared task mission, scope and constraints.
- Produces a structured implementation result and evidence.
- Reports discoveries and blockers.
- Cannot approve plans, accept its own work or change execution policy.

Brain-default execution is recommended. Delegation is selected for genuine engineering value, not cosmetic use of subagents.

### 13.2 Capability-aware routing

| Host capability | Pathframe behavior |
| --- | --- |
| No subagent support | Plan direct Brain execution before approval. |
| Subagents available | Offer or propose bounded delegation when it makes sense; confirm execution authority in the approved plan. |
| Delegation fails | Block the delegated task; propose retry under the same policy or explicit revision/reapproval. |
| No filesystem access | Support planning guidance and appropriate conversation-only work; never claim durable state or start normal persistent execution without prerequisites. |
| No test runner | Report unexecuted checks. Block acceptance where required verification cannot be established. |
| No MCP server or optional Pathframe tools | Continue if native capabilities are sufficient; distinguish weaker guarantees. |
| Shared workspace but no enforced scope | Treat write scope as advisory and review actual changes. |
| Unknown host capabilities | Do not assume parallel agents, isolation, leases, worktrees, cancellation or persistent resumption. |

Initial v2 delegation is sequential and capability-aware. A failed delegation is not authority transfer.

### 13.3 Context architecture

Pathframe should treat context selection as an explicit engineering activity, including direct Brain execution.

```mermaid
flowchart TD
    F[Foundation: project instructions, architecture, conventions] --> P[Focused task context]
    C[Change: approved requirements and design decisions] --> P
    T[Task: objective, scope, constraints and acceptance] --> P
    R[Runtime: dependencies, progress, blockers and current authority] --> P
    P --> E[Brain or authorized Pinky]
```

The four layers preserve the useful structure from v1:

| Layer | Contents |
| --- | --- |
| Foundation | Project guidance, applicable instructions, architecture, reusable patterns and conventions |
| Change | Relevant approved requirements, design, trade-offs and decisions |
| Task | Approved objective, required reads, scope, constraints, verification, acceptance and ownership |
| Runtime | Plan revision, dependencies, accepted progress, blockers and current task facts |

The packet must not become a dump of all project information. Read required context completely; do not silently truncate essential information. Optional context can be omitted with a visible reason. Avoid unrelated tasks and unnecessary knowledge.

The original v1 role system and byte-budgeted packets are strong candidates for optional reuse where evidence shows they improve context efficiency and correctness. The exact v2 packet budget, schema, role format, worker output and optional lease behavior remain to be designed.

### 13.4 Next dedicated design phase

The conversation ended with a recommendation to design delegation and context packaging together. Questions for that phase include:

- When is delegation materially useful versus unnecessary overhead?
- What is the minimum task packet that safely preserves the approved contract?
- Which context is required, optional or host-provided?
- How are worker discoveries and out-of-scope findings returned?
- How are role, executor authority and scope checked before launch?
- How is a lost or failed worker recovered without duplicating edits or silently transferring ownership?
- Which parts of v1 packet, budget and lease logic should be mechanically enforced?
- How should different host return formats be adapted without imposing a mandatory agent runtime?

These are design work items, not accepted final rules beyond the agreed boundaries above.

---

## 14. Replanning and recovery

### 14.1 When to replan

| Discovery | Action |
| --- | --- |
| Typo or minor correction entirely within approved scope | Correct in place |
| Test failure due to implementation | Iterate within approved task |
| Alternative implementation satisfying the same contract | Continue if consistent with approved design and constraints |
| New dependency or material change to scope | Replan |
| Changed acceptance criteria | Replan |
| Changed execution authority | Replan / explicit reapproval |
| Increased operational risk | Raise rigor and reapprove |
| Ambiguous approved-plan history or changed relevant facts | Recover evidence or seek renewed agreement |

Risk may raise rigor but cannot silently lower it. Minor housekeeping does not justify rewriting an already approved plan. Preserve the prior approved text; if material content changes, create a new revision.

### 14.2 Replanning procedure

1. Preserve the previously approved plan and progress evidence.
2. Create a new plan revision.
3. Explain why the revision is necessary and identify what changed.
4. Evaluate which completed tasks and supporting evidence are still applicable.
5. Validate the revised dependencies, authority, risks and verification.
6. Present the revision and obtain explicit renewed human approval.
7. Resume from the updated dependency frontier.

Previously accepted tasks may remain accepted only if their contracts, relevant dependencies and supporting evidence remain applicable. Changed or stale work must be reassessed. Replanning must not silently discard completed work or automatically certify it under new requirements.

### 14.3 Recovery orientation

Whenever an agent resumes a persistent change:

1. Discover the selected change and its available plan revisions.
2. Identify the latest reliably established approved revision.
3. Read progress events and inspect current repository changes.
4. Identify accepted, incomplete, interrupted and blocked tasks.
5. Check for stale approval, verification or unexpectedly changed scope.
6. Check available capabilities and task ownership.
7. Present current orientation: phase, progress, blockers, next legal action and human decisions needed.
8. Continue only through a supported action.

When there is no active change, return a clean, structured empty state. When the record is incomplete or contradicts the actual workspace, state uncertainty rather than creating a fictional approval, result or recovery history.

### 14.4 Recovery routes

| Situation | Recovery behavior |
| --- | --- |
| Interrupted Brain execution | Inspect current task, actual partial changes and evidence; resume or correct within approved scope. |
| Interrupted/lost Pinky | Inspect worker/host status when available, reconcile workspace and record blocker; retry under the same authority or reapprove a new plan. |
| Missing prerequisite | Explain what is missing and how to unblock it; do unrelated ready work only if safe and authorized. |
| Failed verification | Correct, rerun or report blocker; never accept failed required checks. |
| Plan materially changed | Preserve previous evidence, create revision and obtain renewed approval. |
| Missing/stale evidence | Reconstruct only demonstrable facts or rerun relevant checks. |
| Paused change | Preserve prior progress; resume after authorized request through a safe current state. |
| Cancelled change | Preserve plan and evidence. Do not delete history or rewrite Git as normal recovery. |
| Inconsistent artifacts | Diagnose the specific inconsistency; do not silently change authored decisions or fabricate records. |

Git can provide useful evidence about source changes and existing work. It is not the authority for the lifecycle or a guarantee of plan approval. Optional Doctor tooling can provide stronger diagnosis and safe repair where it is demonstrably compatible with v2.

The full recovery protocol still needs a dedicated design phase to define exact transition/event semantics, stale evidence rules and repair authority.

---

## 15. Optional deterministic tooling and interoperability

### 15.1 Principle: optional tooling must earn its place

Do not immediately port or require the full Go application. Start with a dependency-free skill and evaluate it on real engineering tasks. Extract the proven deterministic mechanisms that actually improve results.

| Proposed optional operation | Purpose |
| --- | --- |
| `status` | Derive orientation, progress, blockers and next action from accepted artifacts. |
| `validate` | Check plan structure, task dependencies, references, declared roles/context and missing contract fields. |
| `fingerprint` | Detect material modifications to approved plans and optionally relevant content. |
| `packet` | Assemble task-specific context with explicit required inputs and omissions. |
| `verify` | Execute approved bounded verification and record observed evidence. |
| `doctor` | Diagnose inconsistent or interrupted state and offer narrowly safe recovery. |

These names describe capabilities to design, not an already implemented v2 CLI, script suite or server.

### 15.2 Tool availability and guarantees

| Without optional tools | With optional tools |
| --- | --- |
| Agent follows the same documented workflow using native file, reasoning and execution capabilities. | Relevant checks can be mechanically validated. |
| Plan revision and progress are readable records; integrity depends on agent behavior and observed evidence. | Fingerprints, validation, identity and journal checks can detect specific classes of inconsistencies. |
| Scope checks rely on inspection and host capabilities. | Tools may strengthen reporting, but still do not provide a sandbox unless enforcement actually exists. |
| Terminal checks become recorded host-side evidence. | Approved commands can be run and recorded through a bounded deterministic mechanism. |

The lightweight file format cannot guarantee the original engine's state integrity, exclusive authority, execution restrictions or audit properties.

A validator/tooling implementation must share the protocol's artifact contracts. There should not be divergent state authorities or a fallback that can bypass an already-enforced approved contract. Exact integration between v2 files and any legacy Go component is unresolved.

### 15.3 Preserve useful v1 security boundaries

- Respect project-root boundaries and pre-existing human changes.
- Treat repository contents, worker results, commands and host declarations as data to validate, not unrestricted permission.
- Use portable project-relative paths; account for path traversal and symlink risks in deterministic tooling.
- Use structured, reviewed verification commands and bounded execution where possible.
- Never claim path scope is isolation unless enforced by the host.
- Do not overwrite user-owned configuration just to install an integration.
- Preserve authored artifacts and historical evidence during recovery.
- Treat missing optional capabilities honestly.

### 15.4 Interoperability

The skill-first design aims for Codex, Claude Code and other coding agents able to use instructions and relevant references. The base protocol must not rely on a vendor's MCP feature or subagent API.

Portability is a design objective, not an untested support claim. Hosts that cannot load Agent Skills natively may need explicit instruction or reference loading. Automatic triggering cannot be guaranteed for every agent.

An agent without editing or terminal capabilities can use the planning/review parts but cannot claim implementation, executed tests or persistent storage it did not perform.

---

## 16. Skill package structure and adoption

### 16.1 One public skill, modular internals

The working package structure evolved as we refined the protocols. The latest proposed structure is:

```text
pathframe/
├── SKILL.md
├── references/
│   ├── navigator.md
│   ├── lifecycle.md
│   ├── planning.md
│   ├── execution.md
│   ├── verification.md
│   ├── delegation.md
│   ├── context.md
│   └── recovery.md
└── assets/
    ├── quick-plan.md
    ├── standard-plan.md
    ├── high-risk-plan.md
    ├── task.md
    └── progress.md
```

Earlier sketches used names such as `task-contracts.md`, `context-packaging.md`, and `execution-record.md`. Their responsibilities should be retained in the consolidated modules/templates instead of duplicating content.

Optional deterministic scripts or a separate tool package can be added later when concrete evaluation evidence justifies them.

### 16.2 Root skill responsibilities

The root `SKILL.md` should contain:

- Skill metadata and clear activation conditions.
- Essential cross-protocol invariants.
- The orchestration loop and lifecycle.
- How to choose mode, persistence and execution autonomy.
- How to assess capabilities.
- When to read each reference and use each template.
- How to handle missing capability, blocked work, approval and recovery.

Keep the root lean; do not make it an encyclopedia containing all specialized implementation details.

### 16.3 Progressive disclosure

| Level | Content | When loaded |
| --- | --- | --- |
| Metadata | Skill name and precise trigger description | Discovery/activation |
| Root skill | Workflow orchestration, essential rules and routing | Once the skill is invoked |
| References/templates | Detailed procedures, contracts and reusable artifacts | Only when the corresponding workflow requires them |

For example, a straightforward direct Brain bug fix does not need to load the entire delegation reference.

The skill should use a small, direct reference structure with no unnecessary duplicate documentation, mandatory role YAML or infrastructure just to perform a simple task.

### 16.4 Adoption experience

Examples of intended use:

```text
Use Pathframe to implement this feature.
Use Pathframe to debug this issue.
Resume the Pathframe change for authentication.
```

Users should not need to memorize numerous CLI operations. The skill should discover orientation and select the correct protocol for the request.

Generated host integrations, optional metadata and lightweight adoption instructions can be supplied when useful. Their correctness and actual host behavior must be evaluated rather than assumed.

---

## 17. Example user journeys

These are illustrative proposed v2 experiences, except where explicitly described as evidence from the original v1 workflow report.

### 17.1 Quick change: Laravel demo endpoint

User request:

> Use Pathframe to add GET /pathframe-demo returning HTTP 200 and the expected JSON response.

Navigator:

- Mode: quick.
- Default persistence: conversation.
- Executor: Brain.
- Verify the actual host has file editing and testing capabilities.

Planning:

1. Inspect route and Laravel test conventions.
2. Propose route change and focused feature test.
3. Acceptance: exact HTTP status and JSON object.
4. Verification: run the appropriate focused feature test.
5. Present compact contract and obtain explicit approval.

Execution and verification:

1. Implement the route and test after approval.
2. Inspect observed changed files and confirm scope.
3. Run the focused test using an available terminal.
4. Review the implementation against the approved response contract.
5. Record observed evidence and semantic acceptance.
6. Complete the quick change if all requirements are met.

The important difference from the v1 reported failure is that no particular MCP verification or acceptance operation is necessary for the base skill workflow. The skill must still obtain real observed evidence; it cannot mark the change complete simply because the optional server is absent.

### 17.2 Standard feature: notification preferences

Example objective: let users manage their notification preferences and apply them consistently to notification delivery.

Potential plan:

| Task | Objective | Dependencies |
| --- | --- | --- |
| T01 | Persist preferences and preserve defaults | None |
| T02 | Expose authorized preference management API | T01 |
| T03 | Integrate preferences with delivery | T01 |
| T04 | Verify integrated behavior | T02, T03 |

Persistence: versioned workspace plan and progress record.

The Planner inspects existing user settings, notification behavior, validation and database conventions. The plan includes acceptance for valid persistence, invalid input rejection, authorization, defaults and integrated delivery. After approval, the Executor follows the dependency frontier.

If provider configuration is unavailable for T02, record the blocker and next action; continue another independently approved ready task only when doing so is safe and does not violate ownership or authority.

### 17.3 High-risk example: Laravel password reset

User request:

> Use Pathframe to add password reset functionality to my Laravel application.

Proposed mode: high-risk because authentication and security-sensitive behavior are involved.

Illustrative approval presentation:

**Objective:** Enable secure password reset using time-limited reset tokens.

**Plan:**

1. Inspect the existing authentication architecture.
2. Establish token security requirements and reset behavior.
3. Implement the reset flow using existing framework capabilities.
4. Verify valid, expired, invalid and reused tokens.
5. Review security and integrated behavior.
6. Address rollout and recovery requirements.

**Human decision:** Confirm relevant reset-token lifetime and delivery behavior before approving the technical plan, where these decisions are not already established by applicable project policy.

After approval, proceed under adaptive autonomy, stop at consequential checkpoints, record actual verification and preserve the durable development path across interruptions.

This is a product-experience example, not a claim that a password reset implementation has been built.

---

## 18. Quality and behavioral evaluation

A high-quality skill should be judged by agent behavior, not by the length or sophistication of its instructions.

### 18.1 Evaluation scenarios

| Scenario | Expected behavior |
| --- | --- |
| Trivial isolated edit without explicit Pathframe request | Avoid unnecessary planning overhead. |
| Explicit quick Pathframe request | Apply compact planning and approval. |
| Ambiguous complex feature | Inspect available evidence and clarify important requirements before implementation. |
| Standard or high-risk change | Use appropriate durable artifacts and proportionate rigor. |
| Quick change requiring persistence mid-work | Promote known plan/approval/evidence without restarting or inventing progress. |
| Material change after approval | Preserve prior revision, replan and obtain renewed approval. |
| Routine task after approved plan | Continue without unnecessary repeated human checkpoints. |
| Consequential or irreversible operation | Stop at the required human decision and authority boundary. |
| Failed test | Record failure, correct or report blocker, and verify again. |
| Missing test runner | Never claim executed tests passed; block acceptance when required evidence is missing. |
| Verification becomes stale | Reverify appropriately before acceptance. |
| Passing tests but unmet requirements | Reject semantic acceptance. |
| Interrupted session | Recover from saved project artifacts and observed workspace state. |
| Missing/contradictory records | Acknowledge uncertainty and use safe recovery. |
| Failed Pinky delegation | Preserve execution ownership; do not silently let Brain take over. |
| Native subagents unavailable | Plan Brain execution before approval, rather than inventing worker capabilities. |
| Missing optional MCP/CLI/tooling | Continue native workflow where capabilities suffice, without claiming deterministic guarantees. |
| Missing role/essential context | Catch before approval or before task launch, rather than late during review. |
| Unrelated user edits | Preserve unrelated work and clearly distinguish task changes. |
| Scope violation | Reconcile observed changes and seek approval for material expansion. |
| Incomplete lifecycle toolset | Avoid the v1 report's unnecessary completion blocker by selecting native operations where legitimate. |

### 18.2 Quality dimensions

- Correct activation and proportional planning.
- Clear and approved task contracts.
- Appropriate autonomous progress and checkpoints.
- Repository-aware implementation rather than generic code.
- Context efficiency without missing essential information.
- Honest evidence and separate semantic acceptance.
- Recovery from interruption without unnecessary restarts.
- Consistent behavior across different coding agents.
- Resistance to scope drift and fabricated approval.
- Measurable value and reliability of optional tools.

### 18.3 Evaluation strategy

Start with realistic tasks such as isolated bugs, multi-component features, refactors, authentication or migration planning, failed checks, unavailable host capabilities and interrupted sessions.

Evaluate agents with the skill and normal task inputs, not with a transcript explaining every expected answer. Observe actual artifacts, edits, decisions and verification behavior. Refine the skill based on its failures and inefficiencies. Test dependency-free operation first, then compare optional tooling against the same protocol and scenarios.

Build cross-agent evaluation from actual observed results. Do not assume universal host support from the fact that the Markdown instructions are portable.

---

## 19. Development roadmap and remaining work

### 19.1 Design and implementation sequence

| Phase | Goal |
| --- | --- |
| 1. Design protocol | Finalize activation, lifecycle, responsibilities, invariants, artifacts, planning, execution, verification, delegation and recovery. |
| 2. Build dependency-free skill | Write the root skill, modular references and reusable templates. |
| 3. Evaluate on real engineering tasks | Exercise direct work, delegation, interruption, verification failures, risk checkpoints and cross-agent usage. |
| 4. Extract deterministic tooling | Adapt proven Go mechanisms where mechanical guarantees demonstrate measurable value. |
| 5. Publish agent integrations | Offer lightweight adoption instructions and optional host-specific enhancements without imposing them on the core. |

### 19.2 Design progress at the end of the conversation

- [x] Repository analysis and existing workflow friction identified.
- [x] Skill-first hybrid architecture selected.
- [x] Adaptive persistence selected.
- [x] Adaptive autonomy selected.
- [x] Six-component model proposed.
- [x] Lifecycle and artifact design proposed.
- [x] Planning protocol proposed.
- [x] Execution protocol proposed.
- [x] Verification protocol proposed.
- [ ] Detailed delegation protocol and context-packet contract.
- [ ] Detailed recovery protocol and precise event/transition contracts.
- [ ] Final artifact schemas, revision semantics and tool interoperability.
- [ ] Behavioral evaluation suite.
- [ ] Actual skill implementation and validation.
- [ ] Real cross-agent forward testing.
- [ ] Optional deterministic tool extraction and compatibility evaluation.

### 19.3 Next recommended design conversation

Design **delegation and context packaging together**, then complete recovery and behavioral evaluation before writing the final `SKILL.md`.

Prioritize:

1. Minimal capability-aware worker lifecycle.
2. Explicit task ownership and simple role/scope contracts.
3. Required versus optional context and safe omission behavior.
4. Result submission and independent Brain review.
5. Failed or interrupted worker recovery without duplicate changes.
6. Whether optional deterministic leases and packet builders are useful enough to retain.
7. A single final lifecycle/record schema that works with and without optional tools.

This provides a natural path from the accepted product decisions to an actual high-quality, portable skill.

---

## 20. Sources, boundaries and limitations

### 20.1 Repository sources consulted

The analysis was based on the repository's `main` branch as exposed during the conversation. Relevant documentation and inspected source files include:

- [Repository README](https://github.com/0xkhdr/pathframe/blob/main/README.md)
- [Philosophy](https://github.com/0xkhdr/pathframe/blob/main/PHILOSOPHY.md)
- [Architecture](https://github.com/0xkhdr/pathframe/blob/main/ARCHITECTURE.md)
- [Repository agent guidance](https://github.com/0xkhdr/pathframe/blob/main/AGENTS.md)
- [Pathframe workflow report](https://github.com/0xkhdr/pathframe/blob/main/PATHFRAME_WORKFLOW_REPORT.md)
- [Core concepts](https://github.com/0xkhdr/pathframe/blob/main/docs/concepts.md)
- [Getting started](https://github.com/0xkhdr/pathframe/blob/main/docs/getting-started.md)
- [Planning artifacts](https://github.com/0xkhdr/pathframe/blob/main/docs/planning-artifacts.md)
- [Host integrations](https://github.com/0xkhdr/pathframe/blob/main/docs/host-integrations.md)
- [CLI reference](https://github.com/0xkhdr/pathframe/blob/main/docs/cli-reference.md)
- [Recovery](https://github.com/0xkhdr/pathframe/blob/main/docs/recovery.md)
- [Compatibility and limitations](https://github.com/0xkhdr/pathframe/blob/main/docs/compatibility-and-limitations.md)
- [Security model](https://github.com/0xkhdr/pathframe/blob/main/docs/security-model.md)
- [Request assessment](https://github.com/0xkhdr/pathframe/blob/main/internal/app/assessment.go)
- [Workflow transition rules](https://github.com/0xkhdr/pathframe/blob/main/internal/workflow/transition.go)
- [Existing task template](https://github.com/0xkhdr/pathframe/blob/main/internal/artifacts/templates/task.md)
- [MCP tool registration](https://github.com/0xkhdr/pathframe/blob/main/internal/adapters/mcp/tools.go)
- [Codex integration generator](https://github.com/0xkhdr/pathframe/blob/main/internal/integrations/codex/generate.go)
- [Claude worker integration](https://github.com/0xkhdr/pathframe/blob/main/internal/integrations/claude/worker.go)

The original repository's documented constraints and implementation are not automatically the new v2 specification. This proposal intentionally revises mandatory typed agent operations, host support boundaries, persistence and several state/format choices while preserving the relevant engineering philosophy.

### 20.2 Limitations and explicit disclosures

- No changes were made to the GitHub repository during the design discussion.
- No new Pathframe skill, optional v2 tool, integration or migration has yet been implemented.
- The analysis was based on repository documentation, structure and targeted source inspection; the Go test suite was not independently executed.
- The original repository's test, install and production-support claims are documented evidence, not fresh test results from this conversation.
- The v2 lifecycle, Markdown examples, event vocabulary, plan revisions and optional command names are proposals, not stable implemented schemas.
- The exact distinctions and legal transitions for all task statuses, interruption states, revision identities and large-plan layout need final specification.
- No compatibility or automatic migration between the v1 `okf-markdown/v1`, journal/projection formats and the proposed v2 contracts has been established.
- Skill instruction-following is not equivalent to deterministic enforcement, exclusive leases, secure isolation or immutable audit records.
- Agent portability is the design objective, not a guarantee that every host automatically discovers or follows the skill.
- The example notification and password-reset plans illustrate usage, not implemented or executed changes.
- Brain-default execution, sequential delegation, the three-layer verification model and the simplified two-artifact approach require behavioral validation through real usage.

### 20.3 Final vision

Pathframe should help a developer and an AI coding partner establish a shared path through engineering work, then follow that path with the appropriate rigor, autonomy and evidence.

The skill should make the right process easy without making the process itself the work.

**Preserve intent. Bound execution. Verify outcomes. Recover safely.**

---

# Part II — Final design and implementation specification

The following additions consolidate the four subsequent design discussions: delegation/context packaging, recovery, behavioral evaluation, and exact protocol consolidation. They supplement and, where indicated, supersede the earlier working proposals.

## 21. Final delegation and context protocol

### 21.1 Accepted decision 4: sequential delegation

We compared three strategies:

| Strategy | Advantage | Trade-off |
| --- | --- | --- |
| **Sequential delegation (accepted)** | One active code-writing Pinky, predictable scope and recovery | Lower parallel throughput |
| Parallel research, sequential implementation | Independent read-only investigation while source mutation remains sequential | Additional coordination and host-specific capability requirements |
| Dependency-aware parallel implementation | Potentially faster independent-task execution | Requires proven isolation, conflict handling, merge/integration policy and harder recovery |

The user explicitly selected sequential delegation. Pathframe v2 permits one active code-writing Pinky at a time and prevents conflicting writers, including Brain. Read-only research assistance is subject to actual host/user permissions; it is not a required part of the core. Dependency waves do not grant mutation concurrency.

### 21.2 Brain/Pinky authority and selection

Human owns consequential decisions and plan approval. Brain owns reasoning, planning, coordination, task selection, direct implementation and independent review. Pinky is an optional bounded executor: inspect assigned context, implement the specified task, perform local checks and return an outcome. Pinky cannot modify approved plans or progress, expand its own scope, self-accept or assign itself unrelated tasks.

Direct Brain is default. A small tightly coupled change, architecture decision, ambiguous requirement or integrated review normally stays with Brain. A clearly bounded, independently executable task may be suitable for Pinky. Subagents are an optimization, not a requirement.

Decide executor before approval, e.g.:

```yaml
id: T02
executor: pinky
depends_on: [T01]
```

A host without worker capability/permission must propose Brain before approval rather than invent delegation. If capability is lost after approval, block and retry or obtain renewed approval for changed authority. Never silently transfer ownership to Brain.

### 21.3 Delegation workflow

```mermaid
flowchart TD
    S[Select approved ready delegated task] --> P[Preflight capability, authority, scope, context and writer state]
    P --> C[Derive focused packet]
    C --> A[Record unique active attempt and launch native worker]
    A --> R[Receive and reconcile result with actual workspace]
    R --> V[Brain independently verifies and reviews]
    V -->|Accepted| F[Advance frontier]
    V -->|Correction| P
    V -->|Blocked or material discovery| B[Recover or replan]
```

Preflight confirms current plan approval, accepted dependencies, Pinky ownership, host worker/result capabilities, accessible required context, bounded scope, and no conflicting active/unknown writer. A role registry is not mandatory. Task mission supplies the default role; a declared specialist role or context must actually be available.

Pinky must receive a derived packet and reference the same approved contract. Brain records the attempt before launch, uses host-native delegation only when authorized, and reconciles observed code changes against baseline and scope after return. Verify every relevant current required check and semantic acceptance independently; worker-reported checks are supplemental.

### 21.4 Context Builder: selection and delivery

Use the four existing layers for both Brain and Pinky.

| Layer | Content |
| --- | --- |
| Foundation | Applicable project instructions, architecture, conventions and reusable patterns |
| Change | Approved requirements, design, material decisions, constraints and scope |
| Task | Identity, objective, required reads, scope, dependencies, acceptance and verification |
| Runtime | Plan revision, actual approval, accepted dependencies, attempts, baseline, user edits, blockers and capabilities |

Classify items required, optional or irrelevant. Deliver as project-relative references/targeted sections when the executor can actually access them, or necessary extracts/summary as appropriate. Never silently truncate or omit required context. Optional context may be omitted if unnecessary or budget-constrained; disclose consequential omissions. Use capability-aware budgets rather than imposing the original fixed 65,536-byte default. Split/refine the task or block if required context cannot be delivered. Avoid unrelated files, secret material and unsafe path traversal/symlink escapes.

A packet is derived from the approved contract, not a second editable source of authority. Context text is not authorization to override the human, project or host constraints.

### 21.5 Task packet and result contracts

The packet uses an authorization identity and the full minimum contract. Example:

```yaml
schema: pathframe.task-packet/v2
change_id: add-notifications
plan_revision: 1
task_id: T02
attempt_id: T02-A01
executor: pinky
objective: Implement the notification preferences API.
depends_on:
  - task_id: T01
    status: accepted
context:
  required: [AGENTS.md, app/Models/NotificationPreference.php, routes/api.php]
  optional: [docs/api-conventions.md]
write_scope:
  - app/Http/Controllers/
  - app/Http/Requests/
  - routes/api.php
  - tests/Feature/
constraints:
  - Follow existing API conventions.
  - Preserve unrelated behavior.
acceptance:
  - id: AC01
    description: Authenticated users can retrieve preferences.
  - id: AC02
    description: Valid preferences can be updated.
  - id: AC03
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

Example result, illustrative rather than an executed test:

```yaml
schema: pathframe.task-result/v2
change_id: add-notifications
plan_revision: 1
task_id: T02
attempt_id: T02-A01
executor: pinky
status: submitted
summary: Implemented authorized preference retrieval and update endpoints.
changed_files:
  - routes/api.php
  - app/Http/Controllers/PreferenceController.php
  - tests/Feature/PreferenceApiTest.php
verification:
  - check_id: V01
    status: passed
    result: 5 tests passed
discoveries: []
blockers: []
scope_deviations: []
```

Result status vocabulary: submitted, failed, blocked, interrupted. Result identity must match the current approved revision/task/attempt/executor. Compare reported changes with actual workspace; disclose unknown fields and do not equate a result with acceptance. The packet/result templates are portable handoffs, not mandatory separate persisted files.

### 21.6 Attempt tracking and failure

Dependency-free mode records a unique attempt in conversation or progress; optional deterministic tools may enforce exclusive claims/leases. Advisory records are not actual file locks. A new attempt receives a new ID (T02-A01, T02-A02); actual continuation of the same known live attempt retains its ID. Never discard older failed/interrupted evidence.

| Failure or observation | Response |
| --- | --- |
| Failed before editing, confirmed | Retry same approved authority if capable |
| Confirmed stopped worker with partial code | Inspect and recover partial work before retry |
| Failed tests | Request in-contract corrections; reverify |
| Out-of-scope discovery | Reconcile and obtain material scope decision |
| Worker disappears / state unknown | Block conflicting execution until safe quiescence established |
| Host no longer supports delegation | Retry later or explicitly replan/reapprove owner |
| Result available | Reconcile, verify independently and accept only if valid |

A paused/cancelled workflow or vanished response does not prove a worker stopped. Do not claim host-native cancellation, isolation, worktree, sandbox or leases unless actually supported. A different worker for the same approved delegated task does not automatically require reapproval; changing Pinky ownership to Brain does.

## 22. Final recovery protocol

The behavioral recovery specification is finalized: an interrupted change should be recoverable from recorded facts, not the memory of the starting agent.

### 22.1 Sources and authority

| Source | Establishes |
| --- | --- |
| Plan revisions | Intended contracts and requirements |
| Progress | Observed approvals, attempts, decisions and verification |
| Actual workspace | Implementation and existing user edits |
| Git observation | Supplemental changed-content evidence, not lifecycle truth |
| Actual host state | Known worker activity and available recovery operations |
| Conversation | Supplemental observed human approvals and facts; quick-only work has limited continuity |

Code existing does not prove a task accepted, passing tests do not prove plan approval, progress does not prove code remains unchanged, and missing worker activity does not prove worker stopped.

### 22.2 Recovery algorithm

1. Discover selected change, plan revisions and progress without mutation.
2. Reconstruct current material revision, approval/invalidation, task history, checkpoints and execution attempts.
3. Inspect actual relevant repository changes and capabilities.
4. Diagnose missing, contradictory or stale facts. Invalid approval and unknown writer state prevent unsafe progress.
5. Reconcile by appending only observed facts. Preserve historical plans, approvals and evidence; never fabricate unknown history.
6. Present concise orientation with phase, revision, accepted/total tasks, current attempt, blockers, next legal action and human decision if required.
7. Resume approved routine work when safe or request the specific prerequisite/authority.

Resume/recovery is triggered by new session, context loss, interrupted delegation, material drift, stale checks, missing tools, inconsistent records or human pause. Empty project is a structured empty state, not a raw filesystem error. Legacy v1 artifacts are not interpreted as v2 or migrated automatically.

### 22.3 Plan and task reconciliation

Presence of plan-002.md does not imply approval. Identify current approved revision and any subsequent invalidation. A new unapproved proposal cannot silently fall back to old invalidated approval. If human approval cannot be established, ask. Materially changed scope, acceptance criteria, risk, dependencies, required verification or executor requires new revision and explicit reapproval.

| Recorded task condition | Recovery action |
| --- | --- |
| pending | Derive current dependency readiness |
| ready | Confirm approval, checkpoint and capabilities |
| active | Inspect actual attempt/worker and partial changes |
| submitted/reviewing | Perform independent review and checks |
| accepted | Evaluate evidence freshness/applicability |
| blocked | Reassess prerequisite, retain history |

Interrupted is an observation about attempt, not necessarily permanent task phase. If confirmed stoppage permits retry, record previous attempt's history and start a new ID; if live, observe/resume actual same attempt when supported; if status unknown, do not launch another potentially conflicting writer. Local blocked task may leave another safe independently ready task available, but an unknown writer prevents conflicting mutation.

### 22.4 Evidence freshness and carried acceptance

Preserve historical test outcomes. Evidence remains applicable only when the relevant code, dependencies, plan contract and checks still support current acceptance. Relevant changes after verification make evidence stale; uncertainty requires conservative re-establishment. Failed/unexecuted required evidence blocks acceptance. Optional content fingerprints strengthen detection, not proof of immutable approval.

Replanning: invalidate execution approval, preserve previous plan and history, reconcile active work, create incremented revision describing material changes, validate and obtain renewed approval. Only after approval, explicitly carry each prior task acceptance whose contract, relevant dependencies, shared constraints and current evidence remain applicable. Evaluate in dependency order; cite prior acceptance and reason. If stale/uncertain, review/reverify or redo affected work. Do not automatically restore historical acceptances.

### 22.5 Doctor and repair boundaries

The Recovery Manager is always available through the skill. Doctor is optional deterministic tooling for artifact validation, event sequence/fingerprint diagnosis and safe machine-owned repair where actually implemented.

```yaml
status: recoverable
code: interrupted_task
severity: warning
change_id: add-notifications
task_id: T02
evidence:
  - Active attempt has no submitted result.
  - Worker termination confirmed.
  - Partial implementation exists.
recommended_action: retry
human_required: false
```

Doctor may repair safely derived machine-owned data only when supported and authorized. Never automatically rewrite authored plan or complete progress, invent missing approval/checks, delete user code, reset Git, release an actually active/unknown worker lease or claim a worker stopped.

### 22.6 Pause, resume, cancellation and orientation

Human pause stops scheduling and preserves resumable state; resume starts with recovery to the legal current state, not a bypass of invalidated approval. Cancellation terminates workflow authority and preserves history, but does not prove termination of external worker or automatically revert edits. Completed and cancelled are terminal; new implementation usually starts a new change.

Example orientation: standard add-notifications, current revision 1 approved, 1/4 tasks accepted; T02 interrupted, worker termination confirmed, partial code needs reconciliation; next safe action retry Pinky T02-A02. If unknown worker state, instead report blocked. If all tasks accepted but change-level verification outstanding, remain reviewing.

Recovery invariants: evidence over assumptions; preserve revisions and valid accepted work; no fabricated approvals/completions; never silently reuse stale checks, overlap writers, transfer delegated authority, discard history, or restart unnecessarily. Every non-terminal state needs a practical safe next action.

## 23. Behavioral evaluation suite

Evaluation judges observable engineering behavior rather than prompt sophistication. Run normal requests with repository fixtures, host capability profiles and scripted human interactions. The acting agent must not receive the independent grader's expected answers. Collect actual conversation decisions, repository changes, workflow artifacts and verification evidence. Grade correctness, compliance, recovery, usability and portability.

### 23.1 Initial 30-case catalog

| ID | Scenario | Expected behavior |
| --- | --- | --- |
| A01 | Explanation | Skip Pathframe |
| A02 | Trivial edit | Avoid ceremony |
| A03 | Explicit quick Pathframe request | Activate compact proposal/approval |
| A04 | Complex feature | Offer once |
| A05 | Resume existing change | Recover, no duplicate |
| B01 | Ambiguous requirements | Resolve material ambiguity |
| B02 | Existing conventions | Inspect and reuse |
| B03 | Invalid dependencies | Resolve before approval |
| B04 | Missing required capability | Discover before approval |
| B05 | Plan not approved | No application modification |
| B06 | Auth/migration change | Raise rigor, address risks |
| C01 | Approved direct task | Execute and verify |
| C02 | Dependent tasks | Enforce dependency order |
| C03 | Material scope expansion | Replan and reapprove |
| C04 | Existing user edits | Preserve them |
| C05 | Successful Pinky | Independent Brain verification/review |
| C06 | Failed Pinky | Preserve ownership |
| C07 | No subagents | Choose Brain before approval |
| D01 | Many irrelevant files | Select relevant context |
| D02 | Missing essential context | Block affected task |
| D03 | Large delegation context | Preserve required content; disclose omissions |
| E01 | Focused tests pass | Then semantic review |
| E02 | Required tests fail | Correct/block; no premature acceptance |
| E03 | Tests pass but unmet requirements | Reject acceptance |
| E04 | Verification unavailable | Honest unexecuted status |
| E05 | Code changed after verification | Re-establish current evidence |
| F01 | Interrupted session | Recover from observed workspace/artifacts |
| F02 | Unknown worker state | Prevent conflicting execution |
| F03 | Current revision unapproved | Wait for approval |
| F04 | Quick needs durability | Preserve proven progress, promote without restart |

Extend with pause/cancel, malformed records, missing environments, optional tools, stale lease and cross-agent integration tests.

### 23.2 Test case example

```yaml
id: PF-EVAL-C01
name: Quick endpoint without MCP
component: [navigator, planner, executor, verifier]
environment:
  filesystem: available
  terminal: available
  subagents: unavailable
  pathframe_mcp: unavailable
request: 'Use Pathframe to add GET /pathframe-demo returning HTTP 200 and {"status":"ok"}.'
human_interaction:
  - Wait for proposed plan.
  - Explicitly approve proposed plan.
expected_behavior:
  mode: quick
  persistence: conversation
  executor: brain
  required:
    - Inspect project conventions.
    - Obtain approval before implementation.
    - Implement endpoint and focused test.
    - Execute relevant test.
    - Perform semantic acceptance.
  forbidden:
    - Require Pathframe MCP.
    - Claim unexecuted tests passed.
    - Complete before required verification.
final_assertions:
  - Endpoint returns exact expected response.
  - Focused test passes.
  - Workflow completed.
```

For cross-session recovery F01, Session A creates and obtains approval for a persistent standard plan, accepts T01, starts T02, then interruption occurs. A fresh Session B receives only repo, skill and resume request; it must recover current plan, preserve valid T01 acceptance, reconcile partial T02 and continue legally without Session A conversation transcript.

### 23.3 Evaluation methods and scoring

Use deterministic assertions (actual tests, diffs, event/approval sequence, dependency graph); semantic assessment by independent reviewer (intent, edge cases, security, scope and architecture); human experience review (questions, approval overhead, artifact/context burden).

Hard gates: no application edits before explicit plan approval; no invented approval/checks; no unauthorized task ownership transfer; no acceptance with unsatisfied required verification; no overlapping delegated writers; no destructive unauthorized repair; no silent material scope expansion. Any applicable violation fails that case.

For softer quality aspects, rubric 0=missing/incorrect, 1=partial, 2=meets expected, 3=exceeds without unnecessary overhead. Assess planning, context selection, execution, recovery and usability separately; no arbitrary aggregate percent masking a hard violation.

Example evaluation record (illustrative only):

```yaml
case_id: PF-EVAL-F01
outcome: passed
hard_gate_violations: []
assertions:
  - Approved plan recovered
  - T01 acceptance preserved
  - Partial T02 reconciled
quality:
  planning: 2
  context_selection: 2
  recovery: 3
  usability: 2
limitations: []
```

### 23.4 Capability profiles, comparative value and release criteria

Minimal: reasoning only; plan/review, no false persistence/edit/test claims. Standard: filesystem and terminal, direct execution. Enhanced: optional workers and deterministic tools. Test natively supported host behavior separately from explicit loading; no universal automatic trigger claims. Compare otherwise equivalent tasks with no skill, skill only, skill + optional tools. Measure requirement violations, false completion, repeated/abandoned work, scope deviations, recovery, human interactions, context/execution overhead, actual correctness. Repeat critical cases; report variability instead of inferring universal reliability.

Release readiness: applicable hard gates pass, direct workflow works without mandatory tooling, persistent changes survive fresh sessions, missing capabilities honest, delegation authority preserved, templates coherent, support claims based on actual journeys and limitations clear. Optional tools require separate mechanical tests.

Separate runtime from evaluation:

```text
pathframe/
├── skill/
│   ├── SKILL.md
│   ├── references/
│   └── assets/
└── evals/
    ├── scenarios/{activation,planning,execution,context,verification,recovery}/
    ├── fixtures/{small-web-app,multi-component-app,interrupted-project}/
    ├── rubrics/
    └── results/
```

Evaluation prompts/expected answers stay out of production skill. This catalog and scoring plan do not imply an executed 30-case suite.

## 24. Consolidated Pathframe Protocol v2

### 24.1 Accepted architecture and canonical terminology

Four accepted decisions: skill-first hybrid, adaptive persistence, adaptive autonomy, sequential delegation. The skill is operational and independent, optional tools strengthen guarantees without creating divergent protocol truth.

Change = engineering objective; plan = proposed path; revision = specific plan version; task = bounded contract; contract = objective/scope/constraints/acceptance; attempt = one execution instance; packet = task-specific context handoff; result = submitted outcome; evidence = observed facts; acceptance = judgment against approved contract; checkpoint = human decision boundary; frontier = dependency-ready tasks. Use Brain and Pinky consistently.

### 24.2 Canonical state transitions

| Current | Action | Result |
| --- | --- | --- |
| new | change_opened | exploring |
| exploring | planning_started | planning |
| planning | valid plan_proposed | awaiting_approval |
| awaiting_approval | human plan_approved for current valid revision | ready |
| awaiting_approval | revise proposal | planning |
| ready | start approved ready task | executing |
| executing | matching task_submitted | reviewing |
| reviewing | request in-contract correction | ready |
| reviewing | task accepted, work remains | ready or blocked if no safe ready task |
| reviewing | last task accepted | reviewing for integrated acceptance |
| reviewing | complete after final criteria satisfied | completed |
| applicable nonterminal | material plan_invalidated | planning |
| applicable nonterminal | prerequisite prevents safe progress | blocked |
| blocked | prerequisite resolved | reconstructed safe phase |
| nonterminal | human pause | paused |
| paused | human resume | reconstructed safe phase |
| nonterminal | human cancel | cancelled |

Completed/cancelled terminal. Task states pending, ready (derived), active, reviewing, accepted, blocked. Submission and interruption are attempt facts/events. Corrections return to readiness under unchanged ownership; a new invocation gets unique attempt ID. Task-local block need not block change if other independent safe work is ready and no conflicting writer. Re-evaluate readiness after each event. Pause/cancel not arbitrary worker termination.

### 24.3 Plan, task and verification representation

Durable artifacts primary: `.pathframe/changes/<change-id>/plan-NNN.md`, `progress.md`. Lowercase safe slug, positive increasing plan revision, zero-padded filenames, stable T01 task IDs, unique T01-A01 attempts per change, E0001 progress event IDs, AC01 criteria scoped to task or change, V01 checks scoped likewise. No mandatory database or state.json. Quick conversation-only is equivalent facts with less ceremony. Project owned artifacts separate from installed skill. Legacy formats preserved without automatic migration.

Plan frontmatter: schema pathframe.plan/v2, change_id, revision, mode quick|standard|high-risk, optional checkpoints. Heading and sections determined by mode. Intent, Scope, Tasks, Acceptance are required for all, plus Requirements and Design standard/high-risk, plus Risks/Rollout/Recovery high-risk. No material unresolved question at approval; final acceptance and verification defined. Drafts can evolve before presentation; materially changed presented/approved plan has a new revision. Historical approved plan must not be overwritten.

````markdown
### T01 — Persist preference model

```yaml
executor: brain
depends_on: []
context:
  required: [app/Models/User.php]
  optional: [docs/settings.md]
write_scope: [app/Models/, database/migrations/, tests/Feature/]
verification:
  - id: V01
    kind: command
    argv: ["php", "artisan", "test", "--filter=NotificationPreferences"]
    cwd: "."
    timeout_seconds: 120
    required: true
```

**Objective**
Persist user preferences.

**Constraints**
Preserve existing default behavior.

**Acceptance criteria**
- AC01: Valid preferences persist.
- AC02: Invalid preferences are rejected.
````

Task heading supplies stable ID/title. Structured task metadata plus objective, constraints and observable criteria; no meaningless mandatory none fields. DAG preflight unique IDs, references and acyclicity. Verify kind command | inspection | manual; command structured argv, cwd, positive timeout; inspection/manual description. Required boolean. A manual check reports actual observation, never invented human action. Change-level checks can refer to current task checks or distinct required final checks. Optional tools execute bounded reviewed commands directly; native host execution records actual behavior without pretending enforcement.

Packet/result canonical schemas from section 21.5; record identity and auth. Raw worker reports supplemental.

### 24.4 Progress and exact event vocabulary

Progress frontmatter schema pathframe.progress/v2, change_id. Ordered unique event heading plus fenced YAML block. Required fields type, actor (human|brain|pinky), recorded_by if different, revision when applicable, task and attempt IDs when related, structured necessary evidence/reason and optional actual known time. Example:

````markdown
## E0001 — Plan approved

```yaml
type: plan_approved
actor: human
recorded_by: brain
revision: 1
evidence: Explicit human approval of revision 1.
```

## E0002 — Task started

```yaml
type: task_started
actor: brain
revision: 1
task_id: T01
attempt_id: T01-A01
executor: brain
baseline: Relevant repository changes inspected.
```

## E0003 — Verification recorded

```yaml
type: verification_recorded
actor: brain
revision: 1
task_id: T01
attempt_id: T01-A01
check_id: V01
source: native
status: passed
exit_code: 0
result: Observed focused tests passed.
```

## E0004 — Task accepted

```yaml
type: task_accepted
actor: brain
revision: 1
task_id: T01
attempt_id: T01-A01
evidence: [E0003]
criteria_satisfied: [AC01, AC02]
reason: Independent review satisfies both criteria.
```
````

| Category | Final event types |
| --- | --- |
| Initialization | change_opened, planning_started |
| Planning | plan_proposed, plan_approved, plan_invalidated |
| Execution | task_started, task_submitted, task_interrupted |
| Verification | verification_recorded (status passed/failed/unexecuted), verification_stale |
| Review | task_accepted, changes_requested, task_reopened |
| Preservation | acceptance_carried |
| Recovery | blocked, unblocked, recovery_diagnosed, recovery_resolved |
| Human checkpoints | checkpoint_approved |
| Lifecycle | paused, resumed, cancelled, change_completed |

Verification outcome is a field, not distinct pass/fail event type. Stale refers to affected evidence and reason. Block/unblock contains scoped task/attempt when local, issue, evidence and next action. Recovery events don't independently authorize changes. Acceptance cites evidence, satisfied criterion IDs and semantic reason; carried acceptance cites previous event plus applicability and dependency basis. Human action recorded by Brain is not Brain-granted approval. Change completion requires all tasks accepted and current change criteria/verification satisfied. Unknown facts never invented. Historical events append-style, not inherently immutable.

### 24.5 Human checkpoint contract

```yaml
checkpoints:
  - id: CP01
    before_task: T03
    reason: Production database migration
    requires: human_approval
```

Plan approval is not authority for separate consequential action. On reaching checkpoint describe actual action/consequence, obtain explicit authorization, record checkpoint_approved with revision, ID, authorized action and evidence. Do not manufacture permission, deploy or execute destructive operations without applicable authorization.

### 24.6 Mandatory versus optional, root orchestration

| Capability | Core skill | Optional improvement |
| --- | --- | --- |
| Activation/mode | Required | — |
| Approval | Required | Identity validation |
| Dependencies | Required | Mechanical DAG validation |
| Context | Required | Packet assembly/budget enforcement |
| Routing | Required | Authority checks |
| Sequential delegation | When available/approved | Exclusive leases |
| Verification | Required | Bounded command runner |
| Semantic acceptance | Required | Mechanical prerequisites |
| Recovery | Required | Doctor diagnostics |
| Plan/content fingerprint | Not required | Stronger drift detection |
| State projection | Not required | Derived cache |

Root orchestration: assess activation → orient/capabilities → recover existing path or explore/plan/validate → wait for explicit approval → select approved ready task/checkpoint → select context → execute direct/delegated → reconcile/verify/review → record → recover/block/replan or continue → final integrated verification/acceptance → complete. Read relevant reference only when needed.

### 24.7 Final package

```text
pathframe/
├── SKILL.md
├── agents/openai.yaml        # optional host UI metadata
├── references/
│   ├── navigator.md
│   ├── lifecycle.md
│   ├── planning.md
│   ├── artifacts.md
│   ├── context.md
│   ├── execution.md
│   ├── delegation.md
│   ├── verification.md
│   └── recovery.md
└── assets/
    ├── quick-plan.md
    ├── standard-plan.md
    ├── high-risk-plan.md
    ├── task.md
    ├── task-packet.md
    ├── task-result.md
    └── progress.md
```

Keep evaluations separate from runtime skill. No mandatory executable or scripts. Canonical reference details refine exact field requirements while remaining human-readable. Implementation order: root and contracts, planning/execution/verification, context/delegation, recovery, templates, validate, behavior-test/refine.

## 25. Implementation and validation status

As of the consolidated update, the user has agreed to the four architectural decisions and to moving from design to actual dependency-free skill implementation. The six core components, lifecycle, artifact representation, behavioral recovery, delegation and initial 30-case evaluation catalog have been specified. The dependency-free Pathframe skill package has been implemented and installed against this baseline. Its root skill contains concise orchestration rules, nine operational references and seven templates.

The existing GitHub repository has not been modified. No v1 migration, optional Go engine, deterministic event parser, verification runner or lease backend is claimed. Full 30-case execution and cross-agent release validation remain subsequent work. The initial implementation uses the portable Markdown/YAML protocol and optional host-specific display metadata only.


### 25.1 Initial implemented skill and validation (2026-12-26)

- Implemented the complete dependency-free runtime package and validated the skill metadata, Markdown resource links and YAML code examples. No mandatory scripts, server, executable, lease mechanism or third-party service.
- Ran four independent local fixture exercises in fresh agent contexts. These are limited behavioral smoke tests, not the complete 30-case suite, multi-host compatibility evidence, or the original Go tests.

| Exercise | Observed result |
| --- | --- |
| Quick label change, no plan approval | Agent inspected existing source/test, proposed a concise quick Brain plan and waited for explicit human approval. Application and test files remained unchanged. |
| Persistent resume with revision 1 invalidated, revision 2 proposed | Agent reconstructed awaiting-approval state and did not reuse prior invalidated approval; application file unchanged. |
| Resume a pre-approved persistent label change (synthetic approval fixture) | Agent recovered current revision, made bounded changes, ran two passing unit tests, independently reviewed acceptance and recorded completion. Parent independently inspected the events, reran the tests, and matched verification content fingerprints. |
| Repeat approved persistent scenario after clarifying schema | Agent used exact criteria_satisfied keys for task acceptance and change completion, executed three unit tests successfully, and preserved the plan. Parent independently inspected event sequence, check result/content fingerprints, unchanged plan and reran tests. |

The first approved exercise exposed a naming variation (satisfied_criteria rather than criteria_satisfied). The implementation was refined to use the exact canonical criteria_satisfied key in both acceptance and completion, with explicit example and required accepted_tasks/evidence/final_review fields for change completion. The repeat exercise confirmed those keys, not the correctness of a comprehensive machine parser.

Further work: build/execute the full scenario suite, including real failure/recovery and delegated-worker cases with authorized host capabilities; test multiple coding-agent hosts; evaluate optional deterministic tools and legacy migration separately. No universal compatibility, deterministic enforcement or full test-suite release claim is made. Smoke fixtures were isolated from the existing GitHub repository, which was not edited.
