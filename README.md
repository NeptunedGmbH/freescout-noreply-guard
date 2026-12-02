# FreeScout — Noreply Guard

Skips the mailbox auto-reply when the customer address is a noreply address.

FreeScout still creates the conversation. It does not send the automatic acknowledgement to addresses that cannot receive a reply. Workflow actions that email the customer are unchanged; exclude those addresses with a customer-email condition on the workflow.

An address matches when it contains any of these, case-insensitive:

| Pattern | Examples |
|---|---|
| `noreply` | `noreply@…`, `chat-noreply@…` |
| `no-reply` | `no-reply@…` |
| `no_reply` | `no_reply@…` |
| `donotreply` | `donotreply@…` |
| `do-not-reply` | `do-not-reply@…` |
| `do_not_reply` | `do_not_reply@…` |

`no-reply` is not a substring of `noreply`, so both forms are listed.

## Requirements

- FreeScout (recent 1.8.x)
- PHP ≥ 7.4

## Installation

Copy this repository into `Modules/NoreplyGuard` and activate **Noreply Guard** under **Manage → Modules**.

```bash
docker cp ./NoreplyGuard freescout-app:/data/Modules/NoreplyGuard
docker exec freescout-app chown -R nginx:www-data /data/Modules/NoreplyGuard
docker exec -u nginx -w /www/html freescout-app php artisan module:enable "Noreply Guard"
docker exec -u nginx -w /www/html freescout-app php artisan freescout:clear-cache
```

## Health check

```bash
php artisan noreplyguard:health --json
```

Exit 0 means the module files, classes, and version match. The command does not write anything.
