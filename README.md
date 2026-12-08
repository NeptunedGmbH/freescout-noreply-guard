# FreeScout — Noreply Guard

Skips mailbox auto-replies and workflow mail to noreply addresses, to addresses turned off in the conversation menu or in **Settings → Auto-replies**, and to conversations whose subject matches a configured pattern.

A manual reply is still sent. FreeScout still creates the conversation.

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

## Per address

In a conversation, **More actions → Auto-reply off** blocks that sender. The same list is under **Manage → Settings → Auto-replies**, where addresses can be added and removed. **Auto-reply on** lifts the block.

## Subjects

The same settings page has a subject list. A pattern written with slashes is used as given. A pattern without slashes is compiled as a case-insensitive regular expression.

Until the list is edited, the module uses `/out[\s-]*of[\s-]*office/i`, which matches `Out of Office` and `Out-of-Office`. Removing every pattern leaves the list empty.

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
