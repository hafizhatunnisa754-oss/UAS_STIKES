<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap *</label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Email *</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-[#0D9488]">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Peran (Role) *</label>
        <select name="role" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none">
            <option value="editor" @selected(old('role', $user->role ?? 'editor') === 'editor')>Editor (Konten Editorial & Lahan Praktik)</option>
            <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Admin (Akses Penuh)</option>
        </select>
    </div>
    <div></div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi {{ isset($user) ? '(Kosongkan jika tidak diubah)' : '*' }}</label>
        <input type="password" name="password" {{ isset($user) ? '' : 'required' }} class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi {{ isset($user) ? '' : '*' }}</label>
        <input type="password" name="password_confirmation" {{ isset($user) ? '' : 'required' }} class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none">
    </div>
</div>
