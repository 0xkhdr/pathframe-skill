# Navigator

## Activate deliberately

- Must use: explicit request to use Pathframe, or a request actually continuing a selected active Pathframe change. An unrelated question in a repo with an active change is not automatically a continuation.
- Offer once: substantial dependent steps, need for agreement/persistence, ambiguity, meaningful risk. Briefly explain why and wait for the user's choice. Declining does not prohibit ordinary coding.
- Skip: explanations, read-only review, brainstorming, trivial isolated changes, non-development work or explicit direct execution outside Pathframe. An explicit Pathframe request or continuation overrides ordinary exclusions. Follow a clear user's instruction to switch out of Pathframe, honestly noting incomplete state rather than pretending it completed.
- Never scan unrelated repositories or demand a project-wide Pathframe install for a quick request.

## Orientation

Locate the actual project root from the workspace and applicable project instructions. Inspect `.pathframe/changes/` only within it and available conversation context. Missing directories mean no persistent changes. Select the named change or the one unambiguously continuing the request; ask a focused question if more than one fits. Terminal changes are historical, not active. Do not reinterpret v1 `change.yaml`, `history.jsonl` or engine-managed files as v2 or migrate them silently. Preserve such state and ask if migration or a separate new change is needed.

Report phase, plan revision/approval, accepted/total tasks, current attempt, blocker(s), next legal action and whether human action is required; omit irrelevant items, explicitly mark unknowns. On persistent resume use Recovery before writing.

## Choose rigor and persistence

| Mode | When | Requirements | Default persistence |
| --- | --- | --- | --- |
| quick | Small understood reversible bounded change | Intent, scope, task(s), observable acceptance, focused verification | conversation |
| standard | Multi-component feature/refactor/integration, dependent work or consequential agreement | Quick plus requirements, design and appropriate regression/integration checks | workspace |
| high-risk | Consequential architecture, security/auth, data migration/destructive or operational impact, uncertain reversibility | Standard plus risks, rollout, recovery, specific human checkpoints and stronger verification | workspace |

Classify using uncertainty, consequences, reversibility, dependencies and verification difficulty, not a file-count heuristic. Escalate rigor if newly discovered risks require it; never silently lower approved rigor. User may request persistence for quick work. Promote quick when interruption/continuation, coordination, decisions or raised rigor make durability necessary. Keep proven current approval and evidence on promotion only if reliably established; otherwise ask/reverify. Standard/high-risk planning may be done without filesystem access; do not begin normal persistent execution until required durable records are available.

## Capability preflight

Determine actual repository read/write access, terminal/test access, ability to persist records, permission to launch/use native workers and return results, and applicable review/operation permissions. Do not invent tools, assume SSH access, infer isolation or assume a host's hooks/worker cancellation are available. Missing optional Pathframe tooling alone is not a blocker. Missing required capability is: adjust proposed task/verification/executor before approval or report the missing prerequisite. If a capability is lost after approval, recover; material changes need reapproval.
