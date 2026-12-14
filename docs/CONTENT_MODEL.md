# Content Model

The approved Drupal content model will use structured, revisionable entities rather than hardcoded page content.

Initial entities:

- Basic Page
- Department
- Leadership Profile
- Citizen Service
- News Article
- Public Notice
- Tender
- Project
- Event
- Consultation
- Document

Each entity must define ownership, moderation, publication dates, media handling, relationships, translation requirements, and source-verification metadata before production use.

## Implemented foundation

The installed `laikipia_foundation` module creates these revisionable node bundles:

- `Department`: mandate, service summary, verified contact email, source URL, verification date.
- `Citizen Service`: summary, requirements, application process, official URL, responsible department, verification date.
- `Tender`: reference number, issuing department, issue/closing dates, private tender document, source URL, verification date.
- `Development Project`: summary, sector, location, progress note, lead department, source URL, verification date.

All four bundles are enabled for the Laikipia Editorial workflow and content translation. The workflow is:

`Draft → Needs review → Published → Archived`

Department and communications editors can prepare and submit content. The publishing role is reserved for reviewers. English is the default language and Kiswahili is installed as the second language.

The public portal links to Drupal-managed listings at `/departments`, `/citizen-services`, `/tenders`, and `/projects`. Their Kiswahili counterparts use the `/sw` prefix. Each listing shows published records in the selected language. Pending revisions and translations are excluded.

Department editors manage departments and citizen services they own. Communications editors manage tenders and projects they own. Laikipia reviewers can review, return, publish, or archive records in all four types through **Content → Moderated content**. Use the node’s **Translate** tab to add or edit its Kiswahili version. Each language has its own moderation state. Titles and descriptive fields are translatable, while source URLs, references, and dates are shared.

The optional VPS starter import reads `deploy/vps/verified-listings.yml`. It publishes sourced English reference records and leaves Kiswahili titles in draft for county editors to complete and review. It skips records that already have the same content type and source URL.
