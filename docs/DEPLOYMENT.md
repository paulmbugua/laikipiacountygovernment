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
