@extends('layouts.app')
@section('title', 'Kelola Pengguna')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Akun pengguna</h1>
    <p class="font-body text-body-md text-on-surface-variant">Buat akun atau ubah peran petani, pengurus, dan admin desa.</p>
  </div>
</header>
<p class="demo-note">Data contoh. Perubahan di halaman ini hilang saat halaman dimuat ulang.</p>

<div id="alert-user"></div>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <!-- Form Create & Update Pengguna -->
  <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-4">
    <div class="flex items-center justify-between">
      <h2 id="user-form-title" class="font-title text-title-lg text-on-surface">Tambah Akun Baru</h2>
      <button type="button" id="btn-batal-user" onclick="resetFormUser()" hidden class="font-label text-label-sm text-error hover:underline">Batal Edit</button>
    </div>

    <form id="form-user" class="flex flex-col gap-3.5">
      <input type="hidden" id="user_id">
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Nama Lengkap</span>
        <input type="text" id="user_name" placeholder="Dedi Kurniawan" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Email Login</span>
        <input type="email" id="user_email" placeholder="dedi@lumbung.desa.id" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Peran Pengguna</span>
        <select id="user_role" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
          <option value="petani">Petani Mitra</option>
          <option value="pengurus_lumbung">Pengurus Lumbung</option>
          <option value="admin_desa">Admin Desa</option>
        </select>
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-md text-on-surface">Kelompok Tani / Unit Kerja</span>
        <input type="text" id="user_poktan" placeholder="Poktan Sri Rejeki" required class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <button type="submit" id="btn-submit-user" class="w-full px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg transition-colors">
        Simpan Pengguna
      </button>
    </form>
  </div>

  <!-- Tabel Read, Update, Delete Pengguna -->
  <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-5 border-b border-outline-variant flex items-center justify-between">
      <h2 class="font-title text-title-lg text-on-surface">Daftar Pengguna Aktif</h2>

    </div>
    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Nama &amp; Email</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Peran</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md">Unit / Poktan</th>
            <th class="px-5 py-3 text-on-surface-variant font-label text-label-md text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tbody-user" class="divide-y divide-outline-variant"></tbody>
      </table>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
let daftarUsers = @json(
    \App\Models\User::select(
        'id', 'name', 'email', 'role', 'kelompok_tani'
    )->get()
).map(u => ({
    id: u.id,
    name: u.name,
    email: u.email,
    role: u.role,
    poktan: u.kelompok_tani ?? ''
}));

function labelPeran(role) {
  if (role === 'petani') return '<span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">Petani Mitra</span>';
  if (role === 'pengurus_lumbung') return '<span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Pengurus Lumbung</span>';
  return '<span class="px-2.5 py-1 rounded-full bg-tertiary text-on-tertiary font-label text-label-sm">Admin Desa</span>';
}

function renderUsers() {
  document.getElementById('tbody-user').innerHTML = daftarUsers.map(u => `
    <tr class="hover:bg-surface-container-low">
      <td class="px-5 py-4">
        <div class="font-body text-body-md font-medium text-on-surface">${u.name}</div>
        <div class="font-mono text-body-sm text-on-surface-variant">${u.email}</div>
      </td>
      <td class="px-5 py-4">${labelPeran(u.role)}</td>
      <td class="px-5 py-4 font-body text-body-md text-on-surface-variant">${u.poktan}</td>
      <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
        <button onclick="editUser(${u.id})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-primary">Edit</button>
        <button onclick="hapusUser(${u.id})" class="px-2.5 py-1 rounded-DEFAULT border border-error/30 hover:bg-error-container font-label text-label-sm text-error">Hapus</button>
      </td>
    </tr>
  `).join('');
}

document.getElementById('form-user').addEventListener('submit', async function(e) {
  e.preventDefault();

  const id = document.getElementById('user_id').value;
  const url = id
    ? `{{ url('/admin/pengguna') }}/${id}`
    : `{{ route('admin.users.store') }}`;

  const data = new FormData();
  data.append('_token', '{{ csrf_token() }}');
  data.append('name', document.getElementById('user_name').value);
  data.append('email', document.getElementById('user_email').value);
  data.append('role', document.getElementById('user_role').value);
  data.append('poktan', document.getElementById('user_poktan').value);

  if (id) data.append('_method', 'PUT');

  const response = await fetch(url, {
    method: 'POST',
    headers: { 'Accept': 'application/json' },
    body: data
  });

  if (response.ok) {
    window.location.reload();
  } else {
    const result = await response.json().catch(() => ({}));
    alert(result.message || 'Data gagal disimpan.');
  }
});

function editUser(id) {
  const u = daftarUsers.find(x => x.id === id);
  if (!u) return;
  document.getElementById('user_id').value = u.id;
  document.getElementById('user_name').value = u.name;
  document.getElementById('user_email').value = u.email;
  document.getElementById('user_role').value = u.role;
  document.getElementById('user_poktan').value = u.poktan;
  document.getElementById('user-form-title').innerText = 'Ubah Data Pengguna';
  document.getElementById('btn-submit-user').innerText = 'Simpan Perubahan';
  document.getElementById('btn-batal-user').hidden = false;
}

async function hapusUser(id) {
  if (!confirm('Hapus akun pengguna ini?')) return;

  const response = await fetch(
    `{{ url('/admin/pengguna') }}/${id}`,
    {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json'
      }
    }
  );

  if (response.ok) {
    window.location.reload();
  } else {
    alert('Gagal menghapus pengguna.');
  }
}

function resetFormUser() {
  document.getElementById('form-user').reset();
  document.getElementById('user_id').value = '';
  document.getElementById('user-form-title').innerText = 'Tambah Akun Baru';
  document.getElementById('btn-submit-user').innerText = 'Simpan Pengguna';
  document.getElementById('btn-batal-user').hidden = true;
}

renderUsers();
</script>
@endpush
