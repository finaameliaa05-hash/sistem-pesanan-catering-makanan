@php
    $menu = $menu ?? null;
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="mb-2 block text-sm font-semibold">Nama Menu</label>
        <input id="name" name="name" type="text" value="{{ old('name', $menu?->name) }}" required
            class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-200">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category" class="mb-2 block text-sm font-semibold">Kategori</label>
        <input id="category" name="category" type="text" value="{{ old('category', $menu?->category) }}" required
            class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-200">
        @error('category') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="price" class="mb-2 block text-sm font-semibold">Harga</label>
        <input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', $menu?->price) }}" required
            class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-200">
        @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image_url" class="mb-2 block text-sm font-semibold">URL Gambar</label>
        <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $menu?->image_url) }}"
            class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-200">
        @error('image_url') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-5">
    <label for="description" class="mb-2 block text-sm font-semibold">Deskripsi</label>
    <textarea id="description" name="description" rows="5"
        class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-200">{{ old('description', $menu?->description) }}</textarea>
    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<label class="mt-5 flex items-center gap-2">
    <input type="hidden" name="available" value="0">
    <input type="checkbox" name="available" value="1" @checked(old('available', $menu?->available ?? true))
        class="h-4 w-4 rounded border-slate-300 text-amber-600">
    <span class="text-sm font-semibold">Menu tersedia</span>
</label>
