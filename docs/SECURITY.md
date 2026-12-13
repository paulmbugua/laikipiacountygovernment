# Security

- Never commit credentials, private keys, database dumps, or production files.
- Keep Composer lockfiles under version control and review security advisories before updates.
- Store environment-specific secrets outside Git and inject them through the runtime environment.
- Restrict administrative access with least privilege, MFA where available, and audited roles.
- Use Drupal trusted-host configuration, secure cookies, HTTPS, file validation, and private files for sensitive documents.
- Review contributed modules and custom code before enabling them in production.
