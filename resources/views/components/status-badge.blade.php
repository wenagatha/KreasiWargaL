@props(['status' => null, 'open' => null, 'hasWork' => true])
@php
    if ($open !== null) {
        [$class, $label] = $open ? ['b-open', 'Pendaftaran dibuka'] : ['b-closed', 'Pendaftaran ditutup'];
    } else {
        [$class, $label] = match ($status) {
            'Diverifikasi' => ['b-ok', 'Terverifikasi'],
            'Karya terkirim' => ['b-review', 'Ditinjau panitia'],
            'Perlu revisi' => ['b-revisi', 'Perlu revisi'],
            'Ditolak' => ['b-revisi', 'Ditolak'],
            default => $hasWork ? ['b-review', $status] : ['b-draft', 'Belum ada poster'],
        };
    }
@endphp
<span {{ $attributes->class(['badge', $class]) }}>{{ $label }}</span>
