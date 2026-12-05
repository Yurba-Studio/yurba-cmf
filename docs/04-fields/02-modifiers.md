# Modifiers

Every field takes these.

| Modifier | |
| --- | --- |
| `->rules('required\|max:255')` | Laravel validation rules; `{id}` is the edited record's key |
| `->searchable()`, `->sortable()` | the list search looks in it; the column header sorts by it |
| `->onlyOnForm()`, `->onlyOnIndex()` | only in the form, only in the list |
| `->hideFromIndex()`, `->hideFromDetail()`, `->hideFromExport()` | leave it out of one place |
| `->tab('SEO')`, `->section('Meta')` | form tabs and titled sections |
| `->visibleWhen('status', 'publish')` | shown only while another field has one of the values |
| `->readonly()` | shown but not editable; a submitted value is ignored |
| `->default($value)`, `->placeholder($text)` | the starting value, the placeholder |
| `->help($text)`, `->helpLink($url, $label)` | a hint and links under the control |
| `->translatable()`, `->copyOnCreate()` | a value per language: see [Translatable content](../09-languages/02-translatable-content.md) |
| `->thumb('small')` | Image and Media: the thumbnail in the list, a preset name or a width |

## Tabs and sections

Fields with the same `->tab()` share a tab, and fields without one share a general tab; tabs come in the order their
first field appears. `->section()` puts a titled group inside a tab. Tabs only arrange the form: validation and saving
are the same.

```php
Text::make('title'),
Editor::make('body'),
Text::make('meta_title')->tab('SEO')->section('Search engines'),
SeoField::make()->tab('SEO'),
```

## Conditional fields

`->visibleWhen()` shows a field only while another one has one of the given values. A hidden field isn't validated.

```php
Select::make('type')->options(['link' => 'Link', 'page' => 'Page']),
Text::make('url')->visibleWhen('type', 'link')->rules('required|url'),
Editor::make('body')->visibleWhen('type', ['page']),
```

Next: [Relations and repeaters](03-relations-and-repeaters.md).
