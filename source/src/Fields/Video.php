<?php

namespace Yurba\Cmf\Fields;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Yurba\Cmf\Support\Upload;

class Video extends Field
{
    public string $dir = 'videos';

    public function dir(string $dir): static
    {
        $this->dir = trim($dir, '/');

        return $this;
    }

    public function fill(Request $request, Model $model): void
    {
        if ($request->hasFile($this->name)) {
            $model->{$this->column()} = Upload::publicVideo($request->file($this->name), 'uploads/'.$this->dir, $this->name);

            return;
        }

        // the file itself stays: another record or page may still link to it
        if ($request->boolean($this->name.'__remove')) {
            $model->{$this->column()} = null;
        }
    }

    public function component(): string
    {
        return 'yurba::fields.video';
    }
}
