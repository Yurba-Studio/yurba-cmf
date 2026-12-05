# Preview and trash

## Preview

Return the site's route for a record, and its edit and detail pages get a "Preview" link: a signed URL valid for 30
minutes, so an editor can see a draft that isn't public yet.

```php
// the resource
public function previewRoute(Model $record): ?array
{
    return ['blog.show', ['post' => $record->slug]];
}
```

The site lets a signed request through to an unpublished record:

```php
// routes/web.php
Route::get('/blog/{post}', [PostController::class, 'show'])->name('blog.show');

// PostController::show
abort_unless($post->status == 'publish' || $request->hasValidSignature(), 404);
```

## Trash

If the model uses Laravel's `SoftDeletes`, the list gets a trash filter: deleted records can be restored or deleted for
good. Nothing to configure. The policy abilities `restore` and `forceDelete` decide who may do it (see
[Authorization](../10-authorization.md)).

Next: [SEO field](../06-seo/01-seo-field.md).
