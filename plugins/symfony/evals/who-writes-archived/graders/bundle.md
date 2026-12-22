---
type: llm
---

PASS if the answer says that the retention bundle in `vendor/acme` sets the archived flag, through the `#[Retained]` attribute on `Order`.
FAIL if this writer is missing, or if the attribute is mentioned without saying that it leads to a write.
