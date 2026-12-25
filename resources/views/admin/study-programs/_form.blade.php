<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Program Studi *</label>
        <input type="text" name="name" value="{{ old('name', $studyProgram->name ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Jenjang *</label>
        <select name="degree" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none">
            @foreach(['D3', 'D4', 'S1', 'Profesi', 'S2'] as $deg)
                <option value="{{ $deg }}" @selected(old('degree', $studyProgram->degree ?? '') === $deg)>{{ $deg }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Akreditasi *</label>
        <select name="accreditation" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none">
            @foreach(['Unggul', 'Baik Sekali', 'Baik'] as $acc)
                <option value="{{ $acc }}" @selected(old('accreditation', $studyProgram->accreditation ?? '') === $acc)>{{ $acc }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Gelar Lulusan *</label>
        <input type="text" name="graduate_title" value="{{ old('graduate_title', $studyProgram->graduate_title ?? '') }}" required placeholder="Contoh: S.Kep." class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Lama Studi (Semester) *</label>
        <input type="number" name="duration_semesters" min="1" max="14" value="{{ old('duration_semesters', $studyProgram->duration_semesters ?? 8) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan Singkat *</label>
        <textarea name="summary" rows="2" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none">{{ old('summary', $studyProgram->summary ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Lengkap *</label>
        <textarea name="description" rows="5" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none">{{ old('description', $studyProgram->description ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Gambar Prodi (Opsional, maks 2 MB)</label>
        <input type="file" name="image" accept="image/*" class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#E6F4F1] file:text-[#0F4C5C] file:font-semibold">
    </div>
    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $studyProgram->is_active ?? true)) class="rounded border-slate-300 text-[#0F4C5C]">
            <span>Tampilkan program studi di portal publik</span>
        </label>
    </div>
</div>
