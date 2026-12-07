<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Platform Crowdfunding & Donasi Sosial</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans">

    <!-- Navbar -->
    <nav class="bg-emerald-600 text-white shadow-md">
        <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold tracking-wide">BantuSesama API</h1>
            <div id="auth-area" class="flex items-center gap-3 text-sm">
                <button onclick="openLoginModal()" class="bg-white text-emerald-700 font-semibold px-4 py-1.5 rounded-lg hover:bg-emerald-50">
                    Login Admin / Fundraiser
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 py-8">
        <!-- Form Buat Kampanye (Muncul hanya jika sudah login sebagai Fundraiser/Admin) -->
        <section id="create-campaign-section" class="hidden bg-white p-6 rounded-xl shadow-sm border border-slate-200 mb-8">
            <h2 class="text-lg font-bold mb-4 text-emerald-700">Buat Galang Dana Baru</h2>
            <form id="campaign-form" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Judul Kampanye</label>
                    <input type="text" id="camp-title" required class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="Contoh: Bantuan Pendidikan Anak Pesisir">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Kategori</label>
                    <select id="camp-category" required class="w-full border rounded-lg px-3 py-2 text-sm"></select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Target Dana (Rp)</label>
                    <input type="number" id="camp-target" required min="100000" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="10000000">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Batas Waktu</label>
                    <input type="date" id="camp-deadline" required class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Deskripsi Lengkap</label>
                    <textarea id="camp-desc" required rows="2" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="Jelaskan tujuan penggalangan dana..."></textarea>
                </div>
                <div class="md:col-span-2 flex justify-end">
                    <button type="submit" class="bg-emerald-600 text-white px-5 py-2 rounded-lg text-sm font-semibold hover:bg-emerald-700">
                        Simpan Kampanye (Status: Pending)
                    </button>
                </div>
            </form>
        </section>

        <!-- Daftar Kampanye Aktif -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-slate-800">Kampanye Donasi Aktif</h2>
            <button onclick="loadCampaigns()" class="text-sm text-emerald-600 hover:underline">Refresh Data</button>
        </div>

        <div id="campaign-list" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <p class="text-slate-500">Memuat data kampanye...</p>
        </div>
    </main>

    <!-- Modal Donasi -->
    <div id="donate-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
            <h3 id="donate-modal-title" class="text-lg font-bold mb-4">Kirim Donasi</h3>
            <form id="donate-form" class="space-y-4">
                <input type="hidden" id="donate-campaign-id">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Donatur</label>
                    <input type="text" id="donor-name" required class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="Hamba Allah / Nama Anda">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nominal Donasi (Min Rp 10.000)</label>
                    <input type="number" id="donor-amount" required min="10000" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="50000">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Doa / Pesan Dukungan</label>
                    <textarea id="donor-message" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="Semoga bermanfaat..."></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('donate-modal')" class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-lg">Batal</button>
                    <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-emerald-700">Kirim & Konfirmasi Bayar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Login -->
    <div id="login-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-sm w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold mb-1">Login Akun</h3>
            <p class="text-xs text-slate-500 mb-4">Default: fundraiser@example.com / password123</p>
            <form id="login-form" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" id="login-email" required value="fundraiser@example.com" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Password</label>
                    <input type="password" id="login-password" required value="password123" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('login-modal')" class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-lg">Batal</button>
                    <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-emerald-700">Masuk</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Transparansi -->
    <div id="transparency-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold mb-3">Laporan Transparansi Dana</h3>
            <div id="transparency-content" class="text-sm space-y-3"></div>
            <div class="flex justify-end mt-5">
                <button onclick="closeModal('transparency-modal')" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        const API_URL = '/api';
        let authToken = localStorage.getItem('token') || null;
        let currentUser = JSON.parse(localStorage.getItem('user') || 'null');

        const formatRupiah = (angka) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(angka);

        function updateAuthUI() {
            const authArea = document.getElementById('auth-area');
            const createSection = document.getElementById('create-campaign-section');

            if (authToken && currentUser) {
                authArea.innerHTML = `
                    <span>Halo, <strong>${currentUser.name}</strong> (${currentUser.role})</span>
                    <button onclick="logout()" class="bg-red-500 text-white px-3 py-1.5 rounded-lg hover:bg-red-600">Logout</button>
                `;
                if (currentUser.role === 'fundraiser' || currentUser.role === 'admin') {
                    createSection.classList.remove('hidden');
                    loadCategories();
                }
            } else {
                authArea.innerHTML = `
                    <button onclick="openModal('login-modal')" class="bg-white text-emerald-700 font-semibold px-4 py-1.5 rounded-lg hover:bg-emerald-50">
                        Login Admin / Fundraiser
                    </button>
                `;
                createSection.classList.add('hidden');
            }
        }

        async function loadCategories() {
            const res = await fetch(`${API_URL}/categories`);
            const json = await res.json();
            const select = document.getElementById('camp-category');
            select.innerHTML = json.data.map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');
        }

        async function loadCampaigns() {
            const res = await fetch(`${API_URL}/campaigns`);
            const json = await res.json();
            const container = document.getElementById('campaign-list');

            if (json.data.length === 0) {
                container.innerHTML = `<p class="text-slate-500">Belum ada kampanye aktif.</p>`;
                return;
            }

            container.innerHTML = json.data.map(camp => {
                const percent = Math.min(100, Math.round((camp.collected_amount / camp.target_amount) * 100));
                return `
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xs font-semibold bg-emerald-100 text-emerald-700 px-2.5 py-0.5 rounded-full">${camp.category?.name || 'Umum'}</span>
                                <span class="text-xs text-slate-400">Deadline: ${camp.deadline}</span>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800 mb-2">${camp.title}</h3>
                            <p class="text-sm text-slate-600 mb-4">${camp.description}</p>
                        </div>

                        <div>
                            <div class="w-full bg-slate-200 rounded-full h-2.5 mb-2">
                                <div class="bg-emerald-600 h-2.5 rounded-full" style="width: ${percent}%"></div>
                            </div>
                            <div class="flex justify-between text-xs text-slate-600 mb-4">
                                <span>Terkumpul: <strong class="text-emerald-700">${formatRupiah(camp.collected_amount)}</strong></span>
                                <span>Target: ${formatRupiah(camp.target_amount)} (${percent}%)</span>
                            </div>

                            <div class="flex gap-2">
                                <button onclick="openDonateModal(${camp.id}, '${camp.title.replace(/'/g, "\\'")}')" class="flex-1 bg-emerald-600 text-white py-2 rounded-lg text-sm font-semibold hover:bg-emerald-700">
                                    Donasi Sekarang
                                </button>
                                <button onclick="showTransparency(${camp.id})" class="px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-700 hover:bg-slate-100">
                                    Transparansi
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Submit Donasi + Otomatis Konfirmasi Pembayaran ke API
        document.getElementById('donate-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const campaignId = document.getElementById('donate-campaign-id').value;
            const payload = {
                donor_name: document.getElementById('donor-name').value,
                amount: document.getElementById('donor-amount').value,
                message: document.getElementById('donor-message').value,
            };

            const res = await fetch(`${API_URL}/campaigns/${campaignId}/donate`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(payload)
            });
            const json = await res.json();

            if (res.ok) {
                // Simulasi konfirmasi pembayaran langsung sukses
                await fetch(`${API_URL}/donations/${json.data.id}/confirm`, {
                    method: 'PATCH',
                    headers: { 'Accept': 'application/json' }
                });
                alert('Terima kasih! Donasi berhasil disimpan dan saldo kampanye diperbarui.');
                closeModal('donate-modal');
                document.getElementById('donate-form').reset();
                loadCampaigns();
            } else {
                alert(json.message || 'Gagal mengirim donasi.');
            }
        });

        // Submit Buat Kampanye Baru
        document.getElementById('campaign-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const payload = {
                title: document.getElementById('camp-title').value,
                category_id: document.getElementById('camp-category').value,
                target_amount: document.getElementById('camp-target').value,
                deadline: document.getElementById('camp-deadline').value,
                description: document.getElementById('camp-desc').value,
            };

            const res = await fetch(`${API_URL}/campaigns`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${authToken}`
                },
                body: JSON.stringify(payload)
            });
            const json = await res.json();

            if (res.ok) {
                alert(json.message + ' (Silakan setujui lewat endpoint /api/campaigns/' + json.data.id + '/verify agar tayang)');
                document.getElementById('campaign-form').reset();
            } else {
                alert(json.message || 'Gagal membuat kampanye.');
            }
        });

        // Login API
        document.getElementById('login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const res = await fetch(`${API_URL}/login`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    email: document.getElementById('login-email').value,
                    password: document.getElementById('login-password').value
                })
            });
            const json = await res.json();

            if (res.ok) {
                authToken = json.access_token;
                currentUser = json.user;
                localStorage.setItem('token', authToken);
                localStorage.setItem('user', JSON.stringify(currentUser));
                closeModal('login-modal');
                updateAuthUI();
            } else {
                alert(json.message || 'Login gagal');
            }
        });

        function logout() {
            authToken = null;
            currentUser = null;
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            updateAuthUI();
        }

        async function showTransparency(campaignId) {
            const res = await fetch(`${API_URL}/campaigns/${campaignId}/transparency`);
            const json = await res.json();
            const sum = json.data.financial_summary;

            document.getElementById('transparency-content').innerHTML = `
                <div class="bg-slate-50 p-4 rounded-lg border space-y-1">
                    <p><strong>Kampanye:</strong> ${json.data.title}</p>
                    <p><strong>Dana Terkumpul:</strong> ${formatRupiah(sum.collected_amount)}</p>
                    <p><strong>Total Dicairkan:</strong> ${formatRupiah(sum.total_withdrawn)}</p>
                    <p class="text-emerald-700 font-bold">Sisa Saldo: ${formatRupiah(sum.remaining_balance)}</p>
                </div>
                <p class="font-semibold pt-2">Riwayat Pencairan Dana:</p>
                ${json.data.disbursement_history.length === 0
                    ? '<p class="text-slate-500 text-xs">Belum ada pencairan dana yang disetujui.</p>'
                    : json.data.disbursement_history.map(w => `
                        <div class="border-l-2 border-emerald-500 pl-3 py-1">
                            <p class="font-medium">${formatRupiah(w.amount)}</p>
                            <p class="text-xs text-slate-600">${w.description}</p>
                        </div>
                    `).join('')
                }
            `;
            openModal('transparency-modal');
        }

        function openDonateModal(id, title) {
            document.getElementById('donate-campaign-id').value = id;
            document.getElementById('donate-modal-title').innerText = 'Donasi: ' + title;
            openModal('donate-modal');
        }

        const openModal = (id) => document.getElementById(id).classList.remove('hidden');
        const closeModal = (id) => document.getElementById(id).classList.add('hidden');

        updateAuthUI();
        loadCampaigns();
    </script>
</body>
</html>