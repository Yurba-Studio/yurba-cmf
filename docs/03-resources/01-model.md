# The model

The panel reads and writes your Eloquent model as it is: no trait, no base class. The model needs writable attributes
(`$guarded = []` or a `$fillable` list) and the casts its fields expect.

## What each field needs

| Field | Column | Cast |
| --- | --- | --- |
| Text, Email, Slug, Select | `string` | |
| Textarea, Editor | `text`, `longText` | |
| Number | `integer`, `decimal` | |
| Boolean | `boolean` | `'boolean'` (recommended) |
| Date | `date`, `timestamp` | `'datetime'` (required) |
| Tags, Repeater | `json` | `'array'` (required) |
| Image, Media | `string` (a URL) | |
| BelongsTo | the foreign key, such as `category_id` | |
| BelongsToMany | none: a pivot table and the relation | |
| Computed, SeoField | none | |

Without the `'array'` cast Tags and Repeater don't save, and without `'datetime'` Date can't read its value.

## An example

```php
Schema::create('posts', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->string('status')->default('draft');
    $table->foreignId('category_id')->nullable()->constrained();
    $table->text('body')->nullable();
    $table->json('tags')->nullable();
    $table->string('cover')->nullable();
    $table->timestamp('published_at')->nullable();
    $table->timestamps();
});
```

```php
class Post extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tags' => 'array',
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
```

## Hidden attributes

Attributes in the model's `$hidden` never show on the detail page or in a CSV export. They are still kept in
[revisions](../05-publishing/01-revisions.md), so a restore brings them back; passwords and remember tokens are the
exception.

Next: [The resource class](02-resource-class.md).
