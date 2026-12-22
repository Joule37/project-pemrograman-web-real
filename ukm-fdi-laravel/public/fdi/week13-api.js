(() => {
    'use strict';
    const apiBase = `${window.location.origin}/api`;
    const $ = (id) => document.getElementById(id);
    const tokenKey = 'ukmfdi_week13_jwt';
    let programs = [];

    const message = (text, type = '') => {
        const el = $('w13Message');
        if (!el) return;
        el.textContent = text;
        el.className = `week13-message ${type}`.trim();
    };
    const headers = (withAuth = false) => {
        const result = { Accept: 'application/json' };
        if (withAuth) {
            const token = sessionStorage.getItem(tokenKey);
            if (token) result.Authorization = `Bearer ${token}`;
        }
        return result;
    };
    async function request(url, options = {}) {
        const response = await fetch(url, options);
        const data = await response.json().catch(() => ({}));
        if (!response.ok) {
            const validation = data.errors ? Object.values(data.errors).flat().join(' ') : '';
            throw new Error(validation || data.message || `Request gagal (${response.status})`);
        }
        return data;
    }
    function updateAuthStatus() {
        const loggedIn = Boolean(sessionStorage.getItem(tokenKey));
        $('w13AuthStatus').textContent = loggedIn ? 'JWT aktif · protected API siap' : 'Belum login';
        $('w13AuthStatus').classList.toggle('active', loggedIn);
    }
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (char) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]));
    }
    function renderPrograms() {
        const rows = $('w13ProgramRows');
        $('w13Count').textContent = `${programs.length} program`;
        if (!programs.length) {
            rows.innerHTML = '<tr><td colspan="5">Belum ada data program dari API.</td></tr>';
            return;
        }
        rows.innerHTML = programs.map((program) => `<tr>
            <td><strong>${escapeHtml(program.title)}</strong>${program.image_url ? `<img class="week13-thumb" src="${escapeHtml(program.image_url)}" alt="Gambar ${escapeHtml(program.title)}">` : ''}</td>
            <td>${escapeHtml(program.division)}</td><td>${escapeHtml(program.date)}</td><td>${escapeHtml(program.status)}</td>
            <td class="week13-actions"><button type="button" data-edit="${program.id}">Edit</button><button type="button" data-delete="${program.id}">Hapus</button></td>
        </tr>`).join('');
    }
    async function loadPrograms() {
        try {
            message('Mengambil data dari GET /api/programs…');
            const result = await request(`${apiBase}/programs`);
            programs = result.data || [];
            renderPrograms();
            message(`Berhasil memuat ${programs.length} program dari Laravel API.`, 'success');
        } catch (error) { message(`Gagal mengambil data: ${error.message}`, 'error'); }
    }
    async function login() {
        try {
            const result = await request(`${apiBase}/login`, {
                method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ email: $('w13Email').value, password: $('w13Password').value })
            });
            sessionStorage.setItem(tokenKey, result.access_token);
            updateAuthStatus();
            message('Login berhasil. JWT disimpan pada sessionStorage dan akan dikirim sebagai Bearer token.', 'success');
        } catch (error) { message(`Login gagal: ${error.message}`, 'error'); }
    }
    function resetForm() {
        $('w13ProgramForm').reset();
        $('w13ProgramId').value = '';
        $('w13FormTitle').textContent = 'Tambah Program melalui API';
        $('w13Submit').textContent = 'Simpan Program';
    }
    function editProgram(id) {
        const p = programs.find((item) => Number(item.id) === Number(id));
        if (!p) return;
        $('w13ProgramId').value = p.id;
        $('w13Title').value = p.title;
        $('w13Division').value = p.division;
        $('w13Date').value = String(p.date).slice(0, 10);
        $('w13Status').value = p.status;
        $('w13Location').value = p.location;
        $('w13Description').value = p.description;
        $('w13FormTitle').textContent = `Edit Program #${p.id}`;
        $('w13Submit').textContent = 'Update Program';
        $('w13ProgramForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    async function saveProgram(event) {
        event.preventDefault();
        if (!sessionStorage.getItem(tokenKey)) {
            message('Silakan login terlebih dahulu untuk menggunakan Create atau Update.', 'error');
            return;
        }
        const id = $('w13ProgramId').value;
        const formData = new FormData();
        ['title', 'division', 'date', 'status', 'location', 'description'].forEach((name) => {
            const field = $( `w13${name[0].toUpperCase()}${name.slice(1)}` );
            formData.append(name, field.value);
        });
        const image = $('w13Image').files[0];
        if (image) formData.append('image', image);
        const url = id ? `${apiBase}/programs/${id}` : `${apiBase}/programs`;
        if (id) formData.append('_method', 'PUT');
        try {
            const result = await request(url, { method: 'POST', headers: headers(true), body: formData });
            message(result.message || 'Data berhasil disimpan.', 'success');
            resetForm();
            await loadPrograms();
        } catch (error) { message(`Gagal menyimpan data: ${error.message}`, 'error'); }
    }
    async function deleteProgram(id) {
        if (!sessionStorage.getItem(tokenKey)) {
            message('Silakan login terlebih dahulu untuk menghapus program.', 'error');
            return;
        }
        if (!window.confirm('Yakin ingin menghapus program ini?')) return;
        try {
            const result = await request(`${apiBase}/programs/${id}`, { method: 'DELETE', headers: headers(true) });
            message(result.message || 'Program berhasil dihapus.', 'success');
            await loadPrograms();
        } catch (error) { message(`Gagal menghapus data: ${error.message}`, 'error'); }
    }

    document.addEventListener('DOMContentLoaded', () => {
        $('w13Refresh')?.addEventListener('click', loadPrograms);
        $('w13Login')?.addEventListener('click', login);
        $('w13Logout')?.addEventListener('click', () => { sessionStorage.removeItem(tokenKey); updateAuthStatus(); message('Token dihapus dari sessionStorage.'); });
        $('w13ProgramForm')?.addEventListener('submit', saveProgram);
        $('w13Cancel')?.addEventListener('click', resetForm);
        $('w13ProgramRows')?.addEventListener('click', (event) => {
            const edit = event.target.closest('[data-edit]');
            const del = event.target.closest('[data-delete]');
            if (edit) editProgram(edit.dataset.edit);
            if (del) deleteProgram(del.dataset.delete);
        });
        updateAuthStatus();
        loadPrograms();
    });
})();
