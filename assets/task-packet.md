```yaml
schema: pathframe.task-packet/v2
change_id: "<change-id>"
plan_revision: 1
task_id: T01
attempt_id: T01-A01
executor: pinky
objective: "<approved objective>"
depends_on: []
context:
  required: []
  optional: []
write_scope: []
constraints: []
acceptance:
  - id: AC01
    description: "<approved observable criterion>"
verification:
  - id: V01
    kind: command
    argv: ["<actual-command>"]
    cwd: "."
    timeout_seconds: 120
    required: true
authority:
  may_modify_code: true
  may_modify_plan: false
  may_accept_task: false
```

Read the required context and follow the approved task contract within scope. Report actual outcome, observed checks, changed files, deviations and blockers using task-result.md. Do not change plan/progress or accept your own work.
