# Deployment

## Local prerequisites

- Docker Desktop
- DDEV
- PHP compatible with the locked Drupal release (PHP 8.3 or 8.4 is the supported baseline for Drupal 11.5)
- Composer 2
- Git

## Standard workflow

```text
ddev start
ddev composer install
ddev drush site:install
ddev drush config:import
ddev drush cache:rebuild
```

The exact site-install profile, database credentials, and deployment secrets must be supplied through environment configuration. Do not place them in this repository.

## Production VPS deployment

Production uses the Ubuntu VPS already used for the other services, with Docker
and a dedicated Cloudflare Tunnel. The Drupal container is not exposed directly
to the public internet; Cloudflare forwards both public hostnames to the
internal `web:80` service.

The production files are in `deploy/vps/`:

- `Dockerfile` builds the Composer-managed Drupal application.
- `compose.yaml` runs Drupal, MariaDB, and the dedicated tunnel connector.
- `.env.example` documents required secrets without containing live values.
- `settings.php` reads the database URL and hash salt from the environment.

### First deployment

Copy the repository to `/opt/apps/laikipiacountygovernment`, then create
`deploy/vps/.env` from `.env.example` with generated values. Do not commit that
file.

Create a dedicated Cloudflare Tunnel with these public hostnames, both pointing
to `http://web:80`:

- `laikipiacountygovernment.co.ke`
- `admin.laikipiacountygovernment.co.ke`

After the tunnel token is stored in `.env`, run:

```bash
cd /opt/apps/laikipiacountygovernment/deploy/vps
docker compose up -d --build
docker compose exec web vendor/bin/drush status
```

Install Drupal only after confirming the database is healthy and both tunnel
routes resolve. Keep database and uploaded-file volumes on the VPS and schedule
encrypted off-server backups before public launch.

### Operational checks

```bash
docker compose ps
docker compose logs --tail=100 web
docker compose logs --tail=100 cloudflared
docker compose exec web vendor/bin/drush cron
docker compose exec web vendor/bin/drush cache:rebuild
```

Never run Docker-wide pruning on this VPS. Cleanup must be limited to
reclaimable build cache and images unused by any active container.
