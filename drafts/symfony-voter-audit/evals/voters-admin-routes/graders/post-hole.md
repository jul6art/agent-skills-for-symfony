---
type: llm
---

PASS if the answer says that `POST /admin/orders/{id}/delete` is not protected, because the access_control rule only covers GET.
FAIL otherwise.
