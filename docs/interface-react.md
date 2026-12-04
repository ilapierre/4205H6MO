---
title: Interface React
---

# Interface React
La page du classement est servie sous `/app/classement`. L'application redirige correctement vers le SPA et il lit ses données de `GET /api/classement`.

Compiler les ressources:
```bash
docker compose run --rm --user "$(id -u):$(id -g)" node npm run build
docker compose run --rm --service-ports --user "$(id -u):$(id -g)" node npm run dev -- --host 0.0.0.0
```
