@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            @if ($menu->image_url)
                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="h-72 w-full object-cover">
            @else
                <div class="flex h-72 items-center justify-center bg-amber-50 text-amber-700">Tidak ada gambar</div>
            @endif
            <div class="p-6">
                <p class="text-sm font-bold uppercase tracking-wide text-amber-700">{{ $menu->category }}</p>
                <h1 class="mt-2 text-3xl font-bold">{{ $menu->name }}</h1>
                <p class="mt-4 text-slate-600">{{ $menu->description ?: 'Belum ada deskripsi.' }}</p>
                <div class="mt-6 flex items-center justify-between border-t border-slate-200 pt-5">
                    <div>
                        <strong class="text-2xl">Rp {{ number_format($menu->price, 0, ',', '.') }}</strong>
                        <p class="mt-1 text-sm {{ $menu->available ? 'text-emerald-700' : 'text-slate-500' }}">
                            {{ $menu->available ? 'Tersedia' : 'Tidak tersedia' }}
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('menus.edit', $menu) }}" class="rounded-lg border border-slate-300 px-4 py-2 font-semibold hover:bg-slate-50">Edit</a>
                        <form action="{{ route('menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 font-semibold text-white hover:bg-red-700">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
