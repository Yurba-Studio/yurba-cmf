# Media library

"Media" in the sidebar is a library of uploaded files with a picker. Images are optimised on upload and thumbnails are
made when first asked for. Settings are under `media` in the config (see [Configuration](11-configuration.md)).

## Two image fields

| Field | Stores | For |
| --- | --- | --- |
| `Media` | a library file's URL | files used in several places: picked from the library or uploaded into it |
| `Image` | a web path | a one-off upload straight to `public/uploads/{dir}` |

```php
use Yurba\Cmf\Fields\Image;
use Yurba\Cmf\Fields\Media;

Media::make('cover'),
Image::make('thumbnail')->dir('thumbs'),
```

An upload's type is read from its content, not its name, and the file gets a random name with the extension of that
type, so `shell.php.png` holding PHP is refused. SVG is refused even if listed in `mimes`: it can carry scripts.

## Optimisation

With `media.optimize` on and GD installed, an image is scaled down to `max_width`, re-encoded at `quality` and stripped
of metadata. Files uploaded before are done with:

```bash
php artisan yurba:media-optimize
```

Every result goes to the optimisation log (Settings, then "Optimize images"); `log_keep` bounds it.

## Thumbnails

A thumbnail is made the first time it's asked for and then served as a static file from `{dir}-thumbs/{width}/`. Sizes
are the presets in `thumb_presets` (`small`, `medium`, `large`) or any width in pixels.

```php
use Yurba\Cmf\Fields\Media;

Media::make('cover')->thumb('small'),   // the list shows the small preset
```

```blade
@use('Yurba\Cmf\Media\Media')

<img src="{{ Media::thumb($post->cover, 'large') }}" alt="">
<img src="{{ Media::thumb($post->cover, 800) }}" alt="">
```

When there can't be a thumbnail (optimisation off, not a raster image, an unknown preset), the original URL comes back.

## Usage and cleanup

Settings, then Panel, then "Image usage & thumbnails" shows where each library image is used and which thumbnails exist.
From there thumbnails can be made or deleted for one image, a selection or the whole library, and unused files removed.

## Editor images

Images uploaded from the `Editor` field don't go to the library: they're stored under `uploads.dir`, with their own size
and type limits.

Next: [Settings pages](08-pages/01-settings-pages.md).
