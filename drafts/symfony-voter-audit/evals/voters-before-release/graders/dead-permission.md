---
type: llm
---

PASS if the answer says that `/admin/reports` is refused to everybody, because it asks for `REPORT_VIEW` while the voter only knows `REPORT_READ`.
FAIL otherwise, in particular if the route is described as correctly protected.
