{{-- Satu kolom isian form-konten: $k (definisi kolom), $model (nama properti), $kode (id/en atau null) --}}
@php
    $input = 'w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/20';
    $wajib = !empty($k['wajib']) && $kode !== 'en';
@endphp
<div>
    <label for="isian_{{ $model }}" class="block text-sm font-medium text-gray-700">
        {{ $k['label'] }} @if ($wajib) <span class="text-red-500">*</span> @endif
    </label>
    @if (!empty($k['petunjuk'])) <p class="mt-0.5 text-xs text-gray-400">{{ $k['petunjuk'] }}</p> @endif

    @if ($k['jenis'] === 'editor')
        <div class="mt-2">
            <x-tinymce id="{{ $model }}_editor" model="{{ $model }}" :tinggi="$k['tinggi'] ?? null" />
        </div>
    @elseif ($k['jenis'] === 'area')
        <textarea id="isian_{{ $model }}" rows="3" wire:model="{{ $model }}" class="{{ $input }} mt-1.5 resize-y"></textarea>
    @else
        <input id="isian_{{ $model }}" type="text" wire:model="{{ $model }}"
            @if ($kode === 'en') placeholder="Kosongkan untuk memakai versi Indonesia" @endif
            class="{{ $input }} mt-1.5 text-base! font-medium @error($model) border-red-400! @enderror">
    @endif

    @error($model) <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
</div>
