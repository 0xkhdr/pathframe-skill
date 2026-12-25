# Lifecycle and authority

## Change phase transitions

| Current | Transition/action | Destination |
| --- | --- | --- |
| new | change_opened | exploring |
| exploring | planning_started | planning |
| planning | valid plan_proposed | awaiting_approval |
| awaiting_approval | human plan_approved for current valid revision | ready (or reviewing if all acceptances carried) |
| awaiting_approval | revise or invalidate proposal | planning |
| ready | task_started for a ready task | executing |
| executing | matching task_submitted | reviewing |
| reviewing | changes_requested (same authority; correction ready) | ready |
| reviewing | task_accepted, more work | ready or blocked if no safe ready task |
| reviewing | last task accepted | reviewing for change-level verification |
| reviewing | change_completed after final acceptance | completed |
| any applicable non-terminal | material plan_invalidated/replan | planning (no execution under old approval) |
| non-terminal | missing prerequisite preventing safe progress | blocked |
| blocked | unblocked/resolved | reconstructed safe phase |
| non-terminal | human paused | paused |
| paused | human resumed | reconstructed safe phase |
| non-terminal | human cancelled | cancelled |

Completed and cancelled are terminal. New work normally starts a new change. Human pause/cancel stops scheduling; it does not prove a worker stopped. Preserve prior state and reconcile before resuming another writer. If a replan, scope issue or checkpoint is pending, neither resume nor recovery bypasses approval. During a deliberate pause, keep pause until human requests resume, even if a blocker resolves.

## Task states and frontier

- pending: approved work not dependency-ready or a contract awaiting approval.
- ready: derive from current valid plan approval, all dependencies accepted/applicable, task neither active/submitted/accepted nor blocked, and no applicable authority or checkpoint blocker. Distinguish dependency readiness from permission to start.
- active: a started attempt; preserve ownership until its state is resolved.
- reviewing: matching submitted result awaits verification and acceptance.
- accepted: current/relevant acceptance event with all required applicable evidence.
- blocked: named prerequisite, uncertainty or failed/interrupted attempt prevents safe progress.

Record a block with the task/attempt if local; if another ready task can safely progress and no potentially conflicting writer exists, change-level state need not be blocked. Otherwise block change. Resolve the blocker before retry, retaining attempt history. A correction requested on a submitted task returns it to eligibility under the same executor; a genuinely new attempt gets the next unique ID. A confirmed continuation of the *same* live attempt uses its original ID. Don't turn an interrupted/unknown worker into a new ready writer just by deriving dependencies. Select one eligible task in stable plan order; dependency waves do not authorize parallel mutation.

## Actors

Human owns explicit plan approval, checkpoint decisions, pause/resume/cancel and changes to approved implementation authority. Brain proposes/revises, coordinates, executes Brain tasks, verifies and accepts (human may participate in review); Pinky executes only the delegated task, reports results and suggestions, never authorizes a change or accepts itself. The human's ability to edit their own repository is not limited by Pathframe. Honor separate human-owned work reservations, project instructions and host tool permissions.

## Invalid requests

Return current phase, revision/task, why the requested action is not legal, and one or more legal next actions. Risk or material scope/contract change: invalidate execution approval, retain historical plan, reconcile any still-running attempt without launching conflicting work, draft and validate new revision. A new unapproved proposal cannot fall back to old invalidated approval. Carry valid prior acceptances only after renewed approval (Artifacts and Recovery). No routine extra approval after each accepted task unless checkpoint/authority requires it.
