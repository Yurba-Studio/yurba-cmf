# Scheduled publishing

Tell the resource which columns and values mean what:

```php
public function publishing(): ?array
{
    return [
        'status' => 'status',       // the status column
        'date' => 'published_at',   // when to go live
        'draft' => 'draft',         // the status values
        'scheduled' => 'scheduled',
        'published' => 'publish',
    ];
}
```

A record with the scheduled status and a date that has come becomes published. The panel registers
`yurba:publish-scheduled` with Laravel's scheduler to run every minute, so only the cron entry is needed (see
[Installation](../02-installation.md)).

To run it yourself instead, turn the registration off and call the command when you like:

```php
// config/yurba.php
'publish_scheduler' => false,
```

```bash
php artisan yurba:publish-scheduled
```

Next: [Preview and trash](03-preview-and-trash.md).
