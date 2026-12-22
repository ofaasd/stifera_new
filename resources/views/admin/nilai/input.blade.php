@extends('layouts.default', ['CurrentPage' => $CurrentPage])

@section('local-css')
<style>
    .nilai-note {
        color: #dc3545;
        font-style: italic;
        font-size: 20px;
        line-height: 1.1;
    }
    .nilai-warning {
        color: #c80000;
        font-size: 30px;
        font-weight: 700;
        line-height: 1.1;
    }
    .nilai-mini-btn {
        width: 72px;
        margin-bottom: 4px;
    }
    .nilai-grade-summary {
        font-size: 28px;
        font-weight: 700;
        color: #0d2c64;
    }
    .nilai-input-cell {
        background: #e9ecef;
        border: 1px solid #ced4da;
        height: 34px;
        min-width: 90px;
        text-align: center;
    }
    .nilai-table th {
        font-weight: 700;
    }
</style>
@endsection

@section('content')
    <div class="content-body">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="mb-4 pb-3">
                        <a href="{{ url('master/nilai/jadwal/' . $jadwal->id_dosen) }}" class="btn btn-primary">
                            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Jadwal
                        </a>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fa fa-exclamation-circle me-1"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <div class="nilai-note">Silahkan Atur Persentase Tugas, UTS, dan UAS sebelum Input Nilai</div>
                                        <div class="nilai-warning">UPLOAD NILAI : (FORMAT EXCEL / CSV)</div>
                                    </div>
                                    <form action="{{ url('master/nilai/upload') }}" method="POST" enctype="multipart/form-data" class="d-flex align-items-center flex-wrap gap-2 mb-3">
                                        @csrf
                                        <input type="hidden" name="id_jadwal" value="{{ $jadwal->id }}">
                                        <input type="hidden" name="id_tahun" value="{{ $jadwal->id_tahun }}">
                                        <input type="hidden" name="id_dosen" value="{{ $jadwal->id_dosen }}">
                                        <input type="file" name="nilai_file" class="form-control" style="max-width: 280px;" accept=".csv,.txt,.xls,.xlsx" required>
                                        <button type="submit" class="btn btn-success">Upload</button>
                                        <a href="{{ url('master/nilai/template') }}" class="btn btn-info">Unduh Format</a>
                                    </form>

                                    @if(!$persentase)
                                        <div class="alert alert-warning">
                                            <i class="fa fa-exclamation-triangle me-1"></i>
                                            Presentase nilai di bawah masih menggunakan nilai default dan belum tersimpan di database. Silakan simpan terlebih dahulu jika ingin memakai presentase ini.
                                        </div>
                                    @endif

                                    <form action="{{ url('master/nilai/save-persentase') }}" method="POST" class="border-top pt-3" style="max-width: 520px;">
                                        @csrf
                                        <input type="hidden" name="id_jadwal" value="{{ $jadwal->id }}">
                                        <div class="d-flex align-items-center mb-2">
                                            <label class="me-2 mb-0" style="width: 220px;">Persentase Nilai Tugas :</label>
                                            <input id="pct_tugas" name="pct_tugas" type="number" class="form-control" value="{{ $persentase ? $persentase->ntugas : 30 }}" min="0" max="100" step="0.01" required>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <label class="me-2 mb-0" style="width: 220px;">Persentase Nilai UTS&nbsp;&nbsp;&nbsp;&nbsp;:</label>
                                            <input id="pct_uts" name="pct_uts" type="number" class="form-control" value="{{ $persentase ? $persentase->nuts : 35 }}" min="0" max="100" step="0.01" required>
                                        </div>
                                        <div class="d-flex align-items-center mb-3">
                                            <label class="me-2 mb-0" style="width: 220px;">Persentase Nilai UAS&nbsp;&nbsp;&nbsp;&nbsp;:</label>
                                            <input id="pct_uas" name="pct_uas" type="number" class="form-control" value="{{ $persentase ? $persentase->nuas : 35 }}" min="0" max="100" step="0.01" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </form>
                                </div>
                                <div class="col-lg-3">
                                    <h4 class="fw-bold mb-2">Publish</h4>
                                    <form method="POST" action="{{ url('master/nilai/publish-toggle') }}" class="d-inline-block">
                                        @csrf
                                        <input type="hidden" name="id_jadwal" value="{{ $jadwal->id }}">
                                        <input type="hidden" name="id_tahun" value="{{ $jadwal->id_tahun }}">
                                        <input type="hidden" name="id_dosen" value="{{ $jadwal->id_dosen }}">
                                        <input type="hidden" name="component" value="tugas">
                                        <button type="submit" class="btn {{ ($publishStatus['tugas'] ?? 0) == 1 ? 'btn-danger' : 'btn-success' }} text-white nilai-mini-btn">TGS</button>
                                    </form><br>
                                    <form method="POST" action="{{ url('master/nilai/publish-toggle') }}" class="d-inline-block">
                                        @csrf
                                        <input type="hidden" name="id_jadwal" value="{{ $jadwal->id }}">
                                        <input type="hidden" name="id_tahun" value="{{ $jadwal->id_tahun }}">
                                        <input type="hidden" name="id_dosen" value="{{ $jadwal->id_dosen }}">
                                        <input type="hidden" name="component" value="uts">
                                        <button type="submit" class="btn {{ ($publishStatus['uts'] ?? 0) == 1 ? 'btn-danger' : 'btn-success' }} text-white nilai-mini-btn">UTS</button>
                                    </form><br>
                                    <form method="POST" action="{{ url('master/nilai/publish-toggle') }}" class="d-inline-block">
                                        @csrf
                                        <input type="hidden" name="id_jadwal" value="{{ $jadwal->id }}">
                                        <input type="hidden" name="id_tahun" value="{{ $jadwal->id_tahun }}">
                                        <input type="hidden" name="id_dosen" value="{{ $jadwal->id_dosen }}">
                                        <input type="hidden" name="component" value="uas">
                                        <button type="submit" class="btn {{ ($publishStatus['uas'] ?? 0) == 1 ? 'btn-danger' : 'btn-success' }} text-white nilai-mini-btn">UAS</button>
                                    </form>
                                </div>
                                <div class="col-lg-3">
                                    <h4 class="fw-bold mb-2">Validasi</h4>
                                    <form method="POST" action="{{ url('master/nilai/validasi-toggle') }}" class="d-inline-block">
                                        @csrf
                                        <input type="hidden" name="id_jadwal" value="{{ $jadwal->id }}">
                                        <input type="hidden" name="id_tahun" value="{{ $jadwal->id_tahun }}">
                                        <input type="hidden" name="id_dosen" value="{{ $jadwal->id_dosen }}">
                                        <input type="hidden" name="component" value="tugas">
                                        <button type="submit" class="btn {{ ($validasiStatus['tugas'] ?? 0) == 1 ? 'btn-danger' : 'btn-success' }} text-white nilai-mini-btn">TGS</button>
                                    </form><br>
                                    <form method="POST" action="{{ url('master/nilai/validasi-toggle') }}" class="d-inline-block">
                                        @csrf
                                        <input type="hidden" name="id_jadwal" value="{{ $jadwal->id }}">
                                        <input type="hidden" name="id_tahun" value="{{ $jadwal->id_tahun }}">
                                        <input type="hidden" name="id_dosen" value="{{ $jadwal->id_dosen }}">
                                        <input type="hidden" name="component" value="uts">
                                        <button type="submit" class="btn {{ ($validasiStatus['uts'] ?? 0) == 1 ? 'btn-danger' : 'btn-success' }} text-white nilai-mini-btn">UTS</button>
                                    </form><br>
                                    <form method="POST" action="{{ url('master/nilai/validasi-toggle') }}" class="d-inline-block">
                                        @csrf
                                        <input type="hidden" name="id_jadwal" value="{{ $jadwal->id }}">
                                        <input type="hidden" name="id_tahun" value="{{ $jadwal->id_tahun }}">
                                        <input type="hidden" name="id_dosen" value="{{ $jadwal->id_dosen }}">
                                        <input type="hidden" name="component" value="uas">
                                        <button type="submit" class="btn {{ ($validasiStatus['uas'] ?? 0) == 1 ? 'btn-danger' : 'btn-success' }} text-white nilai-mini-btn">UAS</button>
                                    </form>
                                    <div class="mt-2">
                                        <div>Ket :</div>
                                        <div>Hijau = Belum di publish/validasi</div>
                                        <div>Merah = Sudah di publish/validasi</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(session('status'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fa fa-check-circle me-1"></i> {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="filter cm-content-box box-primary">
                        <div class="content-title SlideToolHeader">
                            <div class="cpa">
                                <i class="fa-solid fa-users me-1"></i>{{ $title }}
                            </div>
                            <div class="tools">
                                <a href="javascript:void(0);" class="expand handle">
                                    <i class="fal fa-angle-down"></i>
                                </a>
                            </div>
                        </div>
                        <div class="cm-content-body form excerpt">
                            <div class="card-body pb-4">
                                <form action="{{ url('master/nilai/save') }}" method="POST" id="form-nilai">
                                    @csrf
                                    <input type="hidden" name="id_jadwal" value="{{ $jadwal->id }}">
                                    <input type="hidden" name="id_tahun" value="{{ $jadwal->id_tahun }}">
                                    <input type="hidden" name="id_dosen" value="{{ $jadwal->id_dosen }}">

                                    <div class="nilai-grade-summary mb-3" id="grade-summary">
                                        A=0; AB=0; B=0; BC=0; C=0; CD=0; D=0; E=0;
                                    </div>

                                    <div class="small text-muted mb-2">
                                        <i class="fa fa-info-circle me-1"></i>
                                        Kosongkan atau isi <code>-</code> jika tidak ada nilai (dianggap kosong / tanpa nilai). Komponen dengan persentase <strong>0%</strong> bersifat opsional.
                                    </div>

                                    @php
                                        $dispPctTugas = (float) ($persentase ? $persentase->ntugas : 30);
                                        $dispPctUts = (float) ($persentase ? $persentase->nuts : 35);
                                        $dispPctUas = (float) ($persentase ? $persentase->nuas : 35);
                                    @endphp

                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover align-middle nilai-table">
                                            <thead>
                                                <tr>
                                                    <th>NIM</th>
                                                    <th>Nama Mahasiswa</th>
                                                    <th class="text-center">
                                                        Tugas
                                                        <div class="small fw-normal" id="label-pct-tugas"></div>
                                                    </th>
                                                    <th class="text-center">
                                                        UTS
                                                        <div class="small fw-normal" id="label-pct-uts"></div>
                                                    </th>
                                                    <th class="text-center">
                                                        UAS
                                                        <div class="small fw-normal" id="label-pct-uas"></div>
                                                    </th>
                                                    <th class="text-center">Nilai Akhir</th>
                                                    <th class="text-center">Nilai Huruf</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($mahasiswa as $mhs)
                                                    <tr>
                                                        <td>
                                                            <input type="hidden" name="nim[]" value="{{ $mhs->nim }}">
                                                            {{ $mhs->nim }}
                                                        </td>
                                                        <td>{{ $mhs->nama ?? '-' }}</td>
                                                        <td>
                                                            <input type="text" inputmode="decimal" name="ntugas[]"
                                                                class="form-control form-control-sm nilai-input nilai-input-cell"
                                                                value="{{ $mhs->ntugas }}"
                                                                placeholder="{{ $dispPctTugas > 0 ? '0-100' : '- (opsional)' }}"
                                                                data-row="{{ $loop->index }}"
                                                                data-type="tugas">
                                                        </td>
                                                        <td>
                                                            <input type="text" inputmode="decimal" name="nuts[]"
                                                                class="form-control form-control-sm nilai-input nilai-input-cell"
                                                                value="{{ $mhs->nuts }}"
                                                                placeholder="{{ $dispPctUts > 0 ? '0-100' : '- (opsional)' }}"
                                                                data-row="{{ $loop->index }}"
                                                                data-type="uts">
                                                        </td>
                                                        <td>
                                                            <input type="text" inputmode="decimal" name="nuas[]"
                                                                class="form-control form-control-sm nilai-input nilai-input-cell"
                                                                value="{{ $mhs->nuas }}"
                                                                placeholder="{{ $dispPctUas > 0 ? '0-100' : '- (opsional)' }}"
                                                                data-row="{{ $loop->index }}"
                                                                data-type="uas">
                                                        </td>
                                                        <td>
                                                            <input type="text" readonly class="form-control form-control-sm nilai-input-cell nakhir-display"
                                                                data-row="{{ $loop->index }}" value="{{ $mhs->nakhir ?? '' }}">
                                                        </td>
                                                        <td>
                                                            <input type="text" readonly class="form-control form-control-sm nilai-input-cell nhuruf-display"
                                                                data-row="{{ $loop->index }}" value="{{ $mhs->nhuruf ?? '' }}">
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted py-4">
                                                            <i class="fa fa-inbox fa-2x mb-2 d-block"></i>
                                                            Belum ada mahasiswa terdaftar di jadwal ini
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    @if(count($mahasiswa) > 0)
                                        <div class="mt-3 d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fa fa-save me-1"></i> Simpan Semua Nilai
                                            </button>
                                            <a href="{{ url('master/nilai/jadwal/' . $jadwal->id_dosen) }}" class="btn btn-light">
                                                Batal
                                            </a>
                                        </div>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('local-js')
<script>
    function hitungHuruf(nilai) {
        if (nilai >= 85) return { label: 'A',  cls: 'badge-success' };
        if (nilai >= 80) return { label: 'AB', cls: 'badge-success light' };
        if (nilai >= 75) return { label: 'B',  cls: 'badge-info' };
        if (nilai >= 70) return { label: 'BC', cls: 'badge-info light' };
        if (nilai >= 60) return { label: 'C',  cls: 'badge-warning' };
        if (nilai >= 55) return { label: 'CD', cls: 'badge-warning light' };
        if (nilai >= 50) return { label: 'D',  cls: 'badge-warning light' };
        return { label: 'E', cls: 'badge-danger' };
    }

    function getPersentase() {
        const pctTugas = parseFloat($('#pct_tugas').val()) || 0;
        const pctUts   = parseFloat($('#pct_uts').val()) || 0;
        const pctUas   = parseFloat($('#pct_uas').val()) || 0;
        return { pctTugas, pctUts, pctUas };
    }

    function updateGradeSummary() {
        const summary = { A: 0, AB: 0, B: 0, BC: 0, C: 0, CD: 0, D: 0, E: 0 };
        $('.nhuruf-display').each(function() {
            const val = ($(this).val() || '').trim();
            if (summary[val] !== undefined) {
                summary[val] += 1;
            }
        });
        $('#grade-summary').text(
            `A=${summary.A}; AB=${summary.AB}; B=${summary.B}; BC=${summary.BC}; C=${summary.C}; CD=${summary.CD}; D=${summary.D}; E=${summary.E};`
        );
    }

    function parseNilaiInput(raw) {
        if (raw === null || raw === undefined) return null;
        const trimmed = String(raw).trim();
        if (trimmed === '' || trimmed === '-') return null;
        const normalized = trimmed.replace(',', '.');
        if (!/^-?\d+(\.\d+)?$/.test(normalized)) return NaN;
        return parseFloat(normalized);
    }

    function updatePersentaseLabels() {
        const { pctTugas, pctUts, pctUas } = getPersentase();
        const items = [
            { id: '#label-pct-tugas', pct: pctTugas, type: 'tugas' },
            { id: '#label-pct-uts',   pct: pctUts,   type: 'uts' },
            { id: '#label-pct-uas',   pct: pctUas,   type: 'uas' },
        ];
        items.forEach(function (item) {
            const $label = $(item.id);
            const $inputs = $(`.nilai-input[data-type="${item.type}"]`);
            if (item.pct > 0) {
                $label.html(`<span class="text-danger">${item.pct}% · Wajib</span>`);
                $inputs.attr('placeholder', '0-100');
            } else {
                $label.html(`<span class="text-muted">0% · Opsional</span>`);
                $inputs.attr('placeholder', '- (opsional)');
            }
        });
    }

    function hitungNilaiAkhir(row) {
        const { pctTugas, pctUts, pctUas } = getPersentase();
        const totalPct = pctTugas + pctUts + pctUas;

        const tugas = parseNilaiInput($(`input[name="ntugas[]"][data-row="${row}"]`).val());
        const uts   = parseNilaiInput($(`input[name="nuts[]"][data-row="${row}"]`).val());
        const uas   = parseNilaiInput($(`input[name="nuas[]"][data-row="${row}"]`).val());

        const $akhir  = $(`.nakhir-display[data-row="${row}"]`);
        const $huruf  = $(`.nhuruf-display[data-row="${row}"]`);

        const tugasOk = (pctTugas <= 0) || (tugas !== null && !isNaN(tugas));
        const utsOk   = (pctUts <= 0)   || (uts !== null && !isNaN(uts));
        const uasOk   = (pctUas <= 0)   || (uas !== null && !isNaN(uas));

        if (totalPct > 0 && tugasOk && utsOk && uasOk) {
            const vTugas = (tugas !== null && !isNaN(tugas)) ? tugas : 0;
            const vUts   = (uts !== null && !isNaN(uts)) ? uts : 0;
            const vUas   = (uas !== null && !isNaN(uas)) ? uas : 0;
            const akhir = ((vTugas * pctTugas / 100) + (vUts * pctUts / 100) + (vUas * pctUas / 100)).toFixed(2);
            const huruf = hitungHuruf(parseFloat(akhir));
            $akhir.val(akhir);
            $huruf.val(huruf.label);
        } else {
            $akhir.val('');
            $huruf.val('');
        }
        updateGradeSummary();
    }

    $(document).ready(function () {
        // Inisialisasi label wajib/opsional berdasarkan persentase
        updatePersentaseLabels();

        // Hitung live saat input berubah & jaga rentang 0-100
        $(document).on('input', '.nilai-input', function () {
            const raw = String($(this).val() || '').trim();
            if (raw !== '' && raw !== '-') {
                const parsed = parseNilaiInput(raw);
                if (!isNaN(parsed) && parsed !== null) {
                    if (parsed > 100) $(this).val(100);
                    if (parsed < 0)   $(this).val(0);
                }
            }
            const row = $(this).data('row');
            hitungNilaiAkhir(row);
        });

        // Rapikan input saat keluar dari kolom (blur)
        $(document).on('blur', '.nilai-input', function () {
            const raw = String($(this).val() || '').trim();
            if (raw === '' || raw === '-') {
                $(this).removeClass('is-invalid');
                return;
            }
            const parsed = parseNilaiInput(raw);
            if (isNaN(parsed)) {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
                if (parsed > 100) $(this).val(100);
                if (parsed < 0)   $(this).val(0);
            }
            hitungNilaiAkhir($(this).data('row'));
        });

        // Rehitung semua nilai & label saat persentase berubah
        $('#pct_tugas, #pct_uts, #pct_uas').on('input', function () {
            updatePersentaseLabels();
            $('.nilai-input[data-type="tugas"]').each(function () {
                hitungNilaiAkhir($(this).data('row'));
            });
        });

        // Inisialisasi ringkasan grade dari data existing
        updateGradeSummary();

        // Konfirmasi & validasi format sebelum simpan
        $('#form-nilai').on('submit', function (e) {
            let adaInvalid = false;
            $('.nilai-input').each(function () {
                const raw = String($(this).val() || '').trim();
                if (raw === '' || raw === '-') {
                    $(this).removeClass('is-invalid');
                    return;
                }
                const parsed = parseNilaiInput(raw);
                if (isNaN(parsed) || parsed < 0 || parsed > 100) {
                    $(this).addClass('is-invalid');
                    adaInvalid = true;
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            if (adaInvalid) {
                e.preventDefault();
                alert('Terdapat nilai yang tidak valid. Isi angka 0-100, kosongkan, atau isi "-" untuk tanpa nilai.');
                return;
            }

            if (!confirm('Simpan semua nilai yang telah diinput?')) {
                e.preventDefault();
            }
        });
    });
</script>
@endsection
