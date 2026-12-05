# Editor and slug

## Editor

`Editor` is a rich text field, YurbaEditor by default. It stores HTML cleaned against an allowlist: scripts, event
handlers, `javascript:` links and embeds from unknown hosts are removed, and external links get `rel="noopener"`.

```php
use Yurba\Cmf\Fields\Editor;

Editor::make('body')
    ->toolbar(['bold', 'italic', 'link', 'ul', 'ol'])
    ->maxChars(5000)
    ->minHeight(300)
    ->onlyOnForm(),
```

| Modifier | |
| --- | --- |
| `->toolbar([...])` | the buttons |
| `->maxChars($n)` | a limit on the text |
| `->minHeight($px)` | the editor's height |
| `->uploads(false)` | no image uploads |

Images uploaded from the editor go to `uploads.dir` (not to the media library). Their type is read from the content, and
the file is named with that type's extension.

The driver is set in the config: the bundled YurbaEditor, a plain `<textarea>`, or an editor of your own (see
[Configuration](../11-configuration.md)).

## Slug

An editable permalink with a live preview under the input.

```php
use Yurba\Cmf\Fields\Slug;

Slug::make('slug')->baseUrl(url('/blog')),

Slug::make('slug')->permalink(fn ($post) => route('blog.show', $post->slug)),
```

`->baseUrl()` puts the slug after a fixed URL; `->permalink()` builds the whole URL.

A typed slug is normalised and made unique: `-2`, `-3`... are added if another record already has it. A blank slug is
left to the model: on create a sluggable trait (such as `cviebrock/eloquent-sluggable`) fills it, on edit the old one
stays.

Next: [Custom fields](05-custom-fields.md).
