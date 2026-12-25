### T01 — <Task title>

```yaml
executor: brain
depends_on: []
context:
  required: []
  optional: []
write_scope: []
verification:
  - id: V01
    kind: command
    argv: ["<actual-command>", "<actual-argument>"]
    cwd: "."
    timeout_seconds: 120
    required: true
```

**Objective**
<Identifiable engineering outcome>

**Constraints**
<Applicable boundaries and requirements>

**Acceptance criteria**
- AC01: <Observable success>
