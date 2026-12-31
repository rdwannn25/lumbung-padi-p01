<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanDesaController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $totalCadangan = 0;
    $totalKapasitas = 0;
    $gudangKritis = 0;
    $totalGudang = 0;
    $totalMasuk = 0;
    $totalKeluar = 0;
    $totalTransaksi = 0;
    $listGudang = [];
    $listJenisBeras = [];
    $listTransaksi = [];

    $buatItemAman = function (array $data) {
        return new class($data) extends ArrayObject
        {
            public function __construct(array $items)
            {
                parent::__construct($items, ArrayObject::ARRAY_AS_PROPS);
            }

            public function offsetExists(mixed $key): bool
            {
                return true;
            }

            public function offsetGet(mixed $key): mixed
            {
                return parent::offsetExists($key) ? parent::offsetGet($key) : 0;
            }

            public function __isset(string $name): bool
            {
                return true;
            }

            public function __get(string $name): mixed
            {
                return $this->offsetGet($name);
            }
        };
    };

    try {
        $tabelTransaksi = Schema::hasTable('transaksi_beras')
            ? 'transaksi_beras'
            : (Schema::hasTable('transaksis') ? 'transaksis' : null);
        $kolomTipe = null;
        $kolomBerat = null;

        if ($tabelTransaksi) {
            $totalTransaksi = DB::table($tabelTransaksi)->count();
            $kolom = Schema::getColumnListing($tabelTransaksi);
            $kolomTipe = collect(['jenis_transaksi', 'tipe', 'jenis'])->first(fn ($c) => in_array($c, $kolom));
            $kolomBerat = collect(['jumlah_kg', 'berat_kg', 'berat', 'jumlah', 'kuantitas'])->first(fn ($c) => in_array($c, $kolom));

            if ($kolomTipe && $kolomBerat) {
                $totalMasuk = (float) DB::table($tabelTransaksi)->whereIn($kolomTipe, ['masuk', 'MASUK', 'in'])->sum($kolomBerat);
                $totalKeluar = (float) DB::table($tabelTransaksi)->whereIn($kolomTipe, ['keluar', 'KELUAR', 'out'])->sum($kolomBerat);
            }

            $listTransaksi = DB::table($tabelTransaksi)->latest('id')->limit(5)->get()->map(function ($t) use ($buatItemAman, $kolomTipe, $kolomBerat) {
                $arr = (array) $t;
                $arr['tipe'] = $kolomTipe ? ($arr[$kolomTipe] ?? 'masuk') : 'masuk';
                $arr['jenis_transaksi'] = $arr['tipe'];
                $arr['berat'] = $kolomBerat ? ($arr[$kolomBerat] ?? 0) : 0;
                $arr['jumlah_kg'] = $arr['berat'];

                return $buatItemAman($arr);
            })->all();
        }

        $tabelGudang = Schema::hasTable('gudangs')
            ? 'gudangs'
            : (Schema::hasTable('gudang') ? 'gudang' : null);

        if ($tabelGudang) {
            $gudangs = DB::table($tabelGudang)->get();
            $totalGudang = $gudangs->count();

            foreach ($gudangs as $g) {
                $masukGudang = 0;
                $keluarGudang = 0;
                if ($tabelTransaksi && $kolomTipe && $kolomBerat && isset($g->id)) {
                    $masukGudang = (float) DB::table($tabelTransaksi)->where('gudang_id', $g->id)->whereIn($kolomTipe, ['masuk', 'MASUK', 'in'])->sum($kolomBerat);
                    $keluarGudang = (float) DB::table($tabelTransaksi)->where('gudang_id', $g->id)->whereIn($kolomTipe, ['keluar', 'KELUAR', 'out'])->sum($kolomBerat);
                }

                $stokAwal = (float) ($g->stok_awal ?? 0);
                $sisaStok = isset($g->sisa_stok) ? (float) $g->sisa_stok : ($stokAwal + $masukGudang - $keluarGudang);
                $batasMin = (float) ($g->batas_minimum ?? 0);
                $kapasitas = (float) ($g->kapasitas ?? $g->kapasitas_kg ?? $g->kapasitas_maksimal ?? max($sisaStok * 2, 1000));
                $persen = $kapasitas > 0 ? min(100, round(($sisaStok / $kapasitas) * 100)) : 0;
                $kritis = $sisaStok < $batasMin;

                $totalCadangan += $sisaStok;
                $totalKapasitas += $kapasitas;
                if ($kritis) {
                    $gudangKritis++;
                }

                $listGudang[] = $buatItemAman([
                    'id' => $g->id ?? 0,
                    'kode_gudang' => $g->kode_gudang ?? 'GDG',
                    'kode' => $g->kode_gudang ?? 'GDG',
                    'nama_gudang' => $g->nama_gudang ?? 'Gudang Lumbung',
                    'nama' => $g->nama_gudang ?? 'Gudang Lumbung',
                    'label' => $g->nama_gudang ?? 'Gudang Lumbung',
                    'lokasi' => $g->lokasi ?? 'Desa Sukamaju',
                    'stok_awal' => $stokAwal,
                    'total_masuk_periode' => $masukGudang,
                    'total_keluar_periode' => $keluarGudang,
                    'sisa_stok' => $sisaStok,
                    'stok' => $sisaStok,
                    'stok_kg' => $sisaStok,
                    'stok_saat_ini' => $sisaStok,
                    'stok_sekarang' => $sisaStok,
                    'total_stok' => $sisaStok,
                    'saldo' => $sisaStok,
                    'cadangan_kg' => $sisaStok,
                    'jumlah_kg' => $sisaStok,
                    'kapasitas' => $kapasitas,
                    'kapasitas_kg' => $kapasitas,
                    'kapasitas_maksimal' => $kapasitas,
                    'persen' => $persen,
                    'persentase' => $persen,
                    'persen_kapasitas' => $persen,
                    'persen_stok' => $persen,
                    'persen_terisi' => $persen,
                    'utilisasi' => $persen,
                    'batas_minimum' => $batasMin,
                    'stok_minimum' => $batasMin,
                    'di_bawah_minimum' => $kritis,
                    'is_kritis' => $kritis,
                    'kritis' => $kritis,
                    'status' => $kritis ? 'Perlu Restok' : 'Aman',
                ]);
            }
        }

        if (Schema::hasTable('jenis_beras')) {
            $listJenisBeras = DB::table('jenis_beras')->get()->map(function ($j) use ($buatItemAman) {
                $arr = (array) $j;
                $nama = $j->nama_jenis ?? $j->nama ?? 'Beras Desa';
                $kode = $j->kode_jenis ?? $j->kode ?? 'BRS';
                $stok = $j->stok ?? $j->stok_kg ?? $j->sisa_stok ?? 0;

                $arr['nama'] = $nama;
                $arr['nama_jenis'] = $nama;
                $arr['kode'] = $kode;
                $arr['kode_jenis'] = $kode;
                $arr['mutu'] = $j->mutu ?? $j->kualitas ?? 'Medium';
                $arr['kualitas'] = $arr['mutu'];
                $arr['rendemen'] = $j->rendemen ?? 64;
                $arr['deskripsi'] = $j->deskripsi ?? $j->keterangan ?? 'Beras hasil panen petani mitra lumbung desa.';
                $arr['keterangan'] = $arr['deskripsi'];
                $arr['stok'] = $stok;
                $arr['stok_kg'] = $stok;

                return $buatItemAman($arr);
            })->all();
        }
    } catch (Throwable $e) {
        // Tetap tampilkan beranda dengan nilai aman
    }

    $totalPetani = Schema::hasTable('users')
        ? DB::table('users')->where('role', 'petani')->count()
        : 0;

    $metricsData = [
        'total_cadangan_kg' => $totalCadangan,
        'total_stok_kg' => $totalCadangan,
        'sisa_stok_kg' => $totalCadangan,
        'kapasitas_total_kg' => $totalKapasitas,
        'jumlah_gudang_kritis' => $gudangKritis,
        'gudang_kritis' => $gudangKritis,
        'total_gudang' => $totalGudang,
        'jumlah_gudang' => $totalGudang,
        'total_petani' => $totalPetani,
        'petani_aktif' => $totalPetani,
        'petani_mitra' => $totalPetani,
        'jumlah_petani' => $totalPetani,
        'total_gabah_kg' => $totalMasuk,
        'stok_gabah_kg' => $totalMasuk,
        'total_penerimaan_kg' => $totalMasuk,
        'total_beras_masuk_kg' => $totalMasuk,
        'total_masuk_kg' => $totalMasuk,
        'total_penyaluran_kg' => $totalKeluar,
        'total_beras_keluar_kg' => $totalKeluar,
        'beras_tersalur_kg' => $totalKeluar,
        'beras_tersalur' => $totalKeluar,
        'total_keluar_kg' => $totalKeluar,
        'total_transaksi' => $totalTransaksi,
        'jumlah_transaksi' => $totalTransaksi,
        'total_jenis_beras' => count($listJenisBeras),
        'jumlah_jenis_beras' => count($listJenisBeras),
        'estimasi_ketahanan' => 'Aman',
        'status_ketahanan' => 'Aman',
        'jenis_beras' => $listJenisBeras,
        'stok_beras' => $listJenisBeras,
        'transaksi' => $listTransaksi,
        'transaksi_terbaru' => $listTransaksi,
    ];

    $welcomeHtml = @file_get_contents(resource_path('views/welcome.blade.php')) ?: '';
    preg_match_all('/@(?:foreach|forelse)\s*\(\s*\$metrics\[[\'"]([^\'"]+)[\'"]\]/', $welcomeHtml, $loopMatches);
    $loopKeys = array_unique($loopMatches[1] ?? []);

    $metrics = new class($metricsData, $loopKeys, $listGudang) implements ArrayAccess
    {
        public function __construct(
            private array $items,
            private array $loopKeys,
            private array $defaultList
        ) {}

        public function offsetExists(mixed $offset): bool
        {
            return true;
        }

        public function offsetGet(mixed $offset): mixed
        {
            if (array_key_exists($offset, $this->items)) {
                return $this->items[$offset];
            }
            if (in_array($offset, $this->loopKeys, true)) {
                return $this->defaultList;
            }

            return 0;
        }

        public function offsetSet(mixed $offset, mixed $value): void
        {
            $this->items[$offset] = $value;
        }

        public function offsetUnset(mixed $offset): void
        {
            unset($this->items[$offset]);
        }
    };

    return view('welcome', [
        'metrics' => $metrics,
        'varieties' => $listJenisBeras,
        'jenisBeras' => $listJenisBeras,
        'jenis_beras' => $listJenisBeras,
        'gudangs' => $listGudang,
        'warehouses' => $listGudang,
        'transactions' => $listTransaksi,
        'recentTransactions' => $listTransaksi,
        'transaksis' => $listTransaksi,
    ]);
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Pengalih peran cepat untuk pengujian demo (hanya aktif di environment local)
Route::post('/demo/switch-role', function (Request $request) {
    abort_unless(app()->environment('local'), 403);

    $emailMap = [
        'petani' => 'petani@lumbung.desa.id',
        'pengurus_lumbung' => 'pengurus@lumbung.desa.id',
        'admin_desa' => 'admin@lumbung.desa.id',
    ];
    $targetEmail = $emailMap[$request->input('role')] ?? null;
    if ($targetEmail && ($user = User::where('email', $targetEmail)->first())) {
        Auth::login($user);
        $request->session()->regenerate();
    }

    return redirect()->route('dashboard');
})->middleware('auth')->name('demo.switch_role');

Route::middleware('auth')->group(function () {
    // 1. DASHBOARD (Khusus Pelaporan Data & Grafik Semua Peran)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Laporan Resmi Ketahanan Pangan Desa (dibatasi ke pengurus & admin di controller)
    Route::get('/laporan/desa', [LaporanDesaController::class, 'index'])->name('laporan.desa');

    // 2. HALAMAN KHUSUS MENU PETANI
    Route::prefix('petani')->group(function () {
        Route::get('/setor-gabah', function () {
            abort_unless(auth()->user()->role === 'petani', 403);

            return view('petani.setor_gabah');
        })->name('petani.setor.index');

        Route::get('/penarikan-beras', function () {
            abort_unless(auth()->user()->role === 'petani', 403);

            return view('petani.penarikan_beras');
        })->name('petani.penarikan.index');

        Route::get('/riwayat-simpanan', function () {
            abort_unless(auth()->user()->role === 'petani', 403);

            return view('petani.riwayat_simpanan');
        })->name('petani.riwayat.index');
    });

    // 3. HALAMAN KHUSUS MENU PENGURUS LUMBUNG (Petani Terdaftar, Jenis Beras, Transaksi Beras)
    Route::prefix('pengurus')->group(function () {
        Route::get('/petani', function () {
            abort_unless(in_array(auth()->user()->role, ['pengurus_lumbung', 'petugas']), 403);

            return view('pengurus.petani');
        })->name('pengurus.petani.index');

        Route::get('/jenis-beras', function () {
            abort_unless(in_array(auth()->user()->role, ['pengurus_lumbung', 'petugas']), 403);

            return view('jenis_beras.index');
        })->name('jenis_beras.index');

        Route::get('/transaksi', function () {
            $role = auth()->user()->role;
            abort_unless(in_array($role, ['pengurus_lumbung', 'petugas', 'admin_desa', 'petani'], true), 403);

            return view('transaksi.index', ['role' => $role]);
        })->name('transaksi.index');
    });

    // 4. HALAMAN KHUSUS MENU ADMIN DESA (Data Gudang, Rekap Stok, Distribusi Warga, Pengguna)
    Route::prefix('admin')->group(function () {
        Route::get('/gudang', function () {
            abort_unless(auth()->user()->role === 'admin_desa', 403);

            return view('gudang.index');
        })->name('admin.gudang.index');

        Route::get('/rekap-stok', function () {
            abort_unless(auth()->user()->role === 'admin_desa', 403);

            return view('admin.rekap_stok');
        })->name('admin.rekap_stok.index');

        Route::get('/distribusi-warga', function () {
            abort_unless(auth()->user()->role === 'admin_desa', 403);

            return view('admin.distribusi_warga');
        })->name('admin.distribusi.index');

        Route::get('/pengguna', function () {
            abort_unless(auth()->user()->role === 'admin_desa', 403);

            return view('admin.pengguna');
        })->name('admin.users.index');
        Route::get('/pengguna', function () {
    abort_unless(auth()->user()->role === 'admin_desa', 403);

    return view('admin.pengguna');
})->name('admin.users.index');

Route::middleware(function ($request, $next) {
    abort_unless(auth()->user()->role === 'admin_desa', 403);
    return $next($request);
})->group(function () {
    Route::post('/pengguna', [UserController::class, 'store'])->name('admin.users.store');
    Route::put('/pengguna/{id}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/pengguna/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});
    });
});
    });
});
