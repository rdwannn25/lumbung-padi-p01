// Data ilustrasi skala satu desa untuk preview landing page e-Leuit.
// Ganti objek ini dengan respons API atau variabel Laravel Blade saat integrasi backend.
window.ELEUIT_DATA = {
  services: {
    tabungan: {
      title: "Tabungan Gabah & Beras",
      category: "Modul Setoran",
      badgeClass: "badge-olive",
      summary:
        "Setiap karung gabah kering giling atau beras yang disetor petani ditimbang, diukur kadar airnya, lalu dicatat ke buku saldo pribadi sesuai tanggal panen.",
      fields: [
        ["Satuan ukur", "Kilogram (kg) & kuintal bersih"],
        ["Parameter mutu", "Kadar air (%), hampa, varietas"],
        ["Bukti transaksi", "Nomor resi setoran & tanda tangan"],
        ["Akses buku saldo", "Petani pemilik & pengelola"],
      ],
      note: "Catatan setoran tidak dapat dihapus sepihak; setiap koreksi meninggalkan riwayat revisi untuk pemeriksaan admin desa.",
    },
    penarikan: {
      title: "Penarikan Terverifikasi",
      category: "Modul Pengambilan",
      badgeClass: "badge-teal",
      summary:
        "Petani mengajukan pengambilan gabah atau beras untuk konsumsi maupun biaya musim tanam berikutnya. Pengelola memverifikasi sisa saldo dan kompartemen sebelum serah terima.",
      fields: [
        ["Batas pengajuan", "Sesuai saldo aktif yang terverifikasi"],
        ["Tahap persetujuan", "Diajukan, diperiksa, siap diambil"],
        ["Pengurangan stok", "Otomatis dari blok penyimpanan asal"],
        ["Berita acara", "Tanggal ambil, berat timbang ulang"],
      ],
      note: "Alur berjenjang membantu mencegah selisih fisik antara catatan buku dan stok di dalam lumbung.",
    },
    mutu: {
      title: "Pantauan Mutu & Stok",
      category: "Modul Ruang Simpan",
      badgeClass: "badge-earth",
      summary:
        "Pengelola memeriksa suhu ruang, kelembapan udara, kadar air tiap blok kompartemen, serta jadwal pengeringan ulang agar gabah tetap layak giling.",
      fields: [
        ["Ambang kadar air", "Optimal <= 14,0%, Waspada 14,1-15,0%"],
        ["Suhu ideal", "23-27°C dengan ventilasi silang"],
        ["Urutan keluar", "Dahulukan panen lebih lama (FIFO)"],
        ["Kapasitas desa", "4 kompartemen (Blok A hingga D)"],
      ],
      note: "Pencatatan dapat memakai input manual harian maupun pembacaan sensor ruang bila desa sudah memasang perangkat.",
    },
    laporan: {
      title: "Laporan & Transparansi Desa",
      category: "Modul Administrasi",
      badgeClass: "badge-plum",
      summary:
        "Admin desa meninjau rekap arus keluar-masuk gabah dan beras per musim panen, saldo agregat tiap dusun, serta catatan pemeriksaan fisik berkala.",
      fields: [
        ["Rekap berkala", "Mingguan, bulanan, & per musim panen"],
        ["Rincian peran", "Aktivitas petani, pengelola, admin"],
        ["Kesesuaian fisik", "Laporan hasil stok opname bulanan"],
        ["Format siap cetak", "Siap disambungkan ke ekspor CSV/PDF"],
      ],
      note: "Memudahkan pelaporan musyawarah desa dan menjaga kepercayaan anggota lumbung.",
    },
  },

  dashboard: {
    all: {
      label: "Semua Blok",
      members: "324",
      membersSub: "Anggota terdaftar aktif",
      stock: "18,4 Ton",
      stockSub: "Gabah 12,2 Ton · Beras 6,2 Ton",
      capacityPct: 72,
      capacityNote: "30,2 dari 42 Ton terpakai",
      delta: "+1,8 Ton vs Mei",
      months: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun"],
      trend: [2.1, 2.8, 3.9, 3.1, 4.4, 5.2],
      temp: "25°C",
      humidity: "58%",
      roomStatus: "Aman",
      roomStatusClass: "status-optimal",
      airflow: "Ventilasi silang normal",
      lastCheck: "Hari ini, 07:30 WIB",
      activities: [
        { title: "Setoran 420 kg Gabah Ciherang", meta: "Dusun Mekar · Blok A · 09:15" },
        { title: "Penarikan 150 kg Beras Medium", meta: "Dusun Girang · Blok C · Kemarin" },
        { title: "Uji kadar air 13,6% (Optimal)", meta: "Pengelola Lumbung · Blok B · 2 hr lalu" },
      ],
    },
    gabah: {
      label: "Gabah",
      members: "268",
      membersSub: "Petani menyimpan gabah",
      stock: "12,2 Ton",
      stockSub: "Gabah kering giling (GKG)",
      capacityPct: 68,
      capacityNote: "12,2 dari 18 Ton slot gabah",
      delta: "+1,3 Ton vs Mei",
      months: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun"],
      trend: [1.5, 2.0, 2.9, 2.3, 3.1, 3.8],
      temp: "25°C",
      humidity: "57%",
      roomStatus: "Aman",
      roomStatusClass: "status-optimal",
      airflow: "Pengeringan ulang terjadwal",
      lastCheck: "Hari ini, 07:30 WIB",
      activities: [
        { title: "Setoran 420 kg Gabah Ciherang", meta: "Dusun Mekar · Blok A · 09:15" },
        { title: "Uji kadar air 14,4% (Waspada)", meta: "Pengelola Lumbung · Blok D · 1 hr lalu" },
        { title: "Setoran 310 kg Gabah Inpari 32", meta: "Dusun Hilir · Blok B · 3 hr lalu" },
      ],
    },
    beras: {
      label: "Beras",
      members: "142",
      membersSub: "Petani menyimpan cadangan beras",
      stock: "6,2 Ton",
      stockSub: "Beras hasil giling bersih",
      capacityPct: 79,
      capacityNote: "6,2 dari 7,8 Ton slot beras",
      delta: "+0,5 Ton vs Mei",
      months: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun"],
      trend: [0.6, 0.8, 1.0, 0.8, 1.3, 1.4],
      temp: "24°C",
      humidity: "56%",
      roomStatus: "Aman",
      roomStatusClass: "status-optimal",
      airflow: "Rak palet kering, bebas hama",
      lastCheck: "Hari ini, 07:45 WIB",
      activities: [
        { title: "Penarikan 150 kg Beras Medium", meta: "Dusun Girang · Blok C · Kemarin" },
        { title: "Pemindahan 300 kg pascagiling", meta: "Unit Penggilingan · Blok C · 2 hr lalu" },
        { title: "Pemeriksaan karung & segel", meta: "Pengelola Lumbung · Blok C · 4 hr lalu" },
      ],
    },
  },

  compartments: [
    {
      id: "A",
      name: "Blok A",
      type: "gabah",
      commodity: "Gabah Ciherang",
      fillPct: 82,
      weight: "6,8 Ton",
      moisture: "13,4%",
      status: "Optimal",
      statusClass: "status-optimal",
      inspected: "24 Des 2026",
      note: "Palet kayu kering, sirkulasi udara atas aktif.",
    },
    {
      id: "B",
      name: "Blok B",
      type: "gabah",
      commodity: "Gabah Inpari 32",
      fillPct: 64,
      weight: "5,4 Ton",
      moisture: "13,8%",
      status: "Optimal",
      statusClass: "status-optimal",
      inspected: "22 Des 2026",
      note: "Hasil panen musim rendeng, siap giling bertahap.",
    },
    {
      id: "C",
      name: "Blok C",
      type: "beras",
      commodity: "Beras Medium",
      fillPct: 79,
      weight: "6,2 Ton",
      moisture: "13,2%",
      status: "Optimal",
      statusClass: "status-optimal",
      inspected: "23 Des 2026",
      note: "Karung berlabel nomor lot petani, posisi atas kering.",
    },
    {
      id: "D",
      name: "Blok D",
      type: "gabah",
      commodity: "Gabah Cadangan",
      fillPct: 48,
      weight: "3,8 Ton",
      moisture: "14,4%",
      status: "Waspada",
      statusClass: "status-warn",
      inspected: "24 Des 2026",
      note: "Perlu penjemuran ulang ringan bila cuaca cerah besok.",
    },
  ],

  roles: {
    petani: {
      title: "Petani Anggota Lumbung",
      summary:
        "Menyimpan hasil panen saat harga turun atau sebagai cadangan pangan rumah tangga, lalu memantau saldo karung dan mengajukan penarikan kapan saja.",
      perms: [
        ["Lihat buku saldo pribadi", "Diizinkan penuh"],
        ["Ajukan penarikan gabah/beras", "Melalui verifikasi"],
        ["Ubah catatan timbangan", "Tidak diizinkan"],
      ],
      steps: [
        {
          num: "01",
          title: "Bawa hasil panen ke balai lumbung",
          text: "Gabah kering giling atau beras ditimbang bersama pengelola dan dicatat varietas serta kadar airnya.",
        },
        {
          num: "02",
          title: "Terima nomor bukti setoran",
          text: "Saldo langsung masuk ke akun petani lengkap dengan tanggal, berat bersih, dan kode kompartemen penyimpanan.",
        },
        {
          num: "03",
          title: "Ajukan penarikan saat dibutuhkan",
          text: "Pilih jumlah penarikan sesuai saldo, tunggu konfirmasi jadwal dari pengelola, lalu tanda tangani berita acara ambil.",
        },
      ],
    },
    pengelola: {
      title: "Pengelola Lumbung Desa",
      summary:
        "Menangani operasional harian di gudang: penimbangan, uji kadar air, penempatan ke blok kompartemen A hingga D, dan verifikasi setiap penarikan.",
      perms: [
        ["Input setoran & uji mutu", "Diizinkan penuh"],
        ["Setujui & serahkan penarikan", "Dengan berita acara"],
        ["Hapus riwayat audit lama", "Tidak diizinkan"],
      ],
      steps: [
        {
          num: "01",
          title: "Periksa fisik dan kadar air",
          text: "Pastikan karung kering, bersih, dan kadar air di bawah 14% sebelum ditempatkan ke rak palet blok optimal.",
        },
        {
          num: "02",
          title: "Perbarui kondisi kompartemen",
          text: "Catat suhu, kelembapan, dan status tiap blok (Optimal, Waspada, Kritis) agar penjemuran ulang tepat waktu.",
        },
        {
          num: "03",
          title: "Verifikasi permintaan penarikan",
          text: "Cek saldo petani, keluarkan stok sesuai urutan panen terlama (FIFO), lalu perbarui angka stok akhir.",
        },
      ],
    },
    admin: {
      title: "Admin & Pemerintah Desa",
      summary:
        "Mengawasi transparansi seluruh transaksi lumbung desa, mengelola akun anggota dan pengelola, serta menyiapkan laporan untuk musyawarah desa.",
      perms: [
        ["Akses laporan agregat desa", "Diizinkan penuh"],
        ["Kelola peran & anggota", "Diizinkan penuh"],
        ["Audit stok opname & revisi", "Jejak tercatat"],
      ],
      steps: [
        {
          num: "01",
          title: "Daftarkan anggota & pengelola",
          text: "Tetapkan hak akses tiga peran terpisah agar tanggung jawab pencatatan dan pemeriksaan tetap jelas.",
        },
        {
          num: "02",
          title: "Tinjau arus keluar-masuk bulanan",
          text: "Cocokkan total setoran, penarikan, dan saldo bersih tiap dusun untuk menjaga kesiapan cadangan pangan desa.",
        },
        {
          num: "03",
          title: "Sajikan laporan ke warga",
          text: "Bawa rekap kondisi ruang simpan dan riwayat koreksi ke rapat evaluasi kelompok tani dan musyawarah desa.",
        },
      ],
    },
  },
};
