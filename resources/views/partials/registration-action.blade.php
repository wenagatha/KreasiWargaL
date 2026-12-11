@php($c = $row->competition)
@if ($row->status === 'Perlu revisi')
  <x-button :href="route('work.show', $c->code)" small>Kirim revisi</x-button>
@elseif (! $row->has_work && $row->status === 'Terdaftar')
  <x-button :href="route('work.show', $c->code)" small>Unggah poster</x-button>
@else
  <x-button :href="route('submissions')" variant="secondary" small>Detail karya</x-button>
@endif
