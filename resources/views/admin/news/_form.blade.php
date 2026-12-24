<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Judul Berita *</label>
        <input type="text" name="title" value="{{ old('title', $news->title ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#3B6E9C]">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kategori *</label>
        <select name="category" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none">
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category', $news->category ?? '') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Status *</label>
        <select name="status" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none">
            <option value="published" @selected(old('status', $news->status ?? 'published') === 'published')>Published</option>
            <option value="draft" @selected(old('status', $news->status ?? '') === 'draft')>Draft</option>
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan Singkat (Excerpt) *</label>
        <textarea name="excerpt" rows="2" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#3B6E9C]">{{ old('excerpt', $news->excerpt ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Isi Berita *</label>
        <textarea name="content" rows="6" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#3B6E9C]">{{ old('content', $news->content ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Gambar Thumbnail (JPG/PNG/WEBP, maks 2 MB)</label>
        <input type="file" name="image" accept="image/*" class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#F0F4F8] file:text-[#1E3A5F] file:font-semibold">
        @if(!empty($news?->image_url))
            <img src="{{ $news->image_url }}" alt="Preview" class="mt-3 h-28 rounded-lg border border-slate-200 object-cover">
        @endif
    </div>
</div>
