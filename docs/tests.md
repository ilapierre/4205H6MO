---
title: Tests
---

# Tests
```bash
docker compose exec app php artisan test
```
Les tests Laravel utilisent SQLite en mémoire. Ils couvrent les réussites et les refus des fonctions principales: votes, commentaires, page React, divulgations, etc...

Le CI (`.github/workflows/ci.yml`) compile l'interface React, construit l'image Docker, puis exécute les tests `Unit` et `Feature`.
