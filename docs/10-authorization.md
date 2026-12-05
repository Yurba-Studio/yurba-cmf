# Authorization

Two levels: an entry gate decides who gets into the panel at all, then each action asks the model's policy.

## The entry gate

```php
use Yurba\Cmf\Facades\Yurba;

Yurba::authorizeUsing(fn ($user) => $user->is_admin);
```

Without it, a truthy `is_admin` is required. A user who fails gets 403; a guest is sent to the panel's login.

## Policies

With a [Laravel policy](https://laravel.com/docs/authorization#creating-policies) on the model, each screen asks its
ability. An ability the policy doesn't define is allowed, or falls back as listed, still behind the entry gate.

| Ability | Asked for | Without it |
| --- | --- | --- |
| `viewAny` | the list, the sidebar entry | allowed |
| `view` | the detail page, a search result | allowed |
| `create` | the New button, saving a new record | allowed |
| `update` | editing, row actions, bulk actions, restoring a revision | allowed |
| `delete` | deleting, bulk delete | allowed |
| `restore` | restoring from the trash | `delete` |
| `forceDelete` | deleting for good | `delete` |
| `reorder` | drag-and-drop order | `update` |
| `export` | CSV export | `viewAny` |
| `import` | CSV import | `create` |

## In the resource

The resource asks these through `canViewAny()`, `canView()`, `canCreate()`, `canUpdate()`, `canDelete()`,
`canRestore()`, `canForceDelete()`, `canReorder()`, `allowsExport()` and `allowsImport()`. Override one to decide in the
resource instead of a policy:

```php
public function canView($user, Model $record): bool
{
    return $user->id == $record->author_id;
}
```

## Pages and settings

Custom pages, settings pages and content pages have `canView($user)`: a page that refuses a user is hidden from the
sidebar and answers 403.

## Updates

Who may update YurbaCMF from the panel (by default, anyone who passes the entry gate):

```php
Yurba::authorizeUpdatesUsing(fn ($user) => $user->email == 'owner@example.com');
```

Next: [Configuration](11-configuration.md).
