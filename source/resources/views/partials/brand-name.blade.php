{{-- the bundled name gets its CMF in the accent color; a custom brand stays as it is written --}}
@if($yurbaBrand == 'YurbaCMF')Yurba<span class="y-brand__accent">CMF</span>@else{{ $yurbaBrand }}@endif
