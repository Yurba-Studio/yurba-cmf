# The resource class

A resource is a class in `App\Admin` that extends `Yurba\Cmf\Resources\Resource`. It names a model and lists its
fields; each field is a column in the list, a control in the form and a row on the detail page.

```php
namespace App\Admin;

use App\Models\Post;
use Yurba\Cmf\Fields\Date;
use Yurba\Cmf\Fields\Editor;
use Yurba\Cmf\Fields\Select;
use Yurba\Cmf\Fields\Slug;
use Yurba\Cmf\Fields\Text;
use Yurba\Cmf\Resources\Resource;

class PostResource extends Resource
{
    public static string $model = Post::class;

    public function fields(): array
    {
        return [
            Text::make('title')->searchable()->sortable()->rules('required|string|max:255'),
            Slug::make('slug')->baseUrl(url('/blog')),
            Select::make('status')->options(['draft' => 'Draft', 'publish' => 'Published']),
            Date::make('published_at')->onlyOnForm(),
            Editor::make('body')->onlyOnForm(),
        ];
    }
}
```

## Registering

List it under `resources` in `config/yurba.php`:

```php
'resources' => [
    App\Admin\PostResource::class,
],
```

Or generate it from the table: each column becomes a fitting field, and `--register` adds it to the config.

```bash
php artisan yurba:resource Post --from-schema --register
```

## What it can override

Every member has a default; override only what you need.

| Member | Default | |
| --- | --- | --- |
| `static $model` | | the model class (required) |
| `fields()` | | the fields (required) |
| `label()`, `pluralLabel()` | from the class name | the name in the sidebar and headings |
| `uriKey()` | plural kebab-case | the URL segment, such as `blog-posts` |
| `icon()` | `null` | the sidebar icon, as HTML |
| `title($record)` | `title`, `name`, `email`, then `#id` | the heading of one record |
| `perPage()` | `per_page` from the config | rows per page |
| `query()` | `Model::query()` | the base query |
| `indexQuery($request)` | search, filters, sort | the list query: add eager loading or scopes here |
| `defaultSort()` | newest first | `[column, 'asc'\|'desc']` |
| `filters()` | `[]` | the filter bar: see [Lists](03-lists.md) |
| `reorderable()` | `null` | an integer column for drag-and-drop order |
| `globallySearchable()` | `true` | include the resource in the panel search |
| `rowActions()`, `bulkActions()` | `[]` | your own actions: see [Actions](04-actions.md) |
| `canExport()`, `canImport()` | `true`, `false` | CSV export and import |
| `hasRevisions()`, `revisionsLimit()`, `revisionExcept()` | off, 25, secrets | see [Revisions](../05-publishing/01-revisions.md) |
| `publishing()`, `previewRoute()` | `null` | see [Scheduled publishing](../05-publishing/02-scheduled-publishing.md) |
| `canViewAny()`, `canView()`, `canCreate()`... | the policy, or allowed | see [Authorization](../10-authorization.md) |

```php
class PostResource extends Resource
{
    public static string $model = Post::class;

    public function label(): string
    {
        return 'Article';
    }

    public function icon(): ?string
    {
        return '<span class="material-symbols-rounded">article</span>';
    }

    // the author in one query, not one per row
    public function indexQuery(Request $request): Builder
    {
        return parent::indexQuery($request)->with('author');
    }

    public function fields(): array
    {
        return [/* ... */];
    }
}
```

## Validation and saving

`->rules()` takes Laravel rules, as a string or an array. In a string rule `{id}` is the edited record's key (`NULL` on
create), so a unique column ignores the record itself:

```php
Text::make('email')->rules('required|email|unique:users,email,{id}'),
```

Saving runs in a transaction: if something after the save fails (a pivot sync, the SEO block), the record isn't saved
either.

Next: [Lists](03-lists.md).
