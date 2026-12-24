<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Fasilitas *</label>
        <input type="text" name="name" value="{{ old('name', $facility->name ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#3B6E9C]">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kategori *</label>
        <select name="category" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none">
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category', $facility->category ?? '') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kapasitas (orang)</label>
        <input type="number" name="capacity" min="1" value="{{ old('capacity', $facility->capacity ?? '') }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi Gedung / Lantai</label>
        <input type="text" name="location" value="{{ old('location', $facility->location ?? '') }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Fasilitas *</label>
        <textarea name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#3B6E9C]">{{ old('description', $facility->description ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Foto Fasilitas (JPG/PNG/WEBP, maks 2 MB)</label>
        <input type="file" name="image" accept="image/*" class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#F0F4F8] file:text-[#1E3A5F] file:font-semibold">
        @if(!empty($facility?->image_url))
            <img src="{{ $facility->image_url }}" alt="Preview" class="mt-3 h-28 rounded-lg border border-slate-200 object-cover">
        @endif
    </div>
    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $facility->is_active ?? true)) class="rounded border-slate-300 text-[#1E3A5F]">
            <span>Tampilkan di portal publik</span>
        </label>
    </div>
</div>
