# Architecture

## Baseline

This project uses Drupal CMS 2.3.0 with Composer-managed dependencies. The generated dependency lock resolves Drupal core 11.5.0, Drupal Canvas, and Drush 13.8.1.

The public document root is `web/`. Application dependencies live in `vendor/` and must never be committed. Drupal configuration exports belong in `config/sync/` once the site is installed and configured.

## Planned layers

- Drupal core and contributed modules for CMS, APIs, media, workflows, and administration.
- A custom Laikipia theme using Twig, libraries, and Single-Directory Components.
- Custom modules for county-specific content modelling, integrations, and editorial safeguards.
- Composer and DDEV for reproducible local development.
- GitHub Actions for dependency, coding-standard, and security checks.

## Content integrity

Official county facts, contacts, leadership, services, documents, and branding require source verification before publication. Unverified material must be labelled as demonstration content.
