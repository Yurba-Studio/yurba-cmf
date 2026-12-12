# Getting started

The first steps with YurbaCMF. What it is and what it is for: see the [README](../README.md).

## A first look

```php
namespace App\Admin;

use App\Models\Post;
use Yurba\Cmf\Fields\Editor;
use Yurba\Cmf\Fields\Slug;
use Yurba\Cmf\Fields\Text;
use Yurba\Cmf\Resources\Resource;

class PostResource extends Resource
{
    public static string $model = Post::class;

    public function fields(): array
    {
        return [
            Text::make('title')->searchable()->sortable()->rules('required|max:255'),
            Slug::make('slug')->baseUrl(url('/blog')),
            Editor::make('body')->onlyOnForm(),
        ];
    }
}
```

Listed under `resources` in `config/yurba.php`, this gives "Posts" in the sidebar: a list you can search by title and
sort by it, a form that validates the title, makes the slug unique and cleans the HTML of the body, and a detail page.

Each further feature is a line in the same class: `hasRevisions()` for history, `publishing()` for scheduled posts,
`SeoField::make()` for meta tags, `filters()` for a filter bar.

## Main commands

| Command | What it does |
| --- | --- |
| `yurba:install` | Publish the config and assets, create `app/Admin` |
| `yurba:resource Post --from-schema --register` | Generate a resource from a table and register it |
| `yurba:field ColorPicker` | Generate a custom field and its view |
| `yurba:settings General --register` | Generate a settings page |
| `yurba:media-optimize` | Optimise library images uploaded before |
| `yurba:update` | Update YurbaCMF (`--check` for versions only) |

All commands: [Commands](13-commands.md).

## Next steps

- [Install YurbaCMF](02-installation.md) and sign in
- Read about [resources](03-resources/02-resource-class.md) and [fields](04-fields/01-field-types.md)

Next: [Installation](02-installation.md).
