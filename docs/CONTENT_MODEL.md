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

The primary menu is seeded with Home, About Laikipia, County Government, Departments, Citizen Services, Tenders, Development Projects, Resources, and Contact Us. Destination pages and views will be built as the next feature layer.
