<?php

namespace Yurba\Cmf\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Yurba\Cmf\Translations\HasTranslations;

class Article extends Model
{
    use HasTranslations;

    protected $guarded = [];
}
