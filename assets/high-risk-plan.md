---
schema: pathframe.plan/v2
change_id: "<change-id>"
revision: 1
mode: high-risk
checkpoints:
  - id: CP01
    before_task: T01
    reason: "<consequential decision or operation>"
    requires: human_approval
---

# <Title>

## Intent
<Goal and why>

## Requirements
- <Behavior and constraints>

## Design
<Options, existing patterns, justified approach and trade-offs>

## Scope
- In scope: <bounded work>
- Out of scope: <non-goals>

## Risks
- <Risk, impact, safeguard and evidence>

## Rollout
<Safe sequence; distinguish plan approval from operation authorization, define checkpoints and failure conditions>

## Recovery
<Rollback/containment/resume strategy, limitations, evidence and decisions>

## Tasks
<Insert completed task.md contract(s) in dependency-aware order; align checkpoints with actual tasks>

## Acceptance
- AC01: <observable complete-change outcome>
- Final verification: <required relevant regression, integration, risk/failure and recovery checks>

## Assumptions
<Material assumptions resolved, remaining nonblocking assumptions if any>
