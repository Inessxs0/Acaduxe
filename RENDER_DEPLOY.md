# Deploy Acaduxe on Render

This repository now includes a `render.yaml` Blueprint and a Docker-based production setup for Render.

## What this creates

- One free Render web service for Laravel
- One free Render PostgreSQL database

## Before you deploy

You need one secret value that should stay out of Git:

```bash
php artisan key:generate --show
```

Copy the generated value. You will paste it into Render as `APP_KEY`.

## Deploy steps

1. Open Render and choose `New +` -> `Blueprint`.
2. Connect your GitHub account and select the `Inessxs0/Acaduxe` repository.
3. Render will detect `render.yaml` and propose:
   - web service: `acaduxe`
   - database: `acaduxe-db`
4. When Render asks for secrets, fill in:
   - `APP_KEY`: the output of `php artisan key:generate --show`
   - `APP_URL`: leave blank until the first deploy finishes, then update it to your Render URL
5. Confirm the deploy.

## After the first deploy

1. Open the web service in Render.
2. Copy the generated public URL, which looks like:
   - `https://acaduxe.onrender.com`
3. In the service environment variables, update `APP_URL` with that exact URL.
4. Trigger a manual redeploy.

## Important free-plan limits

- The free web service sleeps after 15 minutes without traffic.
- The free PostgreSQL database expires after 30 days unless upgraded.
- Local files are ephemeral, so uploaded files should not be treated as permanent storage.

## Sources

- Render web services: https://render.com/docs/web-services
- Render Docker deployments: https://render.com/docs/docker
- Render Blueprint spec: https://render.com/docs/blueprint-spec
- Render free instances: https://render.com/docs/free
- Render Postgres: https://render.com/docs/databases
