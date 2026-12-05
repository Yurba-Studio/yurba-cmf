# Revisions

Turn on version history in the resource:

```php
public function hasRevisions(): bool
{
    return true;
}

public function revisionsLimit(): int
{
    return 50;
}
```

Every save stores a snapshot of the record in `yurba_revisions`. The record's page lists the snapshots with what
changed in each and restores any of them; the edit form can load an older one to look at before saving. Snapshots
beyond the limit (25 by default) are deleted.

## Secrets

Passwords, remember tokens and `Text` fields of the `password` type are never stored, and a restore leaves them as
they are. Add your own:

```php
public function revisionExcept(): array
{
    return [...parent::revisionExcept(), 'api_token'];
}
```

Other attributes, `$hidden` ones included, are kept, so a restore brings the whole record back.

Next: [Scheduled publishing](02-scheduled-publishing.md).
