  @foreach ($dataobat as $d)
      <div class="row text-xs align-items-center mb-2 border-bottom pb-2">
          <!-- Nama & Kode Barang -->
          <div class="form-group col-md-3">
              <label class="fw-bold mb-1">Nama Obat</label>
              <input readonly type="text" class="form-control form-control-sm text-xs" name="namabarang"
                  value="{{ $d->nama_tarif }}">
              <input hidden readonly type="text" name="kodebarang" value="{{ $d->kode_barang }}">
              <input hidden readonly type="text" name="harga2" value="">
              <input hidden readonly type="text" name="kode_kunjungan" value="{{ $d->id_kunjungan }}">
          </div>

          <!-- Stok -->
          <div hidden class="form-group col-md-1">
              <label class="fw-bold mb-1">Stok</label>
              <input readonly type="text" class="form-control form-control-sm text-xs text-center" name="stok"
                  value="">
          </div>

          <!-- Qty -->
          <div class="form-group col-md-1">
              <label class="fw-bold mb-1">Qty</label>
              <input type="number" min="1" class="form-control form-control-sm text-xs text-center fw-bold"
                  name="qty" value="{{ $d->jumlah }}">
          </div>
          @php
              $array = isset($d->aturan_pakai) ? array_map('trim', explode(',', $d->aturan_pakai)) : [];
          @endphp

          <div class="form-group col-md-4">
              <label class="fw-bold mb-1 d-block">Aturan Pakai</label>
              <div class="d-flex flex-wrap gap-2 bg-light p-2 rounded border">

                  <!-- Waktu Makan -->
                  <div class="form-check form-check-inline mb-0">
                      <input class="form-check-input" type="checkbox" name="sebelum_makan" value="Sebelum Makan"
                          {{ in_array('Sebelum Makan', $array) ? 'checked' : '' }}>
                      <label class="form-check-label text-xs">Sebelum
                          Makan</label>
                  </div>

                  <div class="form-check form-check-inline mb-0">
                      <input class="form-check-input" type="checkbox" name="sesudah_makan" value="Sesudah Makan"
                          {{ in_array('Sesudah Makan', $array) ? 'checked' : '' }}>
                      <label class="form-check-label text-xs">Sesudah
                          Makan</label>
                  </div>

                  <!-- Pembatas baris kecil -->
                  <div class="w-100 my-0 border-top" style="opacity:0.2;">
                  </div>

                  <!-- Sesi Minum -->
                  <div class="form-check form-check-inline mb-0">
                      <input class="form-check-input" type="checkbox" name="pagi" value="Pagi"
                          {{ in_array('Pagi', $array) ? 'checked' : '' }}>
                      <label class="form-check-label text-xs">Pagi</label>
                  </div>

                  <div class="form-check form-check-inline mb-0">
                      <input class="form-check-input" type="checkbox" name="siang" value="Siang"
                          {{ in_array('Siang', $array) ? 'checked' : '' }}>
                      <label class="form-check-label text-xs">Siang</label>
                  </div>

                  <div class="form-check form-check-inline mb-0">
                      <input class="form-check-input" type="checkbox" name="sore" value="Sore"
                          {{ in_array('Sore', $array) ? 'checked' : '' }}>
                      <label class="form-check-label text-xs">Sore</label>
                  </div>

                  <div class="form-check form-check-inline mb-0">
                      <input class="form-check-input" type="checkbox" name="malam" value="Malam"
                          {{ in_array('Malam', $array) ? 'checked' : '' }}>
                      <label class="form-check-label text-xs">Malam</label>
                  </div>

              </div>
          </div>
          <!-- Kolom Keterangan Tambahan -->
          <div class="form-group col-md-2">
              <label class="fw-bold mb-1">Keterangan</label>
              <input type="text" class="form-control form-control-sm text-xs" name="keterangan_obat"
                  placeholder="Contoh: masukan pesan atau catatan ..." value="{{ $d->signa }}">
          </div>

          <!-- Paket Status -->
          <div class="form-group col-md-1 text-center">
              <label class="fw-bold mb-1 d-block">gol</label>
              <input readonly type="text" class="form-control form-control-sm text-xs"
                  value="{{ $d->golongan_obat }}" name="gol_obat" placeholder="Contoh: masukan pesan atau catatan ...">
          </div>
          <div hidden class="form-group col-md-1 text-center">
              <label class="fw-bold mb-1 d-block">Paket?</label>
              <div class="form-check form-switch d-inline-block mt-1">
                  <input class="form-check-input check-paket" type="checkbox" name="is_paket" value="1"
                      @if ($d->status_paket == 'YA') checked @endif>
                  <input type="hidden" class="status-paket-val" name="status_paket" value="0"
                      @if ($d->status_paket == 'TIDAK') checked @endif>
              </div>
          </div>

          <!-- Tombol Hapus Row -->
          <div class="col-md-1 text-center mt-3">
              <i class="bi bi-x-square-fill remove_field text-danger fs-5 style="cursor: pointer;"
                  title="Hapus Obat"></i>
          </div>
      </div>
  @endforeach
