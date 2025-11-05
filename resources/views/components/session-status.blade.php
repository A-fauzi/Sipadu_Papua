@php
    // Ambil 'status' dari session flash.
    // Jika tidak ada, $status akan menjadi null.
    $status = session('status');
@endphp

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-green-600 bg-green-100 p-3 rounded-md']) }}>
        {{ $status }}
    </div>
@endif
