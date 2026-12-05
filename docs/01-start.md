# What is YurbaCMF?

YurbaCMF is a Laravel package that gives a site an admin panel at `/admin`. You don't write controllers, views or
validation for it: a resource class names an Eloquent model and lists its fields, and the panel builds the screens.
Next to the CRUD screens it brings the things most content sites need: a media library, revisions, scheduled publishing,
SEO fields, a sitemap, redirects, settings and per-language content.

## Why YurbaCMF?

It is for sites where the content lives in your own Eloquent models and the panel should stay out of the way: no front-end
toolchain to keep alive, no separate app to deploy, no models to rewrite.

| | Written by hand | YurbaCMF |
| --- | --- | --- |
| List, form, detail page | a controller and views per model | a resource class with fields |
| Validation | form requests | `->rules()` on each field |
| Front-end | your own build | none: Blade and vanilla CSS, assets ship built |
| Permissions | gates in every controller | your model policies, asked on every action |
| Media, revisions, SEO, sitemap | each one to build | built in, turned on per resource |
| Updates | composer by hand | composer, or a button in the panel |

YurbaCMF doesn't own your data: models stay ordinary Eloquent models, and the panel's own tables (media, revisions,
SEO, redirects, translations) sit next to yours.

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

![The YurbaCMF admin panel](images/panel.png)

Each further feature is a line in the same class: `hasRevisions()` for history, `publishing()` for scheduled posts,
`SeoField::make()` for meta tags, `filters()` for a filter bar.

## Next steps

- [Install YurbaCMF](02-installation.md) and sign in
- Read about [resources](03-resources/02-resource-class.md) and [fields](04-fields/01-field-types.md)

Next: [Installation](02-installation.md).
