---
title: Production
---

# Production
Adresse publique (HTTPS): <https://bookino.onrender.com>

Le déploiement continu est décrit dans `render.yaml` (Blueprint Render) et `Dockerfile.prod`: l'image compile l'interface React, installe les dépendances, puis applique les migrations `php artisan migrate --force` et lance Apache.
Render attend les contrôles GitHub Actions du commit et vérifie `/up`.
