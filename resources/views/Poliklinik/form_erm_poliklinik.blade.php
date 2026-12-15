<style>
    .ui-autocomplete {
        max-height: 200px;
        overflow-y: auto;
        overflow-x: hidden;
        z-index: 9999 !important;
        /* Mencegah tertutup oleh modal Bootstrap */
        border-radius: 0.375rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
</style>
<div class="card mt-2">
    <div class="card-header mt-2">Info Pasien</div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <table class="table table-sm table-boredered">
                    <tr>
                        <td>Nomor Identitas</td>
                        <td>: {{ $mt_pasien[0]->nomor_identitas }}</td>
                    </tr>
                    <tr>
                        <td>ID Satu Sehat</td>
                        <td>{{ $mt_pasien[0]->id_satu_sehat }}</td>
                    </tr>
                    <tr>
                        <td>Nomor RM</td>
                        <td>{{ $mt_pasien[0]->nomor_rm }}</td>
                    </tr>
                    <tr>
                        <td>Nama Pasien</td>
                        <td>{{ $mt_pasien[0]->nama_pasien }}</td>
                    </tr>
                    <tr>
                        <td>Tempat, Tanggal lahir</td>
                        <td>{{ $mt_pasien[0]->tempat_lahir }},
                            {{ \Carbon\Carbon::parse($mt_pasien[0]->tanggal_lahir)->locale('id')->translatedFormat('d F Y') }}
                        </td>
                    </tr>
                    <tr>
                        <td>Jenis Kelamin</td>
                        <td>{{ $mt_pasien[0]->jenis_kelamin }}</td>
                    </tr>
                    <tr>
                        <td>Pekerjaan</td>
                        <td>{{ $mt_pasien[0]->nomor_asuransi }}</td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>{{ $mt_pasien[0]->alamat_domisili }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Riwayat Kunjungan</div>
                    <div class="card-body">
                        <table style="font-size:12px" id="tabelriwayat"
                            class="table table-sm table-bordered text-center table-hover">
                            <thead>
                                <th width="20%">Tanggal masuk | Kunjungan</th>
                                <th width="16%">Unit</th>
                                <th width="16%">Dokter</th>
                                <th width="16%">Keluhan Utama</th>
                                <th>S.O.A.P</th>
                                <th>Lainnya</th>
                            </thead>
                            <tbody>
                                @foreach ($data_kunjungan as $t)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($t->tgl_masuk)->locale('id')->translatedFormat('d F Y') }}
                                            | ke - {{ $t->counter }}</td>
                                        <td>{{ $t->nama_unit }}</td>
                                        <td>{{ $t->nama_dokter }}</td>
                                        <td>{{ $t->keluhan_utama }}</td>
                                        <td>
                                            {{ $t->SUBJECT }}
                                            <br>{{ $t->OBJECT }} <br>Diagnosa : {{ $t->kodediagnosa }}-
                                            {{ $t->namadiagnosa }} , {{ $t->ASSESMENT }}
                                            <span class="badge text-bg-secondary pilihriwayat"
                                                subject="{{ $t->SUBJECT }}" object="{{ $t->OBJECT }}"
                                                assesmen="{{ $t->ASSESMENT }}" planning="{{ $t->PLANNING }}"
                                                namadiagnosa="{{ $t->namadiagnosa }}"
                                                kodediagnosa="{{ $t->kodediagnosa }}"><i
                                                    class="bi bi-cursor"></i></span>
                                        </td>
                                        <td>
                                            <button class="btn btn-info hasillab" kode_kunjungan="{{ $t->id }}"
                                                data-bs-toggle="modal" data-bs-target="#modalhasillab"><i
                                                    class="bi bi-search"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card mt-2">
                <div class="card-header">Form Hasil Pemeriksaan</div>
                <div class="card-body">
                    <div class="card shadow-sm border-0 mt-3">
                        @if ($dk[0]->jenis_kunjungan == 3)
                            <div class="alert alert-warning" role="alert">
                                Pasien tebus obat !
                            </div>
                        @endif
                        <div @if ($dk[0]->jenis_kunjungan == 3) hidden @endif
                            class="card-header bg-white border-0 pt-3 pb-0 mb-4">
                            <h6 class="card-title text-uppercase text-muted fw-bold mb-0">Hasil Pemeriksaan Awal (TTV)
                            </h6>
                        </div>
                        <div @if ($dk[0]->jenis_kunjungan == 3) hidden @endif class="card-body">
                            <div class="row g-3 mb-4 p-4 bg-white rounded-3 shadow-sm border">
                                <div class="col-12">
                                    <div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-md-5">
                                        <div class="col">
                                            <div class="d-flex align-items-center p-2 rounded-2 bg-light h-100">
                                                <div class="bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm"
                                                    style="width:45px; height:45px; min-width:45px;">
                                                    <i class="bi bi-heart-pulse-fill fs-5"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block text-uppercase fw-bold"
                                                        style="font-size: 0.65rem; letter-spacing: 0.5px;">Tekanan
                                                        Darah</small>
                                                    <span class="fw-bold h5 mb-0 text-dark">
                                                        {{ $dk[0]->tekanan_darah ?? '-' }}
                                                        <small class="text-muted fs-6 fw-normal">mmHg</small>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col">
                                            <div class="d-flex align-items-center p-2 rounded-2 bg-light h-100">
                                                <div class="bg-danger text-white rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm"
                                                    style="width:45px; height:45px; min-width:45px;">
                                                    <i class="bi bi-thermometer-half fs-5"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block text-uppercase fw-bold"
                                                        style="font-size: 0.65rem; letter-spacing: 0.5px;">Suhu
                                                        Tubuh</small>
                                                    <span class="fw-bold h5 mb-0 text-dark">
                                                        {{ $dk[0]->suhu_tubuh ?? '-' }}
                                                        <small class="text-muted fs-6 fw-normal">°C</small>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col">
                                            <div class="d-flex align-items-center p-2 rounded-2 bg-light h-100">
                                                <div class="bg-warning text-dark rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm"
                                                    style="width:45px; height:45px; min-width:45px;">
                                                    <i class="bi bi-activity fs-5"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block text-uppercase fw-bold"
                                                        style="font-size: 0.65rem; letter-spacing: 0.5px;">Frekuensi
                                                        Nadi</small>
                                                    <span class="fw-bold h5 mb-0 text-dark">
                                                        {{ $dk[0]->frekuensi_nadi ?? '-' }}
                                                        <small class="text-muted fs-6 fw-normal">x/mnt</small>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col">
                                            <div class="d-flex align-items-center p-2 rounded-2 bg-light h-100">
                                                <div class="bg-info text-white rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm"
                                                    style="width:45px; height:45px; min-width:45px;">
                                                    <i class="bi bi-lungs-fill fs-5"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block text-uppercase fw-bold"
                                                        style="font-size: 0.65rem; letter-spacing: 0.5px;">Frekuensi
                                                        Nafas</small>
                                                    <span class="fw-bold h5 mb-0 text-dark">
                                                        {{ $dk[0]->frekuensi_nafas ?? '-' }}
                                                        <small class="text-muted fs-6 fw-normal">x/mnt</small>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="d-flex align-items-center p-2 rounded-2 bg-light h-100">
                                                <div class="bg-success text-white rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm"
                                                    style="width:45px; height:45px; min-width:45px;">
                                                    <i class="bi bi-droplet-half fs-5"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block text-uppercase fw-bold"
                                                        style="font-size: 0.65rem; letter-spacing: 0.5px;">SpO₂
                                                        (Saturasi)</small>
                                                    <span class="fw-bold h5 mb-0 text-dark">
                                                        {{ $dk[0]->saturasi_oksigen ?? '-' }}
                                                        <small class="text-muted fs-6 fw-normal">%</small>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-12 my-2">
                                    <hr class="text-muted opacity-25">
                                </div>
                                <div class="col-12">
                                    <div class="row g-3">
                                        <div class="col-md-3 border-end-md">
                                            <div class="d-flex align-items-start">
                                                <i class="bi bi-person-bounding-box text-secondary me-2 mt-1"></i>
                                                <div>
                                                    <small class="text-muted d-block text-uppercase fw-bold mb-1"
                                                        style="font-size: 0.75rem;">Usia Saat Ini</small>
                                                    <p class="mb-0 fw-semibold text-dark">
                                                        {{ $dk[0]->usia_kunjungan ?: '-' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 border-end-md">
                                            <div class="d-flex align-items-start">
                                                <i class="bi bi-person-bounding-box text-secondary me-2 mt-1"></i>
                                                <div>
                                                    <small class="text-muted d-block text-uppercase fw-bold mb-1"
                                                        style="font-size: 0.75rem;">Tinggi Badan</small>
                                                    <p class="mb-0 fw-semibold text-dark">
                                                        {{ $dk[0]->tinggi_badan ?: '-' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 border-end-md">
                                            <div class="d-flex align-items-start">
                                                <i class="bi bi-person-bounding-box text-secondary me-2 mt-1"></i>
                                                <div>
                                                    <small class="text-muted d-block text-uppercase fw-bold mb-1"
                                                        style="font-size: 0.75rem;">Berat Badan</small>
                                                    <p class="mb-0 fw-semibold text-dark">
                                                        {{ $dk[0]->berat_badan ?: '-' }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="d-flex align-items-start">
                                                <i class="bi bi-chat-right-text text-secondary me-2 mt-1"></i>
                                                <div>
                                                    <small class="text-muted d-block text-uppercase fw-bold mb-1"
                                                        style="font-size: 0.75rem;">Keluhan Utama</small>
                                                    <p class="mb-0 fw-semibold text-dark text-break">
                                                        {{ $dk[0]->keluhan_utama ?: '-' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="d-flex align-items-start">
                                                <i class="bi bi-chat-right-text text-secondary me-2 mt-1"></i>
                                                <div>
                                                    <small class="text-muted d-block text-uppercase fw-bold mb-1"
                                                        style="font-size: 0.75rem;">Riwayat Alergi</small>
                                                    <p class="mb-0 fw-semibold text-dark text-break">
                                                        {{ $dk[0]->riwayat_alergi ?: '-' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="d-flex align-items-start">
                                                <i class="bi bi-chat-right-text text-secondary me-2 mt-1"></i>
                                                <div>
                                                    <small class="text-muted d-block text-uppercase fw-bold mb-1"
                                                        style="font-size: 0.75rem;">Riwayat Penyakit</small>
                                                    <p class="mb-0 fw-semibold text-dark text-break">
                                                        {{ $dk[0]->riwayat_penyakit ?: '-' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <form action="" class="formassesmen">
                                @csrf <input hidden type="text" value="{{ $idkunjungan }}" name="idkunjungan"
                                    id="idkunjungan">
                                <div class="row g-4">
                                    <div class="col-md-6 col-lg-3">
                                        <div
                                            class="form-group-soap p-3 rounded-3 border-start border-primary border-4 bg-white shadow-sm h-100">
                                            <label for="subject"
                                                class="form-label fw-bold text-primary text-uppercase d-flex align-items-center justify-content-between">
                                                1. Subject (S)
                                                <i class="bi bi-person-lines-fill fs-5 text-muted opacity-50"></i>
                                            </label>
                                            <textarea class="form-control form-control-modern" id="subject" name="subject" rows="10"
                                                placeholder="Ketik keluhan pasien, riwayat penyakit sekarang... ">
@if ($dk[0]->SUBJECT == '')
Keluhan Utama : {{ $dk[0]->keluhan_utama }}
@else{{ $dk[0]->SUBJECT }}
@endif
</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3">
                                        <div
                                            class="form-group-soap p-3 rounded-3 border-start border-success border-4 bg-white shadow-sm h-100">
                                            <label for="object"
                                                class="form-label fw-bold text-success text-uppercase d-flex align-items-center justify-content-between">
                                                2. Object (O)
                                                <i class="bi bi-capsule fs-5 text-muted opacity-50"></i>
                                            </label>
                                            <textarea class="form-control form-control-modern" id="object" name="object" rows="10"
                                                placeholder="Ketik hasil pemeriksaan fisik, lab, rontgen... ">
@if ($dk[0]->SUBJECT == '')
Tekanan darah : {{ $dk[0]->tekanan_darah }} mmHg
Suhu Tubuh : {{ $dk[0]->suhu_tubuh }} °C
Frekuensi Nadi : {{ $dk[0]->frekuensi_nadi }} x/mnt
Frekuensi nafas : {{ $dk[0]->frekuensi_nafas }} x/mnt
Saturasi Oksigen : {{ $dk[0]->saturasi_oksigen }} % @else{{ $dk[0]->OBJECT }}
@endif
</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3">
                                        <div
                                            class="form-group-soap p-3 rounded-3 border-start border-warning border-4 bg-white shadow-sm h-100">
                                            <label for="assesmen"
                                                class="form-label fw-bold text-warning text-uppercase d-flex align-items-center justify-content-between">
                                                3. Assessment (A)
                                                <i class="bi bi-clipboard-pulse fs-5 text-muted opacity-50"></i>
                                            </label>
                                            <div class="mb-2 position-relative">
                                                <label for="namadiagnosa" class="form-label">Diagnosa</label>
                                                <input type="text" class="form-control mb-3" id="namadiagnosa"
                                                    name="namadiagnosa"
                                                    placeholder="Ketik nama atau kode diagnosa ..."
                                                    value="{{ $dk[0]->namadiagnosa }}">
                                            </div>

                                            <div hidden class="mb-3">
                                                <label for="kodediagnosa" class="form-label">Kode Diagnosa ICD -
                                                    10</label>
                                                <input type="text" class="form-control mb-3" id="kodediagnosa"
                                                    name="kodediagnosa" placeholder="Kode ICD-10 otomatis terisi..."
                                                    readonly value="{{ $dk[0]->kodediagnosa }}">
                                            </div>
                                            <textarea class="form-control form-control-modern" id="assesmen" name="assesmen" rows="10"
                                                placeholder="Ketik keterangan assesmen lain jika ada ... ">{{ $dk[0]->ASSESMENT }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3">
                                        <div
                                            class="form-group-soap p-3 rounded-3 border-start border-info border-4 bg-white shadow-sm h-100">
                                            <label for="planning"
                                                class="form-label fw-bold text-info text-uppercase d-flex align-items-center justify-content-between">
                                                4. Planning (P)
                                                <i class="bi bi-journal-medical fs-5 text-muted opacity-50"></i>
                                            </label>
                                            <textarea class="form-control form-control-modern" id="planning" name="planning" rows="10"
                                                placeholder="Ketik rencana terapi, instruksi, edukasi... ">{{ $dk[0]->PLANNING }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div
                        class="form-group-soap p-3 rounded-3 border-start border-info border-4 bg-white shadow-sm h-100">
                        <label for="planning"
                            class="form-label fw-bold text-info text-uppercase d-flex align-items-center justify-content-between">
                            Resep Obat
                            <i class="bi bi-journal-medical fs-5 text-muted opacity-50"></i>
                        </label>
                        <div class="card">
                            <div class="card-header fw-bold fst-italic">Resep Obat</div>
                            <div class="card-body">
                                <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalobat">
                                    <i class="bi bi-search"></i> Obat </button>
                                <button class="btn btn-info" data-bs-toggle="modal"
                                    data-bs-target="#modalriwayatresep">
                                    <i class="bi bi-search"></i> Riwayat Resep Pasien </button>
                                <form action="" method="post" class="formbillingobat mt-2">
                                    <div class="draftbillingobat">
                                        <div>
                                            {{-- @foreach ($dataobat as $d)
                                                <div class="row text-xs align-items-center mb-2 border-bottom pb-2">
                                                    <!-- Nama & Kode Barang -->
                                                    <div class="form-group col-md-3">
                                                        <label class="fw-bold mb-1">Nama Obat</label>
                                                        <input readonly type="text"
                                                            class="form-control form-control-sm text-xs"
                                                            name="namabarang" value="{{ $d->nama_tarif }}">
                                                        <input hidden readonly type="text" name="kodebarang"
                                                            value="{{ $d->kode_barang }}">
                                                        <input hidden readonly type="text" name="harga2"
                                                            value="">
                                                        <input hidden readonly type="text" name="kode_kunjungan"
                                                            value="{{ $d->id_kunjungan }}">
                                                    </div>

                                                    <!-- Stok -->
                                                    <div hidden class="form-group col-md-1">
                                                        <label class="fw-bold mb-1">Stok</label>
                                                        <input readonly type="text"
                                                            class="form-control form-control-sm text-xs text-center"
                                                            name="stok" value="">
                                                    </div>

                                                    <!-- Qty -->
                                                    <div class="form-group col-md-1">
                                                        <label class="fw-bold mb-1">Qty</label>
                                                        <input type="number" min="1"
                                                            class="form-control form-control-sm text-xs text-center fw-bold"
                                                            name="qty" value="{{ $d->jumlah }}">
                                                    </div>
                                                    @php
                                                        $array = isset($d->aturan_pakai)
                                                            ? array_map('trim', explode(',', $d->aturan_pakai))
                                                            : [];
                                                    @endphp

                                                    <div class="form-group col-md-4">
                                                        <label class="fw-bold mb-1 d-block">Aturan Pakai</label>
                                                        <div
                                                            class="d-flex flex-wrap gap-2 bg-light p-2 rounded border">

                                                            <!-- Waktu Makan -->
                                                            <div class="form-check form-check-inline mb-0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="sebelum_makan" value="Sebelum Makan"
                                                                    {{ in_array('Sebelum Makan', $array) ? 'checked' : '' }}>
                                                                <label class="form-check-label text-xs">Sebelum
                                                                    Makan</label>
                                                            </div>

                                                            <div class="form-check form-check-inline mb-0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="sesudah_makan" value="Sesudah Makan"
                                                                    {{ in_array('Sesudah Makan', $array) ? 'checked' : '' }}>
                                                                <label class="form-check-label text-xs">Sesudah
                                                                    Makan</label>
                                                            </div>

                                                            <!-- Pembatas baris kecil -->
                                                            <div class="w-100 my-0 border-top" style="opacity:0.2;">
                                                            </div>

                                                            <!-- Sesi Minum -->
                                                            <div class="form-check form-check-inline mb-0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="pagi" value="Pagi"
                                                                    {{ in_array('Pagi', $array) ? 'checked' : '' }}>
                                                                <label class="form-check-label text-xs">Pagi</label>
                                                            </div>

                                                            <div class="form-check form-check-inline mb-0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="siang" value="Siang"
                                                                    {{ in_array('Siang', $array) ? 'checked' : '' }}>
                                                                <label class="form-check-label text-xs">Siang</label>
                                                            </div>

                                                            <div class="form-check form-check-inline mb-0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="sore" value="Sore"
                                                                    {{ in_array('Sore', $array) ? 'checked' : '' }}>
                                                                <label class="form-check-label text-xs">Sore</label>
                                                            </div>

                                                            <div class="form-check form-check-inline mb-0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="malam" value="Malam"
                                                                    {{ in_array('Malam', $array) ? 'checked' : '' }}>
                                                                <label class="form-check-label text-xs">Malam</label>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <!-- Kolom Keterangan Tambahan -->
                                                    <div class="form-group col-md-2">
                                                        <label class="fw-bold mb-1">Keterangan</label>
                                                        <input type="text"
                                                            class="form-control form-control-sm text-xs"
                                                            name="keterangan_obat"
                                                            placeholder="Contoh: masukan pesan atau catatan ..."
                                                            value="{{ $d->signa }}">
                                                    </div>

                                                    <!-- Paket Status -->
                                                    <div class="form-group col-md-1 text-center">
                                                        <label class="fw-bold mb-1 d-block">gol</label>
                                                        <input readonly type="text"
                                                            class="form-control form-control-sm text-xs"
                                                            value="{{ $d->golongan_obat }}" name="gol_obat"
                                                            placeholder="Contoh: masukan pesan atau catatan ...">
                                                    </div>
                                                    <div hidden class="form-group col-md-1 text-center">
                                                        <label class="fw-bold mb-1 d-block">Paket?</label>
                                                        <div class="form-check form-switch d-inline-block mt-1">
                                                            <input class="form-check-input check-paket"
                                                                type="checkbox" name="is_paket" value="1"
                                                                @if ($d->status_paket == 'YA') checked @endif>
                                                            <input type="hidden" class="status-paket-val"
                                                                name="status_paket" value="0"
                                                                @if ($d->status_paket == 'TIDAK') checked @endif>
                                                        </div>
                                                    </div>

                                                    <!-- Tombol Hapus Row -->
                                                    <div class="col-md-1 text-center mt-3">
                                                        <i class="bi bi-x-square-fill remove_field text-danger fs-5 style="cursor:
                                                            pointer;" title="Hapus Obat"></i>
                                                    </div>
                                                </div>
                                            @endforeach --}}
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header fw-bold fst-italic">Input billing sistem</div>
                                <div class="card-body">
                                    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modaltarif">
                                        <i class="bi bi-search"></i> tarif Pelayanan</button>
                                    <form action="" method="post" class="formbilling mt-2">
                                        <div class="draftbilling">
                                            <div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mt-2">
                        <div class="card">
                            <div class="card-header fw-bold">Data Tagihan yang sudah tersimpan</div>
                            <div class="card-body">
                                <div class="v_riwayat_billing"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-success" onclick="simpandata()"> <i class="bi bi-save me-1"></i> Simpan
                        SOAP
                    </button>
                    <button class="btn btn-danger" onclick="kembali()"><i class="bi bi-back"></i> Kembali</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="modaltarif" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Silahkan Pilih Tarif Pelayanan</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table id="tabeltarif" class="table table-sm table-hover" style="font-size:14px">
                    <thead>
                        <th>Nama Tarif</th>
                        {{-- <th>Jenis</th> --}}
                        <th>Tarif</th>
                    </thead>
                    <tbody>
                        @foreach ($tarif as $t)
                            <tr class="pilihtarif" idtarif="{{ $t->id }}"
                                harga1="Rp. {{ number_format($t->harga, 0, ',', '.') }}"
                                harga2="{{ $t->harga }}" nama="{{ $t->nama_tarif }}">
                                <td>{{ $t->nama_tarif }}</td>
                                {{-- <td>{{ $t->jenis_tarif }}</td> --}}
                                <td>Rp {{ number_format($t->harga, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="modalobat" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Silahkan Pilih Obat</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table id="tabelstok" class="table table-sm tabel-bordered table-hover">
                    <thead>
                        <th>Nama Barang</th>
                        <th>Harga Normal</th>
                        <th hidden>Harga Tebus</th>
                        <th>Golongan</th>
                    </thead>
                    <tbody>
                        @foreach ($mt_barang as $item)
                            <tr class="pilihobat" kode_barang="{{ $item->id }}"
                                nama_barang="{{ $item->nama_barang }}" stok="{{ $item->stok }}"
                                aturan_pakai="{{ $item->aturan_pakai }}" golobat="{{ $item->golongan_obat }}"
                                harganormal="{{ $item->harga_normal }}">
                                <td>{{ $item->nama_barang }}</td>
                                <td>Rp {{ number_format($item->harga_normal, 2, ',', '.') }}</td>
                                <td hidden>Rp {{ number_format($item->harga_tebus, 2, ',', '.') }}</td>
                                <td>{{ $item->golongan_obat }}</td>
                                {{-- <td>{{ $item->stok_sekarang}}</td> --}}
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="modalhasillab" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Riwayat Tindakan , Riwayat Obat & Hasil
                    Laboratorium</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="v_h">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modalriwayatresep" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Riwayat Resep Pasien</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="v_h_r">
                    <table class="table" id="tabelriwayatresep">
                        <thead>
                            <th></th>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    @foreach ($data_kunjungan as $dd)
                                        <div class="card mt-2">
                                            <div class="card-header">
                                                Kunjungan ke - {{ $dd->counter }} /
                                                {{ \Carbon\Carbon::parse($dd->tgl_masuk)->translatedFormat('d F Y') }}
                                                <button class="btn btn-success btn-sm pilihresep"
                                                    id_kunjungan="{{ $dd->id }}">Pilih Resep</button>
                                                <br>
                                            </div>
                                            <div class="card-body">
                                                <table class="table table-sm">
                                                    <thead>
                                                        <th>Nama Obat</th>
                                                        <th>Jumlah</th>
                                                        <th>Aturan Pakai</th>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($dataobat as $d)
                                                            @if ($dd->id == $d->id_kunjungan)
                                                                <tr>
                                                                    <td>{{ $d->nama_tarif }}</td>
                                                                    <td>{{ $d->jumlah }}</td>
                                                                    <td>{{ $d->signa }}</td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endforeach
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>
<script>
    $(function() {
        $("#tabelriwayatresep").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "pageLength": 4,
            "searching": true,
            "ordering": false,
        })
    });
    $(function() {
        $("#tabelriwayat").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "pageLength": 5,
            "searching": true,
            "ordering": false,
        })
    });
    $(function() {
        $("#tabelstok").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "pageLength": 8,
            "searching": true,
            "ordering": false,
        })
    });
    $(function() {
        $("#tabeltarif").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "pageLength": 5,
            "searching": true,
            "ordering": false,
        })
    });

    function simpandata() {
        Swal.fire({
            title: "Anda yakin ?",
            text: "Pastikan data sudah terisi dengan benar!",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya, simpan"
        }).then((result) => {
            Swal.fire({
                title: "Data akan disimpan sebagai catatan medis pasien ?",
                showDenyButton: true,
                showCancelButton: false,
                confirmButtonText: "Simpan",
                denyButtonText: `Batal`
            }).then((result) => {
                if (result.isConfirmed) {
                    simpancatatanmedis()
                }
            });
        });
    }

    function simpancatatanmedis() {
        var data1 = $('.formassesmen').serializeArray();
        var data2 = $('.formbilling').serializeArray();
        var data3 = $('.formbillingobat').serializeArray();
        spinner = $('#loader')
        spinner.show();
        $.ajax({
            async: true,
            type: 'post',
            dataType: 'json',
            data: {
                _token: "{{ csrf_token() }}",
                data1: JSON.stringify(data1),
                data2: JSON.stringify(data2),
                data3: JSON.stringify(data3),
            },
            url: '<?= route('simpancatatanmedis') ?>',
            error: function(data) {
                spinner.hide()
                Swal.fire({
                    icon: 'error',
                    title: 'Ooops....',
                    text: 'Sepertinya ada masalah......',
                    footer: ''
                })
            },
            success: function(data) {
                spinner.hide()
                if (data.kode == 500) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oopss...',
                        text: data.message,
                        footer: ''
                    })
                } else {
                    Swal.fire({
                        icon: 'success',
                        title: 'OK',
                        text: data.message,
                        footer: ''
                    })
                    kembali()
                    const myForm = document.getElementById('formassesmen');
                    myForm.reset();
                }
            }
        });
    }
    $(".pilihresep").on('click', function(event) {
        id_kunjungan = $(this).attr('id_kunjungan')
        spinner = $('#loader')
        spinner.show();
        $.ajax({
            type: 'post',
            data: {
                _token: "{{ csrf_token() }}",
                id_kunjungan
            },
            url: '<?= route('ambildetailresep') ?>',
            success: function(response) {
                spinner.hide();
                $('.draftbillingobat').html(response);
            }
        });
    });
    $(".pilihriwayat").on('click', function(event) {
        subject = $(this).attr('subject')
        object = $(this).attr('object')
        assesmen = $(this).attr('assesmen')
        planning = $(this).attr('planning')
        namadiagnosa = $(this).attr('namadiagnosa')
        kodediagnosa = $(this).attr('kodediagnosa')
        $('#subject').val(subject)
        $('#object').val(object)
        $('#assesmen').val(assesmen)
        $('#planning').val(planning)
        $('#namadiagnosa').val(namadiagnosa)
        $('#kodediagnosa').val(kodediagnosa)
    });
    $(document).ready(function() {
        var wrapper = $(".draftbilling");
        // Pastikan elemen tampilan total ada di bawah .draftbilling
        if ($("#summary-billing").length === 0) {
            wrapper.after(
                '<div id="summary-billing" class="row text-xs mt-2 pt-2 border-top">' +
                '<div class="col-md-6 text-right font-weight-bold">Total Tagihan:</div>' +
                '<div class="col-md-4 font-weight-bold text-primary" id="total_tagihan">Rp 0</div>' +
                '<input type="hidden" id="total_tagihan_input" name="total_tagihan" value="0">' +
                '</div>'
            );
        }

        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID').format(angka);
        }

        function hitungTotal() {
            var total = 0;

            $(".draftbilling .row").each(function() {
                var rawHarga = $(this).find(".item-harga2").val() || "0";
                var harga = parseFloat(rawHarga.toString().replace(/[^0-9.-]+/g, "")) || 0;
                var qty = parseFloat($(this).find(".item-qty").val()) || 0;

                if (qty < 0) {
                    qty = 0;
                }

                total += harga * qty;
            });

            $("#total_tagihan").text("Rp " + formatRupiah(total));
            $("#total_tagihan_input").val(total);
        }
        $(".pilihtarif").on("click", function(event) {
            event.preventDefault();

            var idtarif = $(this).attr("idtarif");
            var nama = $(this).attr("nama");
            var harga1 = $(this).attr("harga1");
            var harga2 = $(this).attr("harga2");

            wrapper.append(
                '<div class="row text-xs">' +
                '<div class="form-group col-md-4">' +
                '<label>Nama Tarif</label>' +
                '<input readonly type="text" class="form-control form-control-sm text-xs edit_field item-nama" name="namatarif" value="' +
                nama + '">' +
                '<input hidden readonly type="text" class="form-control form-control-sm item-idtarif" name="idtarif" value="' +
                idtarif + '">' +
                '<input hidden readonly type="text" class="form-control form-control-sm item-harga2" name="harga2" value="' +
                harga2 + '">' +
                '</div>' +
                '<div class="form-group col-md-2">' +
                '<label>QTY</label>' +
                '<input type="number" min="1" step="1" class="form-control form-control-sm text-xs edit_field item-qty" name="qty" value="1">' +
                '</div>' +
                '<div class="form-group col-md-4">' +
                '<label>Harga</label>' +
                '<input readonly type="text" class="form-control form-control-sm text-xs edit_field item-harga" name="harga" value="' +
                harga1 + '">' +
                '</div>' +
                '<div class="form-group col-md-1 d-flex align-items-end">' +
                '<i class="bi bi-x-square remove_field text-danger" style="cursor:pointer;" kode2=""></i>' +
                '</div>' +
                '</div>'
            );

            hitungTotal();

            Swal.fire({
                title: "Tarif dipilih " + nama,
                text: "ok!",
                icon: "success"
            });
        });
        // Hitung ulang otomatis saat QTY diubah
        wrapper.on("input change", ".item-qty", function() {
            hitungTotal();
        });
        // Hapus baris lalu hitung ulang total
        wrapper.on("click", ".remove_field", function(e) {
            e.preventDefault();
            $(this).closest(".row").remove();
            hitungTotal();
        });
    });

    function formatRupiahObat(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
    }

    function hitungTotalObat() {
        var totalObat = 0;

        $(".draftbillingobat .row").each(function() {
            var rawHarga = $(this).find(".obat-harga").val() || "0";
            var harga = parseFloat(rawHarga.toString().replace(/[^0-9.-]+/g, "")) || 0;
            var qty = parseFloat($(this).find(".obat-qty").val()) || 0;

            if (qty < 0) {
                qty = 0;
            }

            totalObat += harga * qty;
        });

        $("#total_tagihan_obat").text("Rp " + formatRupiahObat(totalObat));
        $("#total_tagihan_obat_input").val(totalObat);
    }

    // $(document).ready(function() {
        var wrapper = $(".draftbillingobat");

        // Buat tampilan total di bawah .draftbillingobat jika belum ada
        if ($("#summary-billing-obat").length === 0) {
            wrapper.after(
                '<div id="summary-billing-obat" class="row text-xs mt-2 pt-2 border-top">' +
                '<div class="col-md-9 text-end fw-bold">Total Tagihan Obat:</div>' +
                '<div class="col-md-3 fw-bold text-primary" id="total_tagihan_obat">Rp 0</div>' +
                '<input type="hidden" id="total_tagihan_obat_input" name="total_tagihan_obat" value="0">' +
                '</div>'
            );
        }

        $(".pilihobat").on('click', function(event) {
            event.preventDefault();
            var kode_barang = $(this).attr('kode_barang');
            var nama_barang = $(this).attr('nama_barang');
            var stok = $(this).attr('stok');
            var aturan_pakai = $(this).attr('aturan_pakai');
            var golobat = $(this).attr('golobat');
            var harga = $(this).attr('harganormal');
            var htmlRow = `
        <div class="row text-xs align-items-center mb-2 border-bottom pb-2">
            <!-- Nama & Kode Barang -->
            <div class="form-group col-md-3">
                <label class="fw-bold mb-1">Nama Obat</label>
                <input readonly type="text" class="form-control form-control-sm text-xs" name="namabarang" value="${nama_barang}">
                <input hidden readonly type="text" name="kodebarang" value="${kode_barang}">
                <input hidden readonly type="text" name="harga2" value="">
                <input hidden readonly type="text" name="kode_kunjungan" value="0">
            </div>

            <!-- Harga -->
            <div class="form-group col-md-1">
                <label class="fw-bold mb-1">Harga</label>
                <input readonly type="text" class="form-control form-control-sm text-xs text-center obat-harga" name="harga" value="${harga}">
            </div>

            <!-- Stok -->
            <div hidden class="form-group col-md-1">
                <label class="fw-bold mb-1">Stok</label>
                <input readonly type="text" class="form-control form-control-sm text-xs text-center" name="stok" value="${stok}">
            </div>

            <!-- Qty -->
            <div class="form-group col-md-1">
                <label class="fw-bold mb-1">Qty</label>
                <input type="number" min="1" step="1" class="form-control form-control-sm text-xs text-center fw-bold obat-qty" name="qty" value="1">
            </div>

            <!-- Aturan Pakai Checkbox Grid -->
            <div class="form-group col-md-3">
                <label class="fw-bold mb-1 d-block">Aturan Pakai</label>
                <div class="d-flex flex-wrap gap-2 bg-light p-2 rounded border">
                    <!-- Waktu Makan -->
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="checkbox" name="sebelum_makan" value="Sebelum Makan">
                        <label class="form-check-label text-xs">Sebelum Makan</label>
                    </div>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="checkbox" name="sesudah_makan" value="Sesudah Makan" checked>
                        <label class="form-check-label text-xs">Sesudah Makan</label>
                    </div>
                    <div class="w-100 my-0 border-top" style="opacity:0.2;"></div>
                    <!-- Sesi Minum -->
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="checkbox" name="pagi" value="Pagi">
                        <label class="form-check-label text-xs">Pagi</label>
                    </div>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="checkbox" name="siang" value="Siang">
                        <label class="form-check-label text-xs">Siang</label>
                    </div>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="checkbox" name="sore" value="Sore">
                        <label class="form-check-label text-xs">Sore</label>
                    </div>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="checkbox" name="malam" value="Malam">
                        <label class="form-check-label text-xs">Malam</label>
                    </div>
                </div>
            </div>

            <!-- Kolom Keterangan Tambahan -->
            <div class="form-group col-md-2">
                <label class="fw-bold mb-1">Keterangan</label>
                <input type="text" class="form-control form-control-sm text-xs" value="${aturan_pakai}" name="keterangan_obat" placeholder="Contoh: masukan pesan atau catatan ...">
            </div>

            <!-- Golongan Obat -->
            <div class="form-group col-md-1 text-center">
                <label class="fw-bold mb-1 d-block">gol</label>
                <input readonly type="text" class="form-control form-control-sm text-xs" value="${golobat}" name="gol_obat" placeholder="Contoh: masukan pesan atau catatan ...">
            </div>

            <!-- Paket Status -->
            <div hidden class="form-group col-md-1 text-center">
                <label class="fw-bold mb-1 d-block">Paket?</label>
                <div class="form-check form-switch d-inline-block mt-1">
                    <input class="form-check-input check-paket" type="checkbox" name="is_paket" value="1">
                    <input type="hidden" class="status-paket-val" name="status_paket" value="0">
                </div>
            </div>

            <!-- Tombol Hapus Row -->
            <div class="col-md-1 text-center mt-3">
                <i class="bi bi-x-square-fill remove_field text-danger fs-5" style="cursor: pointer;" title="Hapus Obat"></i>
            </div>
        </div>
        `;

            wrapper.append(htmlRow);
            hitungTotalObat();

            Swal.fire({
                title: "Obat dipilih",
                text: nama_barang + " berhasil ditambahkan ke draf.",
                icon: "success",
                timer: 1500,
                showConfirmButton: false
            });
        });

        // Hitung ulang saat qty diubah
        wrapper.on("input change", ".obat-qty", function() {
            hitungTotalObat();
        });

        // Hapus baris dan hitung ulang
        wrapper.on("click", ".remove_field", function(e) {
            e.preventDefault();
            $(this).closest(".row").remove();
            hitungTotalObat();
        });
    // });
    // $(".pilihtarif").on('click', function(event) {
    //     idtarif = $(this).attr('idtarif')
    //     nama = $(this).attr('nama')
    //     harga1 = $(this).attr('harga1')
    //     harga2 = $(this).attr('harga2')
    //     var wrapper = $(".draftbilling");
    //     $(wrapper).append(
    //         '<div class="row text-xs"><div class="form-group col-md-4"><label for="">Nama Tarif</label><input readonly type="" class="form-control form-control-sm text-xs edit_field" id="namatarif" name="namatarif" value="' +
    //         nama +
    //         '"><input   hidden readonly type="" class="form-control form-control-sm" id="idtarif" name="idtarif" value="' +
    //         idtarif +
    //         '"><input   hidden readonly type="" class="form-control form-control-sm" id="harga2" name="harga2" value="' +
    //         harga2 +
    //         '"></div><div class="form-group col-md-2"><label for="">QTY</label><input type="" class="form-control form-control-sm text-xs edit_field" id="qty" name="qty" value="1"></div><div class="form-group col-md-4"><label for="">Harga</label><input readonly type="" class="form-control form-control-sm text-xs edit_field" id="harga" name="harga" value="' +
    //         harga1 +
    //         '"></div><i class="bi bi-x-square remove_field form-group col-md-1 text-danger" kode2=""></i></div>'
    //     );
    //     Swal.fire({
    //         title: "Tarif dipilih " + nama,
    //         text: "ok!",
    //         icon: "success"
    //     });
    //     $(wrapper).on("click", ".remove_field", function(e) { //user click on remove
    //         e.preventDefault();
    //         $(this).parent('div').remove();
    //         x--;
    //     })
    // });
    // $(".pilihobat").on('click', function(event) {
    //     var kode_barang = $(this).attr('kode_barang');
    //     var nama_barang = $(this).attr('nama_barang');
    //     var stok = $(this).attr('stok');
    //     var aturan_pakai = $(this).attr('aturan_pakai');
    //     var golobat = $(this).attr('golobat');
    //     var harga = $(this).attr('harganormal');
    //     var wrapper = $(".draftbillingobat");
    //     // HTML template menggunakan Backtick (``) agar kode rapi dan tidak pusing dengan string concatenation (+)
    //     var htmlRow = `
    //     <div class="row text-xs align-items-center mb-2 border-bottom pb-2">
    //         <!-- Nama & Kode Barang -->
    //         <div class="form-group col-md-3">
    //             <label class="fw-bold mb-1">Nama Obat</label>
    //             <input readonly type="text" class="form-control form-control-sm text-xs" name="namabarang" value="${nama_barang}">
    //             <input hidden readonly type="text" name="kodebarang" value="${kode_barang}">
    //             <input hidden readonly type="text" name="harga2" value="">
    //              <input hidden readonly type="text" name="kode_kunjungan" value="0">
    //         </div>

    //         <!-- Stok -->
    //         <div class="form-group col-md-1">
    //             <label class="fw-bold mb-1">Harga</label>
    //             <input readonly type="text" class="form-control form-control-sm text-xs text-center harga" name="harga" value="${harga}">
    //         </div>
    //         <div hidden class="form-group col-md-1">
    //             <label class="fw-bold mb-1">Stok</label>
    //             <input readonly type="text" class="form-control form-control-sm text-xs text-center" name="stok" value="${stok}">
    //         </div>

    //         <!-- Qty -->
    //         <div class="form-group col-md-1">
    //             <label class="fw-bold mb-1">Qty</label>
    //             <input type="number" min="1" class="form-control form-control-sm text-xs text-center fw-bold" name="qty" value="1">
    //         </div>

    //         <!-- Aturan Pakai Checkbox Grid -->
    //         <div class="form-group col-md-3">
    //             <label class="fw-bold mb-1 d-block">Aturan Pakai</label>
    //             <div class="d-flex flex-wrap gap-2 bg-light p-2 rounded border">
    //                 <!-- Waktu Makan -->
    //                 <div class="form-check form-check-inline mb-0">
    //                     <input class="form-check-input" type="checkbox" name="sebelum_makan" value="Sebelum Makan">
    //                     <label class="form-check-label text-xs">Sebelum Makan</label>
    //                 </div>
    //                 <div class="form-check form-check-inline mb-0">
    //                     <input class="form-check-input" type="checkbox" name="sesudah_makan" value="Sesudah Makan" checked>
    //                     <label class="form-check-label text-xs">Sesudah Makan</label>
    //                 </div>
    //                 <div class="w-100 my-0 border-top style="opacity:0.2;"></div> <!-- Pembatas baris kecil -->
    //                 <!-- Sesi Minum -->
    //                 <div class="form-check form-check-inline mb-0">
    //                     <input class="form-check-input" type="checkbox" name="pagi" value="Pagi">
    //                     <label class="form-check-label text-xs">Pagi</label>
    //                 </div>
    //                 <div class="form-check form-check-inline mb-0">
    //                     <input class="form-check-input" type="checkbox" name="siang" value="Siang">
    //                     <label class="form-check-label text-xs">Siang</label>
    //                 </div>
    //                 <div class="form-check form-check-inline mb-0">
    //                     <input class="form-check-input" type="checkbox" name="sore" value="Sore">
    //                     <label class="form-check-label text-xs">Sore</label>
    //                 </div>
    //                 <div class="form-check form-check-inline mb-0">
    //                     <input class="form-check-input" type="checkbox" name="malam" value="Malam">
    //                     <label class="form-check-label text-xs">Malam</label>
    //                 </div>
    //             </div>
    //         </div>

    //         <!-- Kolom Keterangan Tambahan -->
    //         <div class="form-group col-md-2">
    //             <label class="fw-bold mb-1">Keterangan</label>
    //             <input type="text" class="form-control form-control-sm text-xs" value="${aturan_pakai}" name="keterangan_obat" placeholder="Contoh: masukan pesan atau catatan ...">
    //         </div>
    //         <!-- Paket Status -->
    //         <div class="form-group col-md-1 text-center">
    //             <label class="fw-bold mb-1 d-block">gol</label>
    //               <input readonly type="text" class="form-control form-control-sm text-xs" value="${golobat}" name="gol_obat" placeholder="Contoh: masukan pesan atau catatan ...">
    //         </div>
    //         <div hidden class="form-group col-md-1 text-center">
    //             <label class="fw-bold mb-1 d-block">Paket?</label>
    //             <div class="form-check form-switch d-inline-block mt-1">
    //                 <input class="form-check-input check-paket" type="checkbox" name="is_paket" value="1">
    //                 <input type="hidden" class="status-paket-val" name="status_paket" value="0">
    //             </div>
    //         </div>

    //         <!-- Tombol Hapus Row -->
    //         <div class="col-md-1 text-center mt-3">
    //             <i class="bi bi-x-square-fill remove_field text-danger fs-5 style="cursor: pointer;" title="Hapus Obat"></i>
    //         </div>
    //     </div>
    // `;
    //     // Append baris baru ke wrapper
    //     $(wrapper).append(htmlRow);

    //     // SweetAlert Notifikasi Sukses
    //     Swal.fire({
    //         title: "Obat dipilih",
    //         text: nama_barang + " berhasil ditambahkan ke draf.",
    //         icon: "success",
    //         timer: 1500,
    //         showConfirmButton: false
    //     });
    // });

    // PENTING: Pindahkan event handler .remove_field ke luar dari event click induknya (.pilihobat)
    // Ini agar event click hapus tidak menumpuk (double bind) setiap kali Anda memilih obat baru.
    $(".draftbillingobat").on("click", ".remove_field", function(e) {
        e.preventDefault();
        $(this).closest('.row').remove();
    });
    $(document).ready(function() {
        $("#namadiagnosa").autocomplete({
            source: function(request, response) {
                // Hanya kirim AJAX jika panjang karakter > 3
                if (request.term.length > 3) {
                    $.ajax({
                        url: "{{ route('search.diagnosa') }}", // Sesuaikan dengan nama route Anda
                        dataType: "json",
                        data: {
                            term: request.term
                        },
                        success: function(data) {
                            response(data);
                        }
                    });
                } else {
                    response([]); // Kosongkan dropdown jika <= 3 karakter
                }
            },
            minLength: 4, // Trigger autocomplete baru berjalan saat karakter minimal 4 (> 3)
            select: function(event, ui) {
                $("#namadiagnosa").val(ui.item.value);
                $("#kodediagnosa").val(ui.item.kode);
                return false;
            }
        });
    });
    $(document).ready(function() {
        ambilriwayatbilling()
    })
    $(document).on('change', '.check-paket', function() {
        let $row = $(this).closest('.row');
        if ($(this).is(':checked')) {
            $row.find('.status-paket-val').val(1);
            $row.css('background-color', '#f0faff'); // Beri highlight biru muda jika PAKET
        } else {
            $row.find('.status-paket-val').val(0);
            $row.css('background-color', 'transparent');
        }
    });

    function ambilriwayatbilling() {
        idkunjungan = $('#idkunjungan').val()
        spinner = $('#loader')
        spinner.show();
        $.ajax({
            type: 'post',
            data: {
                _token: "{{ csrf_token() }}",
                idkunjungan
            },
            url: '<?= route('ambilriwayatbilling') ?>',
            success: function(response) {
                spinner.hide();
                $('.v_riwayat_billing').html(response);
            }
        });
    }
    $(".hasillab").on('click', function(event) {
        kode_kunjungan = $(this).attr('kode_kunjungan')
        spinner = $('#loader')
        spinner.show();
        $.ajax({
            type: 'post',
            data: {
                _token: "{{ csrf_token() }}",
                kode_kunjungan
            },
            url: '<?= route('ambilhasillab') ?>',
            success: function(response) {
                spinner.hide();
                $('.v_h').html(response);
            }
        });
    });
</script>
