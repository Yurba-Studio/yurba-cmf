# Configuration

Everything is in `config/yurba.php`, published by `yurba:install` (or `vendor:publish --tag=yurba-config`). Most keys
also read an `.env` variable. Brand, logo, accent, language and rows per page can be changed at runtime in Settings,
then Panel.

## Panel

| Key | Default | |
| --- | --- | --- |
| `prefix` | `'admin'` (`YURBA_PREFIX`) | the panel's URL prefix |
| `middleware` | `['web']` | middleware of every panel route |
| `guard` | `'web'` (`YURBA_GUARD`) | the auth guard to sign in with |
| `login_throttle` | 5 attempts, 60 s | failed logins allowed before a wait |
| `resources` | `[]` | resource classes |
| `settings` | `[]` | settings page classes |
| `builtin_settings` | `true` | the built-in "Panel" settings page |
| `pages` | `[]` | custom pages and content pages |
| `brand` | `'YurbaCMF'` (`YURBA_BRAND`) | the name in the sidebar and titles |
| `logo` | `null` (`YURBA_LOGO`) | a logo URL; `null` is the bundled one |
| `hide_brand` | `false` | show only the logo in the sidebar |
| `locale`, `locales` | `'en'`; en, ru, uk | the panel's language: see [The panel's language](09-languages/01-panel-language.md) |
| `multilang` | off | the site's content languages |
| `action_icons` | `true` | row actions as icons instead of words |
| `publish_scheduler` | `true` | run scheduled publishing every minute |
| `per_page` | `20` | rows per page |
| `styles`, `scripts` | `[]` | extra stylesheet and script URLs in the panel |
| `head`, `foot` | `null` | raw HTML before `</head>` and `</body>` |

## Media: `media`

| Key | Default | |
| --- | --- | --- |
| `enabled` | `true` | the Media section and the picker |
| `disk` | `'public'` | the storage disk (local, S3...) |
| `relative_urls` | `true` | store `/storage/...` paths, which survive a domain change; off for CDN and S3 disks |
| `dir` | `'media'` | the folder on the disk |
| `mimes` | `jpeg,jpg,png,gif,webp,avif,pdf` | allowed types; SVG never |
| `max_kb` | `8192` | the largest upload |
| `per_page` | `28` | items per page in the library |
| `optimize` | `true` | scale down, re-encode and strip metadata (needs GD) |
| `max_width`, `quality` | `2560`, `82` | for optimisation |
| `thumb_presets` | small 320, medium 640, large 1280 | thumbnail widths by name |
| `thumb_default` | `'small'` | the size when none is given |
| `log`, `log_keep` | `true`, `1000` | the optimisation log and how many rows it keeps (0: all) |

## Editor and video uploads: `uploads`

| Key | Default | |
| --- | --- | --- |
| `dir` | `'uploads/editor'` | the public folder for images from the Editor field |
| `max_kb` | `4096` | the largest image |
| `mimes` | `jpeg,jpg,png,gif,webp,avif` | allowed types |
| `video_mimes` | `mp4,webm` | types the Video field takes |
| `video_max_kb` | `102400` | the largest video |

A video bigger than PHP's `upload_max_filesize` or `post_max_size`, or the web server's body limit (`client_max_body_size`
in nginx), never reaches the panel: raise those too.

## Editor: `editor`

| Key | Default | |
| --- | --- | --- |
| `driver` | `'yurba'` | `'yurba'` (the bundled YurbaEditor), `'none'` (a plain `<textarea>`) or `'custom'` |
| `styles`, `scripts`, `init` | | a custom editor's assets and the JS that turns `textarea[data-editor]` into it |
| `icons` | `[]` | YurbaEditor's icons as HTML, by its keys |

## Interface: `ui`

| Key | Default | |
| --- | --- | --- |
| `select` | `true` | YurbaUI: better selects, the filter dropdown, the media picker modal, the editor's menus |
| `viewer` | `true` | YurbaPV: click an image to zoom |
| `icons` | `true` | load the Material Symbols font (off to host it yourself) |
| `icon_html` | `[]` | your own icons in place of the panel's |
| `viewer_icons` | `[]` | YurbaPV's icons: `left`, `right`, `close`, `zoom`, `zoomOut`, `rotate`, `download` |

## Updates: `updates`

| Key | Default | |
| --- | --- | --- |
| `enabled` | `true` (`YURBA_UPDATES`) | the Updates page and its scheduler task |
| `composer` | `'composer'` | the composer command, when there's no `composer.phar` in the project |
| `check_hours` | `12` | how long a Packagist check is cached |

## Redirects and sitemap

| Key | Default | |
| --- | --- | --- |
| `redirects.enabled` | `true` | the Redirects section and its middleware |
| `redirects.log_hits` | `true` | count each redirect's use |
| `sitemap.enabled` | `true` | serve `/sitemap.xml` |
| `sitemap.static`, `sitemap.sources`, `sitemap.sitemaps` | `[]` | see [Sitemap](06-seo/02-sitemap.md) |

## Colours

The panel is themed with `--y-*` CSS variables. Pick an accent in Settings, then Panel, or set them in a stylesheet
from `styles`:

```css
[data-yurba] {
    --y-accent: #16a34a;
    --y-accent-ink: #15803d;
}
```

## Icons

Any icon the panel draws can be your own HTML, such as an inline `<svg>` or the site's icon font. Icons you don't
replace stay Material Symbols.

| Where | |
| --- | --- |
| `ui.icon_html` | the panel's icons, by the Material Symbols name they replace: `'edit' => '<svg ...>'` |
| `editor.icons` | YurbaEditor's icons, by its own keys |
| `ui.viewer_icons` | YurbaPV's icons |
| `icon()` of a resource or a page | HTML already |
| a row action's `icon` | a Material Symbols name (which `icon_html` can replace) or HTML |

```php
'ui' => [
    'icon_html' => [
        'edit' => '<svg viewBox="0 0 24 24" width="20" height="20">...</svg>',
        'delete' => '<i class="my-icon my-icon-trash"></i>',
    ],
],
```

`Yurba::icon('edit')` draws an icon the same way in your own views.

## The bundled front-end

Nothing beyond Laravel on the PHP side. The interface ships a few small libraries, each of which can be turned off:

| Library | For | Off with |
| --- | --- | --- |
| YurbaUI | selects, dropdowns, modals, the editor's menus | `ui.select => false` |
| YurbaPV | the image viewer | `ui.viewer => false` |
| YurbaEditor | the Editor field | `editor.driver => 'none'` |
| Material Symbols | icons (Google Fonts) | `ui.icons => false` |

Turned off, the panel falls back to a native `<select>`, a plain `<textarea>`, no viewer, or icons you host yourself.

Next: [Updates](12-updates.md).
