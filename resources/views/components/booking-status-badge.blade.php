@props(['status'])

@php
    $statusConfig = [
        'pending' => ['color' => 'yellow', 'label' => '⏳ Pending', 'text' => 'yellow'],
        'approved' => ['color' => 'green', 'label' => '✓ Disetujui', 'text' => 'green'],
        'cancelled' => ['color' => 'red', 'label' => '✗ Dibatalkan', 'text' => 'red'],
        'completed' => ['color' => 'blue', 'label' => '✓ Selesai', 'text' => 'blue'],
    ];

    $config = $statusConfig[$status] ?? $statusConfig['pending'];
@endphp

<span class="px-3 py-1 bg-{{ $config['color'] }}-100 text-{{ $config['text'] }}-800 rounded-full text-sm font-medium">
    {{ $config['label'] }}
</span>
