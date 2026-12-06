@php($current = $field->value($record))
<div class="y-video">
    @if($current)
        <video class="y-video__preview" src="{{ $current }}" controls preload="metadata"></video>
        <label class="y-check"><input type="checkbox" name="{{ $field->name }}__remove" value="1"> {{ __('Remove') }}</label>
    @endif
    <input type="file" id="{{ $field->name }}" name="{{ $field->name }}" accept="{{ collect(\Yurba\Cmf\Support\Upload::videoExtensions())->map(fn ($ext) => 'video/'.$ext)->implode(',') }}" class="y-file">
</div>
