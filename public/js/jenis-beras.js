(() => {
  const byId = id => document.getElementById(id);
  const form = byId('form-beras');
  const filters = byId('filter-beras');
  const rows = byId('tbody-beras');
  const notice = byId('alert-beras');
  const endpoint = '/api/jenis-beras';
  const format = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 });
  const percent = item => format.format(item.default_yield_rate * 100);
  let revision = 0;

  function message(text, error = false) {
    notice.className = 'p-3 rounded-md text-body-md ' + (error
      ? 'bg-error-container text-on-error-container'
      : 'bg-primary-container text-on-primary-container');
    notice.textContent = text;
    notice.hidden = !text;
  }

  function errorText(error) {
    const data = error.response?.data;
    if (error.response?.status === 401) return 'Sesi tidak valid. Silakan masuk kembali.';
    if (data?.errors) return Object.values(data.errors).flat().join(' ');
    return data?.message || 'Tidak dapat terhubung ke server. Periksa koneksi lalu coba lagi.';
  }

  function placeholder(text) {
    rows.replaceChildren();
    const cell = rows.insertRow().insertCell();
    cell.colSpan = 5;
    cell.textContent = text;
    byId('count').textContent = '';
  }

  function render(item) {
    const row = rows.insertRow();
    const headings = rows.closest('table').tHead.rows[0].cells;
    function cell(text, style = '') {
      const td = row.insertCell();
      td.dataset.label = headings[td.cellIndex].textContent;
      td.className = style;
      td.textContent = text;
      return td;
    }
    cell(item.kode_jenis, 'font-mono break-words');
    cell(item.nama_jenis, 'font-semibold break-words');
    cell(item.kualitas);
    cell(percent(item) + '%', 'text-right tabular-nums');
    const actions = cell('', 'text-right');
    const group = document.createElement('div');
    group.className = 'flex flex-wrap gap-2 justify-end';
    actions.append(group);

    function button(label, action, danger = false) {
      const control = document.createElement('button');
      control.type = 'button';
      control.textContent = label;
      control.setAttribute('aria-label', label + ' ' + item.nama_jenis);
      control.className = 'px-2.5 py-1 border rounded-DEFAULT font-label text-label-md ' +
        (danger ? 'border-error/30 text-error hover:bg-error-container' : 'text-primary hover:bg-surface-container');
      control.onclick = async () => {
        control.disabled = true;
        try {
          await action();
        } catch (error) {
          message(errorText(error), true);
        } finally {
          control.disabled = false;
        }
      };
      group.append(control);
    }

    button('Detail', async () => {
      const { data } = await axios.get(endpoint + '/' + item.id);
      const variety = data.data;
      byId('detail-title').textContent = variety.nama_jenis;
      byId('detail-quality').textContent = variety.kode_jenis + ' · ' + variety.kualitas;
      byId('detail-rate').textContent = 'Rendemen ' + percent(variety) + '% · sekitar ' +
        percent(variety) + ' kg beras per 100 kg gabah.';
      byId('detail-note').textContent = variety.keterangan || 'Belum ada keterangan.';
      byId('detail-beras').showModal();
    });
    if (!form) return;
    button('Edit', () => {
      message('');
      byId('form-error').hidden = true;
      byId('beras_id').value = item.id;
      byId('kode_jenis').value = item.kode_jenis;
      byId('nama_jenis').value = item.nama_jenis;
      byId('mutu_beras').value = item.kualitas;
      byId('rendemen').value = (item.default_yield_rate * 100).toFixed(2);
      byId('keterangan').value = item.keterangan || '';
      byId('beras-form-title').textContent = 'Ubah Jenis Beras';
      byId('btn-submit-beras').textContent = 'Simpan Perubahan';
      byId('btn-batal-beras').hidden = false;
      byId('kode_jenis').focus();
    });
    button('Hapus', async () => {
      if (!confirm('Hapus varietas ' + item.nama_jenis + '?')) return;
      const { data } = await axios.delete(endpoint + '/' + item.id);
      if (byId('beras_id').value === String(item.id)) resetForm();
      message(data.message);
      await load();
    }, true);
  }

  async function load() {
    const current = ++revision;
    placeholder('Memuat varietas…');
    try {
      const { data } = await axios.get(endpoint, {
        params: { search: byId('search').value.trim(), mutu: byId('filter-mutu').value }
      });
      if (current !== revision) return;
      if (!data.data.length) return placeholder('Tidak ada varietas yang sesuai.');
      rows.replaceChildren();
      byId('count').textContent = '(' + data.data.length + ')';
      data.data.forEach(render);
    } catch (error) {
      if (current === revision) placeholder(errorText(error));
    }
  }

  function resetForm() {
    form.reset();
    byId('beras_id').value = '';
    byId('btn-batal-beras').hidden = true;
    byId('beras-form-title').textContent = 'Tambah Jenis Beras';
    byId('btn-submit-beras').textContent = 'Simpan Jenis Beras';
    byId('form-error').hidden = true;
  }

  if (form) {
    byId('btn-batal-beras').onclick = resetForm;
    form.onsubmit = async event => {
      event.preventDefault();
      const id = byId('beras_id').value;
      const errorBox = byId('form-error');
      const submit = byId('btn-submit-beras');
      if (submit.disabled) return;
      const rate = byId('rendemen').valueAsNumber;
      const payload = {
        kode_jenis: byId('kode_jenis').value.trim(),
        nama_jenis: byId('nama_jenis').value.trim(),
        kualitas: byId('mutu_beras').value,
        default_yield_rate: Number.isFinite(rate) ? Number((rate / 100).toFixed(10)) : null,
        keterangan: byId('keterangan').value.trim() || null
      };
      message('');
      errorBox.hidden = true;
      submit.disabled = true;
      rows.inert = true;
      byId('btn-batal-beras').disabled = true;
      try {
        const { data } = id ? await axios.put(endpoint + '/' + id, payload) : await axios.post(endpoint, payload);
        resetForm();
        message(data.message);
        filters.reset();
      } catch (error) {
        errorBox.textContent = errorText(error);
        errorBox.hidden = false;
      } finally {
        submit.disabled = false;
        rows.inert = false;
        byId('btn-batal-beras').disabled = false;
      }
    };
  }

  filters.onsubmit = event => { event.preventDefault(); message(''); load(); };
  filters.onreset = () => queueMicrotask(load);
  byId('filter-mutu').onchange = () => { message(''); load(); };
  load();
})();
