---
tags: [symfony-who-writes, positive]
max_turns: 40
timeout_seconds: 900
allowed_tools: [Read, Glob, Grep, Bash, Write, Edit, Skill]
---

I think nothing sets `Order::$archived` to true any more: `setArchived()` is never called. Can I drop the field? Do not change any code.
