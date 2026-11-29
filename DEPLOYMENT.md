# Deployment

This application is a PHP server-rendered app. Render runs the PHP app and its MySQL database. Vercel provides a same-origin HTTPS proxy to Render; it does not execute the PHP itself.

## 1. Deploy the app and MySQL to Render

1. Create a Render Blueprint from this repository using [`render.yaml`](./render.yaml). It creates a PHP web service and a private MySQL 8.4 service with a 10 GB persistent disk.
2. Render generates strong passwords for the MySQL app account and root account, and shares the app password with the PHP service through a private service reference.
3. Set `OPENROUTER_API_KEY` in the web service if AI chat should be enabled. `OPENROUTER_MODEL` already has a default.
4. Wait for the web service's `/health.php` check to pass.

On the first start with an empty database disk, the MySQL image initializes the database and imports [`database/schema.sql`](./database/schema.sql) and [`database/knowledge_seed_2026_11.sql`](./database/knowledge_seed_2026_11.sql). The seed articles remain pending and inactive until an authorised counsellor reviews them. Initialization scripts do not run again after the database has been initialized.

Render does not provide managed MySQL. This Blueprint runs a self-managed MySQL container, so you are responsible for database backups, upgrades, and recovery. The web service and persistent disk use paid Render plans; check current Render pricing before deploying. Do not remove the MySQL service or its disk unless you have a verified backup.

## 2. Deploy the Vercel proxy

1. Import the same repository as a Vercel project, keep the repository root as the **Root Directory**, and select the **Other** framework preset. No build command or output directory is needed. `.vercelignore` excludes PHP source files so Vercel routes requests to the proxy instead of serving source code.
2. Add the environment variable `RENDER_BACKEND_URL` with the Render web service's origin, for example `https://ryzop-care.onrender.com` (no path or trailing slash).
3. Deploy. The [`vercel.json`](./vercel.json) rewrites all routes to [`api/proxy.js`](./api/proxy.js), which forwards requests and responses, including PHP sessions and form submissions.

Vercel functions must allow up to 60 seconds for the proxy request. If Render assigns a different service hostname, use that exact origin in `RENDER_BACKEND_URL`.

The Render URL remains publicly reachable as well as the Vercel URL. Use the Vercel domain as the canonical user-facing address.

PHP sessions are stored on the Render web instance's local filesystem. Restarts and redeploys can sign users out, and running multiple web instances requires a shared session store.
