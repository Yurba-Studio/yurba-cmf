# Custom pages

A page is any screen of your own: a report, a dashboard, a special editor. It gets a sidebar entry and renders inside the
panel.

```php
namespace App\Admin\Pages;

use Illuminate\Http\Request;
use Yurba\Cmf\Pages\Page;

class ReportsPage extends Page
{
    public function label(): string
    {
        return 'Reports';
    }

    public function icon(): ?string
    {
        return '<span class="material-symbols-rounded">bar_chart</span>';
    }

    public function render(Request $request): mixed
    {
        return view('admin.reports', [
            'signups' => \App\Models\User::whereDate('created_at', today())->count(),
        ]);
    }
}
```

The view holds only the page's content; the panel adds the sidebar and the header. The page is served at
`/admin/pages/reports`.

## Members

| Member | |
| --- | --- |
| `render($request)` | GET: a view or HTML (put inside the panel), or a response (sent as it is) |
| `handle($request)` | POST: a submitted form; redirects back by default |
| `label()`, `uriKey()`, `icon()` | the sidebar name, the URL segment, the icon |
| `canView($user)` | who sees the page |
| `inNav()` | `false` keeps it out of the sidebar but reachable by its URL |
| `group()` | a sidebar heading to list it under |

## Registering

List it under `pages` in `config/yurba.php`:

```php
'pages' => [
    App\Admin\Pages\ReportsPage::class,
    [App\Admin\Pages\SectionPage::class, 'header', 'Header'],   // with constructor arguments
],
```

An entry is a class, a `[Class::class, ...arguments]` array (one class can back several entries, and the config still
caches), or an object.

Next: [Content pages](03-content-pages.md).
