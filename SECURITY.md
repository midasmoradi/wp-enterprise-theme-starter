# Security Policy

## Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 1.0.x   | :white_check_mark: |

## Reporting a Vulnerability

If you discover a security vulnerability, please **do not** open a public issue.

Instead, report it privately by emailing the maintainer. Include:

- A description of the vulnerability
- Steps to reproduce
- Potential impact
- Suggested fix (if any)

We aim to respond within 48 hours and will coordinate a fix and disclosure timeline.

## Security Practices in This Theme

- WordPress nonces on all AJAX and form submissions
- Input sanitization and output escaping throughout
- Capability checks on admin pages and meta box saves
- HTTP security headers on front-end responses
- Restricted unauthenticated access to core REST API (`wp/v2`)
