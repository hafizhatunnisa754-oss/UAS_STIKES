<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lahan Praktik Klinik *</label>
        <input type="text" name="name" value="{{ old('name', $practiceSite->name ?? '') }}" required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Program Studi *</label>
        <select name="study_program_id" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none focus:border-[#0D9488]">
            <option value="">-- Pilih Program Studi --</option>
            @foreach($studyPrograms as $p)
                <option value="{{ $p->id }}" @selected((string) old('study_program_id', $practiceSite->study_program_id ?? '') === (string) $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Tipe Fasilitas Kesehatan *</label>
        <select name="facility_type" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none focus:border-[#0D9488]">
            @foreach($facilityTypes as $type)
                <option value="{{ $type }}" @selected(old('facility_type', $practiceSite->facility_type ?? '') === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kelas / Akreditasi Fasilitas</label>
        <input type="text" name="accreditation_level" value="{{ old('accreditation_level', $practiceSite->accreditation_level ?? '') }}" placeholder="Contoh: Tipe A / Paripurna"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kota / Kabupaten *</label>
        <input type="text" name="city" value="{{ old('city', $practiceSite->city ?? '') }}" required placeholder="Contoh: Banjarmasin"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kuota Mahasiswa per Rotasi *</label>
        <input type="number" name="student_capacity" min="1" max="500" value="{{ old('student_capacity', $practiceSite->student_capacity ?? 15) }}" required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor MoU</label>
        <input type="text" name="mou_number" value="{{ old('mou_number', $practiceSite->mou_number ?? '') }}"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Masa Berlaku MoU</label>
        <input type="date" name="mou_valid_until" value="{{ old('mou_valid_until', isset($practiceSite) && $practiceSite->mou_valid_until ? $practiceSite->mou_valid_until->format('Y-m-d') : '') }}"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Pembimbing Klinik / Narahubung</label>
        <input type="text" name="contact_person" value="{{ old('contact_person', $practiceSite->contact_person ?? '') }}"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Unit / Ruang Praktik Klinis (pisahkan dengan koma)</label>
        <input type="text" name="clinical_units" value="{{ old('clinical_units', $practiceSite->clinical_units ?? '') }}" placeholder="Contoh: IGD, ICU, Rawat Inap, Poliklinik"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap *</label>
        <textarea name="address" rows="2" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">{{ old('address', $practiceSite->address ?? '') }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Lahan Praktik *</label>
        <textarea name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">{{ old('description', $practiceSite->description ?? '') }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Foto Fasilitas (JPG/PNG/WEBP, maks 2 MB)</label>
        <input type="file" name="image" accept="image/*" class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#E6F4F1] file:text-[#0F4C5C] file:font-semibold">
        @if(!empty($practiceSite?->image_url))
            <img src="{{ $practiceSite->image_url }}" alt="Preview" class="mt-3 h-28 rounded-lg border border-slate-200 object-cover">
        @endif
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $practiceSite->is_active ?? true)) class="rounded border-slate-300 text-[#0F4C5C]">
            <span>Tampilkan sebagai lahan praktik klinik aktif di portal publik</span>
        </label>
    </div>
</div>
