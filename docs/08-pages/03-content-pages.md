# Content pages

A content page holds the copy of one page of the site, with its own structure: any fields, including repeaters, images
and editors. Its values are one JSON document in `yurba_content`, so the fields can change without a migration.

```php
namespace App\Admin\Pages;

use Yurba\Cmf\Content\ContentPage;
use Yurba\Cmf\Fields\Editor;
use Yurba\Cmf\Fields\Image;
use Yurba\Cmf\Fields\Repeater;
use Yurba\Cmf\Fields\Text;

class HomeContent extends ContentPage
{
    public function label(): string
    {
        return 'Home page';
    }

    public function fields(): array
    {
        return [
            Text::make('hero_title'),
            Editor::make('intro'),
            Image::make('hero_bg')->dir('content'),
            Repeater::make('features')->columns(['title' => 'Title', 'text' => 'Text']),
        ];
    }
}
```

Register it under `pages`, like a [custom page](02-custom-pages.md). Tabs, sections and conditional fields work as in a
resource.

## On the site

```php
use Yurba\Cmf\Content\Content;

$home = Content::get('home');                          // every value
$title = Content::field('home', 'hero_title', 'Welcome');
```

```blade
<h1>{{ content('home', 'hero_title', 'Welcome') }}</h1>
```

The key is the page's `uriKey()`. A content page has one set of values: for a site in several languages, add a field
per language or a page per language.

Next: [The panel's language](../09-languages/01-panel-language.md).
