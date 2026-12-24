<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Judul Pengumuman *</label>
        <input type="text" name="title" value="{{ old('title', $announcement->title ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#3B6E9C]">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kategori *</label>
        <select name="category" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none">
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category', $announcement->category ?? '') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Berlaku Hingga</label>
        <input type="date" name="valid_until" value="{{ old('valid_until', isset($announcement) && $announcement->valid_until ? $announcement->valid_until->format('Y-m-d') : '') }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Isi Pengumuman *</label>
        <textarea name="content" rows="5" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#3B6E9C]">{{ old('content', $announcement->content ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2 flex flex-wrap gap-6">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_important" value="1" @checked(old('is_important', $announcement->is_important ?? false)) class="rounded border-slate-300 text-[#1E3A5F]">
            <span>Tandai sebagai Pengumuman Penting</span>
        </label>
        <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $announcement->is_published ?? true)) class="rounded border-slate-300 text-[#1E3A5F]">
            <span>Publikasikan di portal publik</span>
        </label>
    </div>
</div>
