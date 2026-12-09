@php($rows = $field->formValue($record))
@php($cols = $field->columns)
@php($stacked = $field->layout == 'stacked')
@php($sortable = $field->reorderable)
@php($handle = '<span class="y-repeater__drag" role="button" tabindex="0" aria-label="Move row: drag, or press arrow up / arrow down" title="Drag to reorder" data-repeater-handle>'.\Yurba\Cmf\Facades\Yurba::icon('drag_indicator').'</span>')
@if(collect($cols)->contains(fn ($c) => is_array($c) && ! empty($c['media'])))
    {{-- before the rows: with no rows @once would otherwise emit the picker inside the inert <template> --}}
    @include('yurba::partials.media-picker')
@endif

<div class="y-repeater {{ $stacked ? 'y-repeater--stacked' : '' }}" data-repeater @if($sortable) data-repeater-sortable @endif>
    @if($stacked)
        <div class="y-repeater__items" data-repeater-body>
            @foreach($rows as $i => $row)
                <div class="y-repeater__item" data-repeater-row>
                    @foreach($cols as $key => $conf)
                        <div class="y-field">
                            <label>{{ is_array($conf) ? ($conf['label'] ?? $key) : $conf }}</label>
                            @include('yurba::fields.partials.repeater-input')
                        </div>
                    @endforeach
                    <div class="y-repeater__item-foot">
                        <div class="y-repeater__item-foot-start">
                            @if($sortable){!! $handle !!}@endif
                            @if($field->withVisible)
                                <label class="y-check"><input type="checkbox" name="{{ $field->name }}[{{ $i }}][visible]" value="1" {{ ($row['visible'] ?? true) ? 'checked' : '' }}> Visible</label>
                            @endif
                        </div>
                        <button type="button" class="y-btn y-btn__danger y-btn__xs" data-repeater-remove>Remove</button>
                    </div>
                </div>
            @endforeach
        </div>

        <button type="button" class="y-btn y-btn__ghost y-btn__xs" data-repeater-add>{{ $field->addLabel }}</button>

        <template data-repeater-template>
            <div class="y-repeater__item" data-repeater-row>
                @foreach($cols as $key => $conf)
                    <div class="y-field">
                        <label>{{ is_array($conf) ? ($conf['label'] ?? $key) : $conf }}</label>
                        @include('yurba::fields.partials.repeater-input', ['i' => '__i__', 'row' => []])
                    </div>
                @endforeach
                <div class="y-repeater__item-foot">
                    <div class="y-repeater__item-foot-start">
                        @if($sortable){!! $handle !!}@endif
                        @if($field->withVisible)
                            <label class="y-check"><input type="checkbox" name="{{ $field->name }}[__i__][visible]" value="1" checked> Visible</label>
                        @endif
                    </div>
                    <button type="button" class="y-btn y-btn__danger y-btn__xs" data-repeater-remove>Remove</button>
                </div>
            </div>
        </template>
    @else
        <div class="y-repeater__scroll">
            <table class="y-repeater__table">
                <thead>
                    <tr>
                        @if($sortable)<th class="y-repeater__handle" aria-hidden="true"></th>@endif
                        @foreach($cols as $key => $conf)<th>{{ is_array($conf) ? ($conf['label'] ?? $key) : $conf }}</th>@endforeach
                        @if($field->withVisible)<th class="y-repeater__vis">Visible</th>@endif
                        <th aria-hidden="true"></th>
                    </tr>
                </thead>
                <tbody data-repeater-body>
                    @foreach($rows as $i => $row)
                        <tr data-repeater-row>
                            @if($sortable)<td class="y-repeater__handle">{!! $handle !!}</td>@endif
                            @foreach($cols as $key => $conf)
                                <td>@include('yurba::fields.partials.repeater-input')</td>
                            @endforeach
                            @if($field->withVisible)
                                <td class="y-repeater__vis"><input type="checkbox" name="{{ $field->name }}[{{ $i }}][visible]" value="1" {{ ($row['visible'] ?? true) ? 'checked' : '' }}></td>
                            @endif
                            <td><button type="button" class="y-btn y-btn__danger y-btn__xs" data-repeater-remove aria-label="Remove">×</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button type="button" class="y-btn y-btn__ghost y-btn__xs" data-repeater-add>{{ $field->addLabel }}</button>

        <template data-repeater-template>
            <tr data-repeater-row>
                @if($sortable)<td class="y-repeater__handle">{!! $handle !!}</td>@endif
                @foreach($cols as $key => $conf)
                    <td>@include('yurba::fields.partials.repeater-input', ['i' => '__i__', 'row' => []])</td>
                @endforeach
                @if($field->withVisible)
                    <td class="y-repeater__vis"><input type="checkbox" name="{{ $field->name }}[__i__][visible]" value="1" checked></td>
                @endif
                <td><button type="button" class="y-btn y-btn__danger y-btn__xs" data-repeater-remove aria-label="Remove">×</button></td>
            </tr>
        </template>
    @endif
</div>
