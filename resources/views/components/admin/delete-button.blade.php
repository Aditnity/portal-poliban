@props([
    'action',
    'label' => 'Hapus',
    'confirm' => 'Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
])

<form method="POST" action="{{ $action }}" class="inline" onsubmit="return confirm('{{ $confirm }}')">
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 text-xs font-semibold text-red-700 hover:bg-red-100 transition-colors">
        {{ $label }}
    </button>
</form>
