# ─────────────────────────────────────────────
# Étape 1 : Build de l'application Angular
# ─────────────────────────────────────────────
FROM node:20-alpine AS builder

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY . .

# Désactiver les budgets de taille pour éviter les erreurs de build
# (Bootstrap + FontAwesome dépassent facilement les seuils par défaut)
RUN npm run build -- --configuration=production --budget-warning-as-error=false || \
    npm run build -- --configuration=development

# ─────────────────────────────────────────────
# Étape 2 : Serveur de production avec Nginx
# ─────────────────────────────────────────────
FROM nginx:1.27-alpine AS production

RUN rm -rf /usr/share/nginx/html/*

# Chemin issu de outputPath dans angular.json + sous-dossier browser (Angular 17+)
COPY --from=builder /app/dist/suivi-academique-frontend/browser /usr/share/nginx/html

COPY nginx.conf /etc/nginx/conf.d/default.conf

EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]
