@csrf
<label>Nama Lengkap*<input name="name" value="{{ old('name', $item->name) }}" maxlength="120" required></label>
<label>Username*<input name="username" value="{{ old('username', $item->username) }}" maxlength="50" pattern="[A-Za-z0-9_\-]+" required></label>
<label>Email*<input type="email" name="email" value="{{ old('email', $item->email) }}" maxlength="150" required></label>
<label>No. HP<input name="phone" value="{{ old('phone', $item->phone) }}" maxlength="30"></label>
<label>Peran*<select name="role" required>@foreach ($roles as $k => $label)<option value="{{ $k }}" @selected(old('role', $item->role) === $k)>{{ $label }}</option>@endforeach</select></label>
<div class="grid-2">
    <label>Kata Sandi{{ $item->exists ? '' : '*' }}<input type="password" name="password" minlength="8" autocomplete="new-password" @required(! $item->exists)></label>
    <label>Ulangi Kata Sandi<input type="password" name="password_confirmation" autocomplete="new-password" @required(! $item->exists)></label>
</div>
@if ($item->exists)
    <p class="muted small">Kosongkan kata sandi jika tidak ingin mengubahnya.</p>
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))> Akun aktif</label>
@endif
<button class="btn btn-block">Simpan</button>
