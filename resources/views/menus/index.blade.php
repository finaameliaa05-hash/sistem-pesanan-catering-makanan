@extends('layouts.app')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-amber-700">Katalog</p>
            <h1 class="mt-1 text-3xl font-bold">Menu Catering</h1>
        </div>
    </div>

    @if ($menus->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
            <p class="text-slate-600">Belum ada menu. Tambahkan menu catering pertama Anda.</p>
        </div>
    @else
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($menus as $menu)
                <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    @if ($menu->image_url)
                        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="h-48 w-full object-cover">
                    @else
                        <div class="flex h-48 items-center justify-center bg-amber-50 text-amber-700">Tidak ada gambar</div>
                    @endif
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wide text-amber-700">{{ $menu->category }}</p>
                                <h2 class="mt-1 text-xl font-bold">{{ $menu->name }}</h2>
                            </div>
                            <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $menu->available ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $menu->available ? 'Tersedia' : 'Habis' }}
                            </span>
                        </div>
                        <p class="mt-3 line-clamp-2 text-sm text-slate-600">{{ $menu->description ?: 'Belum ada deskripsi.' }}</p>
                        <div class="mt-5 flex items-center justify-between">
                            <strong class="text-lg text-slate-900">Rp {{ number_format($menu->price, 0, ',', '.') }}</strong>
                            <a href="{{ route('menus.show', $menu) }}" class="text-sm font-semibold text-amber-700 hover:text-amber-900">Detail</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">{{ $menus->links() }}</div>
    @endif
@endsection
