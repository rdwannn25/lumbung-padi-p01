(() => {
  const byId = id => document.getElementById(id);
  const farmer = Boolean(byId('deposits'));
  const table = byId(farmer ? 'deposits' : 'tabel-rekap');
  const chart = byId(farmer ? 'chart-petani' : 'chart-lumbung');
  const numbers = new Intl.NumberFormat('id-ID', {maximumFractionDigits: 2});
  const kg = value => value == null ? '—' : numbers.format(value) + ' kg';
  const write = (id, value) => { if (byId(id)) byId(id).textContent = value ?? '—'; };
  const labels = farmer ? ['Gabah','Beras'] : ['Masuk','Keluar'];
  function showStatus(id, label, tone) {
    const node = byId(id);
    if (!node) return;
    node.classList.remove('text-primary', 'text-secondary', 'text-error', 'text-on-surface-variant');
    node.classList.add(tone || 'text-on-surface-variant');
    write(id, label);
  }
  function plot(points) {
    chart.replaceChildren();
    if (!points.length) {
      chart.textContent = farmer ? 'Belum ada hasil giling.' : 'Tidak ada pergerakan beras pada periode ini.';
      return;
    }
    const max = Math.max(1, ...points.flatMap(p => p.values));
    points.forEach(point => {
      const row = document.createElement('div');
      const label = document.createElement('span');
      label.textContent = point.name;
      row.append(label);
      point.values.forEach((value, index) => {
        const line = document.createElement('div');
        const bar = document.createElement('i');
        bar.className = (farmer ? index === 1 : index === 0) ? 'bg-primary' : 'bg-secondary';
        bar.style.width = (100 * Number(value) / max) + '%';
        line.append(bar);
        const amount = document.createElement('span');
        amount.textContent = labels[index] + ' ' + numbers.format(value);
        row.append(line,amount);
      });
      chart.append(row);
    });
  }
  function addRow(values) {
    const row = table.insertRow();
    values.forEach((value,index) => {
      const cell = row.insertCell();
      cell.dataset.label = table.closest("table").tHead.rows[0].cells[index].textContent;
      cell.textContent = value ?? '—';
      if (index >= 2 && index < values.length - 1) cell.className = 'text-right whitespace-nowrap';
    });
  }
  function deposits(payload) {
    const m = payload.farmer_metrics;
    write('petani-total-gabah',kg(m.total_gabah_kg));
    write('petani-saldo-beras',kg(m.rice_balance_kg));
    write('taken',kg(m.total_rice_withdrawn_kg));
    write('times',m.withdrawal_count + ' kali penarikan');
    write('yield','Rendemen rata-rata ' + numbers.format(m.average_yield_pct) + '%');
    showStatus('last', m.last_deposit_status, {
      verified: 'text-primary', pending: 'text-secondary', rejected: 'text-error'
    }[m.last_deposit_code]);
    write('warehouse',m.last_deposit_subtitle);
    payload.data.slice().sort((a,b) => String(b.deposit_date).localeCompare(String(a.deposit_date)) || b.id - a.id).slice(0,3).forEach(item => {
      const milled = item.status === 'Selesai Digiling';
      addRow([item.deposit_date?.slice(0,10),item.jenis_beras?.nama_jenis,
        kg(milled ? item.actual_gabah_kg : item.estimated_gabah_kg),
        milled ? kg(item.rice_yield_kg) : '—',item.status]);
    });
    plot(payload.farmer_chart_series.filter(x => x.status === 'Selesai Digiling')
      .slice(-6).map(x => ({name:x.date,values:[x.gabah_kg,x.beras_kg]})));
  }
  function inventory(payload) {
    const ind = payload.indikator;
    write('ind-total-stok',kg(ind.total_sisa_stok_kg));
    byId('ind-gudang-kritis').classList.toggle('text-error',ind.jumlah_gudang_kritis > 0);
    write('ind-gudang-kritis',ind.jumlah_gudang_kritis + ' dari ' + ind.total_gudang);
    write('ind-masuk',kg(ind.total_penerimaan_kg));
    write('ind-keluar',kg(byId('members') ? ind.total_penyaluran_warga_kg : ind.total_penyaluran_kg));
    showStatus('food', ind.ketahanan_status, {
      Aman: 'text-primary', Waspada: 'text-secondary', Kritis: 'text-error'
    }[ind.ketahanan_status]);
    write('members',ind.registered_farmers_count);
    write('groups',ind.poktan_count + ' kelompok tani');
    write('families',ind.total_kk_penerima + ' keluarga penerima');
    payload.rekap_gudang.forEach(g => {
      addRow([g.kode_gudang,g.nama_gudang,kg(g.stok_awal),kg(g.total_masuk_periode),
        kg(g.total_keluar_periode),kg(g.sisa_stok),kg(g.batas_minimum),
        g.di_bawah_minimum ? 'Di bawah batas' : 'Aman']);
      table.lastElementChild.lastElementChild.className = g.di_bawah_minimum ? 'text-error' : 'text-primary';
    });
    plot(payload.chart_series.map(x => ({name:x.label,values:[x.masuk_kg,x.keluar_kg]})));
  }
  let revision = 0;
  window.muatRekap = async () => {
    const current = ++revision;
    const start = byId('tanggal_awal')?.value;
    const end = byId('tanggal_akhir')?.value;
    table.replaceChildren();
    chart.replaceChildren();
    document.querySelectorAll('article [id]').forEach(element => element.textContent = '—');
    if (start && end && start > end) {
      write('status-data','Tanggal awal tidak boleh melewati tanggal akhir.');
      return;
    }
    write('status-data','Memuat data…');
    try {
      const response = farmer ? await axios.get('/api/setoran-gabah') :
        await axios.get('/api/rekap',{params:{tanggal_awal:start,tanggal_akhir:end}});
      if (current !== revision) return;
      if (farmer) deposits(response.data);
      else inventory(response.data);
      if (!table.rows.length) {
        const cell = table.insertRow().insertCell();
        cell.colSpan = farmer ? 5 : 8;
        cell.textContent = farmer ? 'Belum ada setoran.' : 'Belum ada gudang.';
      }
      write('status-data','');
    } catch (error) {
      if (current !== revision) return;
      write('status-data',error.response?.status === 401 ? 'Sesi berakhir. Silakan masuk kembali.' : 'Data tidak dapat dimuat. Periksa koneksi lalu muat ulang halaman.');
    }
  };
  window.muatRekap();
})();
