# Security policy

- Never commit `.env`, Telegram bot tokens, session files, database files, or logs.
- Keep production tokens in the server environment only and rotate any token that was exposed.
- Give the bot only the Telegram administrator permissions required for its enabled features.
- Back up the SQLite database before upgrades or migrations.
- Report security issues privately to the repository maintainer; do not publish live credentials in issues.
