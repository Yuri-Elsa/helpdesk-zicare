# Zi.Care Help Desk (MVP)

Stack: Chatwoot (self-hosted, Docker) + Vue.js v2 (CSR) + PHP + PostgreSQL

## Struktur
- `frontend/` — Vue.js v2 app
- `backend/` — PHP API

## Setup Cepat

### Backend
```
cd backend
composer install
cp .env.example .env
# isi DB_* dan CHATWOOT_HMAC_SECRET di .env
php -S localhost:8000 -t public
```

### Frontend
```
cd frontend
npm install
cp .env.example .env
# isi VUE_APP_API_BASE_URL, VUE_APP_CHATWOOT_BASE_URL, VUE_APP_CHATWOOT_WEBSITE_TOKEN
npm run serve
```

## Catatan Penting
- HMAC secret untuk Identity Validation didapat dari Chatwoot → Inbox Settings → Configuration.
- Master data Role & Rumah Sakit dibuat dari nol — lihat `backend/database/migrations/`.
