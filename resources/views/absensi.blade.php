<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Absensi Karyawan OS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/vue@3.4.38/dist/vue.global.prod.js"></script>
    <style>
        :root {
            --y: #FFCC00;
            --y-dark: #E0A800;
            --y-soft: #FFF8D6;
            --ink: #2B2300;
        }
        [v-cloak] { display: none; }
        body { background: var(--y-soft); color: var(--ink); }

        .hero {
            background: linear-gradient(135deg, #FFE24D 0%, #FFCC00 55%, #F5A800 100%);
            border-radius: 0 0 28px 28px;
            padding: 1.5rem 1rem 2.8rem;
            text-align: center;
            box-shadow: 0 6px 18px rgba(224, 168, 0, .35);
        }
        .hero h1 { font-weight: 800; margin: 0; color: var(--ink); }
        .hero small { color: #5c4a00; font-weight: 500; }

        .main { max-width: 900px; margin-top: -1.8rem; }
        .card { border: 0; border-radius: 18px; box-shadow: 0 6px 20px rgba(43, 35, 0, .10); }

        .tab-btn {
            border: 2px solid var(--y-dark);
            background: #fff;
            color: var(--ink);
            font-weight: 700;
            border-radius: 14px;
            padding: .7rem;
        }
        .tab-btn.active { background: var(--y); border-color: var(--y); box-shadow: 0 3px 10px rgba(224, 168, 0, .45); }

        .clock {
            font-size: 2.4rem; font-weight: 800;
            font-variant-numeric: tabular-nums;
            background: var(--y-soft);
            border-radius: 14px;
            padding: .4rem 1rem;
            display: inline-block;
        }

        .form-select:focus, .form-control:focus {
            border-color: var(--y-dark);
            box-shadow: 0 0 0 .25rem rgba(255, 204, 0, .35);
        }
        .site-box {
            background: var(--y-soft);
            border-left: 5px solid var(--y);
            border-radius: 10px;
            padding: .6rem .9rem;
        }

        .btn-absen { padding: 1rem; font-size: 1.15rem; font-weight: 800; border-radius: 14px; letter-spacing: .5px; }
        .btn-masuk { background: var(--y); color: var(--ink); border: 2px solid var(--y-dark); }
        .btn-masuk:hover, .btn-masuk:active { background: var(--y-dark); color: var(--ink); border-color: var(--y-dark); }
        .btn-pulang { background: var(--ink); color: var(--y); border: 2px solid var(--ink); }
        .btn-pulang:hover, .btn-pulang:active { background: #463a00; color: #FFE24D; border-color: #463a00; }
        .btn-reset { border: 2px solid var(--y-dark); color: var(--ink); font-weight: 600; background: #fff; }
        .btn-reset:hover { background: var(--y-soft); color: var(--ink); }

        .table thead th { background: var(--y); color: var(--ink); border: 0; white-space: nowrap; }
        .table-striped > tbody > tr:nth-of-type(odd) > * { --bs-table-bg-type: var(--y-soft); }
        .badge-in { background: var(--y); color: var(--ink); font-size: .95rem; }
        .badge-out { background: var(--ink); color: var(--y); font-size: .95rem; }
        .badge-wait { background: #fff; color: #8a6a00; border: 1px solid var(--y-dark); }
    </style>
</head>
<body>

<div id="app" v-cloak>

    <div class="hero">
        <h1 class="h4">Absensi Karyawan Outsourcing</h1>
        <small>@{{ today }}</small>
    </div>

    <div class="container main pb-4">

        <div class="d-flex gap-2 mb-3">
            <button class="tab-btn flex-fill" :class="{ active: tab === 'absen' }" @click="tab = 'absen'">
                Absen
            </button>
            <button class="tab-btn flex-fill" :class="{ active: tab === 'riwayat' }" @click="openRiwayat">
                Riwayat &amp; Rekap
            </button>
        </div>

        <!-- TAB ABSEN -->
        <div v-if="tab === 'absen'" class="card">
            <div class="card-body p-3 p-md-4">
                <div class="text-center mb-3">
                    <div class="clock">@{{ clock }}</div>
                    <div><small class="text-muted">Jam perangkat. Pencatatan memakai waktu server</small></div>
                </div>

                <label class="form-label fw-semibold">Pilih Karyawan</label>
                <select class="form-select form-select-lg mb-3" v-model="selectedId">
                    <option value="">-- Pilih nama --</option>
                    <option v-for="e in employees" :key="e.id" :value="e.id">
                        @{{ e.code }} - @{{ e.name }}
                    </option>
                </select>

                <div v-if="selected" class="site-box mb-3">
                    <small class="text-muted d-block">Lokasi penempatan (site)</small>
                    <strong>@{{ selected.site }}</strong>
                </div>

                <div v-if="alert" class="alert" :class="'alert-' + alert.type" role="alert">
                    @{{ alert.text }}
                </div>

                <div class="row g-2 mt-1">
                    <div class="col-12 col-md-6">
                        <button class="btn btn-absen btn-masuk w-100" :disabled="loading"
                                @click="submit('check-in')">ABSEN MASUK</button>
                    </div>
                    <div class="col-12 col-md-6">
                        <button class="btn btn-absen btn-pulang w-100" :disabled="loading"
                                @click="submit('check-out')">ABSEN PULANG</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB RIWAYAT -->
        <div v-if="tab === 'riwayat'" class="card">
            <div class="card-body p-3 p-md-4">
                <div class="row g-2 mb-3">
                    <div class="col-12 col-md-4">
                        <label class="form-label mb-1 fw-semibold">Tanggal</label>
                        <input type="date" class="form-control" v-model="filters.date" @change="fetchRows">
                    </div>
                    <div class="col-12 col-md-5">
                        <label class="form-label mb-1 fw-semibold">Site</label>
                        <select class="form-select" v-model="filters.site" @change="fetchRows">
                            <option value="">Semua site</option>
                            <option v-for="s in sites" :key="s" :value="s">@{{ s }}</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 d-flex align-items-end">
                        <button class="btn btn-reset w-100" @click="resetFilter">Reset</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th>No</th><th>Nama</th><th>Site</th><th>Tanggal</th>
                            <th>Jam Masuk</th><th>Jam Pulang</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-if="rows.length === 0">
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data absensi.</td>
                        </tr>
                        <tr v-for="(r, i) in rows" :key="r.id">
                            <td>@{{ i + 1 }}</td>
                            <td class="text-nowrap">@{{ r.name }}<br><small class="text-muted">@{{ r.code }}</small></td>
                            <td>@{{ r.site }}</td>
                            <td class="text-nowrap">@{{ formatDate(r.date) }}</td>
                            <td><span class="badge badge-in">@{{ r.check_in }}</span></td>
                            <td>
                                <span v-if="r.check_out" class="badge badge-out">@{{ r.check_out }}</span>
                                <span v-else class="badge badge-wait">Belum pulang</span>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <small class="text-muted d-block mt-2">Total: @{{ rows.length }} data</small>
            </div>
        </div>
    </div>
</div>

<script>
    const { createApp } = Vue;
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    createApp({
        data() {
            return {
                tab: 'absen',
                employees: [],
                selectedId: '',
                now: new Date(),
                alert: null,
                loading: false,
                rows: [],
                filters: { date: '', site: '' },
            };
        },
        computed: {
            sites() { return [...new Set(this.employees.map(e => e.site))]; },
            selected() { return this.employees.find(e => e.id === this.selectedId); },
            clock() { return this.now.toLocaleTimeString('id-ID'); },
            today() {
                return this.now.toLocaleDateString('id-ID', {
                    weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
                });
            },
        },
        watch: {
            selectedId() { this.alert = null; },
        },
        methods: {
            async api(url, options = {}) {
                const res = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    ...options,
                });
                return { ok: res.ok, data: await res.json() };
            },
            async fetchEmployees() {
                this.employees = (await this.api('/api/employees')).data;
            },
            async fetchRows() {
                const params = new URLSearchParams();
                if (this.filters.date) params.append('date', this.filters.date);
                if (this.filters.site) params.append('site', this.filters.site);
                this.rows = (await this.api('/api/attendance?' + params)).data;
            },
            async submit(type) {
                if (!this.selectedId) {
                    this.alert = { type: 'warning', text: 'Pilih karyawan terlebih dahulu.' };
                    return;
                }
                this.loading = true;
                try {
                    const { ok, data } = await this.api('/api/attendance/' + type, {
                        method: 'POST',
                        body: JSON.stringify({ employee_id: this.selectedId }),
                    });
                    this.alert = { type: ok ? 'success' : 'danger', text: data.message };
                } catch (e) {
                    this.alert = { type: 'danger', text: 'Terjadi kesalahan. Coba lagi.' };
                }
                this.loading = false;
            },
            openRiwayat() { this.tab = 'riwayat'; this.fetchRows(); },
            resetFilter() { this.filters = { date: '', site: '' }; this.fetchRows(); },
            formatDate(d) { const [y, m, day] = d.split('-'); return `${day}/${m}/${y}`; },
        },
        mounted() {
            this.fetchEmployees();
            setInterval(() => (this.now = new Date()), 1000);
        },
    }).mount('#app');
</script>
</body>
</html>