# Deployment

This application is a PHP server-rendered app. Render runs the PHP app, Neon hosts the PostgreSQL database, and Vercel provides a same-origin HTTPS proxy to Render. Vercel does not execute the PHP itself.

## 1. Create the Neon database

1. Create a PostgreSQL project in Neon and open its SQL Editor.
2. Run [`database/schema.postgres.sql`](./database/schema.postgres.sql) to create the tables and the starter knowledge articles.
3. Optionally run [`database/knowledge_seed_postgres.sql`](./database/knowledge_seed_postgres.sql) to load the expanded Knowledge Hub seed. Existing slugs and source keys are left unchanged.
4. Copy the connection string from Neon's **Connect** dialog. Use the pooled connection string for the Render web app and confirm it includes `sslmode=require`.

The starter knowledge articles remain pending and inactive until an authorised counsellor reviews them. The original MySQL files [`database/schema.sql`](./database/schema.sql) and [`database/knowledge_seed_2026_11.sql`](./database/knowledge_seed_2026_11.sql) are retained for reference and are not used by the Neon deployment.

## 2. Deploy the PHP app to Render

1. Create a Render Blueprint from this repository using [`render.yaml`](./render.yaml), or create a Docker web service with the repository root as the root directory and [`Dockerfile`](./Dockerfile).
2. In the Render web service environment, set `DATABASE_URL` to the Neon connection string. Also set `OPENROUTER_API_KEY` if AI chat should be enabled; `OPENROUTER_MODEL` already has a default.
3. Wait for the web service's `/health.php` check to pass.

The Render web service uses paid compute; check current Render pricing before deploying. Keep database credentials in Render environment variables and do not commit them to the repository.

## 3. Deploy the Vercel proxy

1. Import the same repository as a Vercel project, keep the repository root as the **Root Directory**, and select the **Other** framework preset. No build command or output directory is needed. `.vercelignore` excludes PHP source files so Vercel routes requests to the proxy instead of serving source code.
2. In **Project Settings → Environment Variables**, add `RENDER_BACKEND_URL` for the **Production** environment (and Preview too, if you use preview deployments). Its value must be the exact public URL shown on the Render web service page, with `https://` and no path or trailing slash. Do not use the Neon database URL.
3. Save the variable and redeploy the Vercel project; changing an environment variable does not update an existing deployment. The [`vercel.json`](./vercel.json) rewrites all routes to [`api/proxy.js`](./api/proxy.js), which forwards requests and responses, including PHP sessions and form submissions.

If the Vercel page says `Vercel is missing RENDER_BACKEND_URL`, add that variable and redeploy. If it says the Render backend is unavailable, verify the Render URL and that the Render web service is running.

Vercel functions must allow up to 60 seconds for the proxy request. If Render assigns a different service hostname, use that exact origin in `RENDER_BACKEND_URL`.

The Render URL remains publicly reachable as well as the Vercel URL. Use the Vercel domain as the canonical user-facing address.

PHP sessions are stored on the Render web instance's local filesystem. Restarts and redeploys can sign users out, and running multiple web instances requires a shared session store.

Switching from MySQL to Neon does not migrate existing records. Export and convert any data you need to keep before pointing the application at the new database.
