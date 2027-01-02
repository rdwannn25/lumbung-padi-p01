@extends('layouts.app')
@section('title', 'Kelola Pengguna')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="font-headline text-headline-md text-on-surface">Akun pengguna</h1>
    <p class="font-body text-body-md text-on-surface-variant">Buat akun atau ubah peran petani, pengurus, dan admin desa.</p>
  </div>
</header>

<div id="alert-user" role="alert" aria-live="polite"></div>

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
        <input type="text" id="user_poktan" placeholder="Poktan Sri Rejeki" class="px-3.5 py-2 rounded-DEFAULT border border-outline-variant font-body text-body-md">
      </label>
      <label id="assignment-field" class="flex flex-col gap-1" hidden>
        <span class="font-label text-label-md">Lumbung yang dikelola</span>
        <select id="assignment" class="w-full border rounded-DEFAULT px-3 py-2 text-body-md">
          <option value="">Pilih satu lumbung</option>
          @foreach($warehouses as $warehouse)
            <option value="{{ $warehouse->id }}">{{ $warehouse->kode_gudang }} · {{ $warehouse->nama_gudang }}</option>
          @endforeach
        </select>
      </label>
      <button type="submit" id="btn-submit-user" class="w-full px-4 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg">
        Simpan Pengguna
      </button>
    </form>
  </div>

  <!-- Tabel Read, Update, Delete Pengguna -->
  <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-5 border-b border-outline-variant flex items-center justify-between gap-2">
      <h2 class="font-title text-title-lg text-on-surface">Daftar Pengguna Aktif</h2>
      <span id="total-user-badge" class="px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm tabular-nums">{{ $users->count() }} Akun</span>
    </div>
    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface-container-low border-b border-outline-variant">
          <tr>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Nama &amp; Email</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Peran</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md">Unit / Poktan</th>
            <th class="px-4 py-3 text-on-surface-variant font-label text-label-md text-right">Aksi</th>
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
const CURRENT_USER_ID = @json((int) auth()->id());
const CSRF_TOKEN = @json(csrf_token());
const STORE_URL = @json(route('admin.users.store'));
const BASE_USER_URL = @json(url('/admin/pengguna'));

const assignment = document.getElementById('assignment');
const userRole = document.getElementById('user_role');
const warehouseNames = new Map(Array.from(assignment.options).filter(o => o.value).map(o => [o.value, o.textContent]));
function showAssignment() {
  const manager = userRole.value === 'pengurus_lumbung';
  document.getElementById('assignment-field').hidden = !manager;
  assignment.required = manager;
  assignment.disabled = !manager;
}
userRole.addEventListener('change', showAssignment);
showAssignment();

let daftarUsers = @json($users).map(u => ({
  id: u.id,
  name: u.name,
  email: u.email,
  role: u.role, gudang_id: u.gudang_id,
  poktan: u.kelompok_tani ?? ''
}));

function esc(value) {
  return String(value ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

function tampilAlertUser(msg, type = 'success') {
  const cls = type === 'error'
    ? 'bg-error-container text-on-error-container border border-error/30'
    : 'bg-primary-container text-on-primary-container border border-primary/30';
  document.getElementById('alert-user').innerHTML = `
    <div class="p-3.5 rounded-DEFAULT ${cls} font-body text-body-md flex items-start justify-between gap-3">
      <span>${esc(msg)}</span>
      <button type="button" onclick="this.parentElement.remove()" class="font-label text-label-sm hover:underline">Tutup</button>
    </div>`;
}

function extractError(result, fallback = 'Terjadi kesalahan saat memproses data.') {
  if (result?.errors && typeof result.errors === 'object') {
    const msgs = Object.values(result.errors).flat().filter(Boolean);
    if (msgs.length) return msgs.join(' ');
  }
  return result?.message || fallback;
}

function labelPeran(role) {
  if (role === 'petani') return '<span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm whitespace-nowrap">Petani Mitra</span>';
  if (role === 'pengurus_lumbung' || role === 'petugas') return '<span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm whitespace-nowrap">Pengurus Lumbung</span>';
  return '<span class="px-2.5 py-1 rounded-full bg-tertiary-container text-on-tertiary-container font-label text-label-sm whitespace-nowrap">Admin Desa</span>';
}

function renderUsers() {
  document.getElementById('total-user-badge').textContent = `${daftarUsers.length} Akun`;

  if (!daftarUsers.length) {
    document.getElementById('tbody-user').innerHTML = `
      <tr>
        <td colspan="4" class="px-5 py-8 text-center font-body text-body-md text-on-surface-variant">
          Belum ada akun pengguna terdaftar.
        </td>
      </tr>`;
    return;
  }

  document.getElementById('tbody-user').innerHTML = daftarUsers.map(u => {
    const isSelf = Number(u.id) === CURRENT_USER_ID;
    const deleteBtn = isSelf
      ? '<span class="font-label text-label-sm text-on-surface-variant">Akun aktif</span>'
      : `<button type="button" onclick="hapusUser(${Number(u.id)})" class="px-2.5 py-1 rounded-DEFAULT border border-error/30 hover:bg-error-container font-label text-label-sm text-error">Hapus</button>`;

    return `
      <tr class="hover:bg-surface-container-low">
        <td class="px-4 py-3.5">
          <div class="font-body text-body-md font-medium text-on-surface">${esc(u.name)}</div>
          <div class="font-mono text-body-sm text-on-surface-variant">${esc(u.email)}</div>
        </td>
        <td class="px-4 py-3.5">${labelPeran(u.role)}
          ${['pengurus_lumbung','petugas'].includes(u.role) ? '<div class="text-body-sm mt-1">' + esc(warehouseNames.get(String(u.gudang_id)) || 'Belum ditugaskan') + '</div>' : ''}
        </td>
        <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">${esc(u.poktan || '-')}</td>
        <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-1.5">
          <button type="button" onclick="editUser(${Number(u.id)})" class="px-2.5 py-1 rounded-DEFAULT border border-outline-variant hover:bg-surface-container font-label text-label-sm text-primary">Edit</button>
          ${deleteBtn}
        </td>
      </tr>`;
  }).join('');
}

document.getElementById('form-user').addEventListener('submit', async function (e) {
  e.preventDefault();
  const btn = document.getElementById('btn-submit-user');
  const id = document.getElementById('user_id').value;
  const url = id ? `${BASE_USER_URL}/${id}` : STORE_URL;

  const data = new FormData();
  data.append('_token', CSRF_TOKEN);
  data.append('name', document.getElementById('user_name').value.trim());
  data.append('email', document.getElementById('user_email').value.trim());
  if (!assignment.disabled) data.append('gudang_id', assignment.value);
  data.append('role', document.getElementById('user_role').value);
  data.append('poktan', document.getElementById('user_poktan').value.trim());
  if (id) data.append('_method', 'PUT');

  btn.disabled = true;
  try {
    const response = await fetch(url, {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      body: data
    });
    const result = await response.json().catch(() => ({}));

    if (!response.ok) {
      tampilAlertUser(extractError(result, 'Data pengguna gagal disimpan.'), 'error');
      return;
    }

    const saved = result.data;
    if (saved) {
      const normalized = {
        id: saved.id,
        name: saved.name,
        email: saved.email,
        role: saved.role, gudang_id: saved.gudang_id,
        poktan: saved.kelompok_tani ?? ''
      };
      const idx = daftarUsers.findIndex(x => Number(x.id) === Number(saved.id));
      if (idx !== -1) daftarUsers[idx] = normalized;
      else daftarUsers.push(normalized);
      daftarUsers.sort((a, b) => a.name.localeCompare(b.name, 'id'));
    }

    resetFormUser();
    renderUsers();
    tampilAlertUser(result.message || 'Data pengguna berhasil disimpan.', 'success');
  } catch (_) {
    tampilAlertUser('Terjadi kesalahan jaringan saat menyimpan data pengguna.', 'error');
  } finally {
    btn.disabled = false;
  }
});

function editUser(id) {
  const u = daftarUsers.find(x => Number(x.id) === Number(id));
  if (!u) return;
  document.getElementById('user_id').value = u.id;
  document.getElementById('user_name').value = u.name;
  document.getElementById('user_email').value = u.email;
  document.getElementById('user_role').value = u.role === 'petugas' ? 'pengurus_lumbung' : u.role;
  assignment.value = u.gudang_id ?? '';
  showAssignment();
  document.getElementById('user_poktan').value = u.poktan;
  document.getElementById('user-form-title').textContent = 'Ubah Data Pengguna';
  document.getElementById('btn-submit-user').textContent = 'Simpan Perubahan';
  document.getElementById('btn-batal-user').hidden = false;
}

async function hapusUser(id) {
  const target = daftarUsers.find(x => Number(x.id) === Number(id));
  const label = target ? target.name : `#${id}`;
  if (!confirm(`Hapus akun pengguna "${label}"?`)) return;

  const data = new FormData();
  data.append('_token', CSRF_TOKEN);
  data.append('_method', 'DELETE');

  try {
    const response = await fetch(`${BASE_USER_URL}/${id}`, {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      body: data
    });
    const result = await response.json().catch(() => ({}));

    if (!response.ok) {
      tampilAlertUser(extractError(result, 'Pengguna gagal dihapus.'), 'error');
      return;
    }

    daftarUsers = daftarUsers.filter(x => Number(x.id) !== Number(id));
    if (String(document.getElementById('user_id').value) === String(id)) {
      resetFormUser();
    }
    renderUsers();
    tampilAlertUser(result.message || 'Pengguna berhasil dihapus.', 'success');
  } catch (_) {
    tampilAlertUser('Terjadi kesalahan jaringan saat menghapus pengguna.', 'error');
  }
}

function resetFormUser() {
  document.getElementById('form-user').reset();
  showAssignment();
  document.getElementById('user_id').value = '';
  document.getElementById('user-form-title').textContent = 'Tambah Akun Baru';
  document.getElementById('btn-submit-user').textContent = 'Simpan Pengguna';
  document.getElementById('btn-batal-user').hidden = true;
}

renderUsers();
</script>
@endpush
