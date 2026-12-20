@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-3xl font-bold">Tambah Menu</h1>
        <form action="{{ route('menus.store') }}" method="POST" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @include('menus._form')
            <div class="mt-6 flex gap-3">
                <button type="submit" class="rounded-lg bg-amber-600 px-5 py-2.5 font-semibold text-white hover:bg-amber-700">Simpan</button>
                <a href="{{ route('menus.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 font-semibold hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
