<div class="card">
    <div class="card-header">Detail transaksi</div>
    <div class="card-body">
        <table class="table table-hover table-bordered align-middle" id="tabelTransaksi">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No.</th>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>No. RM / Nama Pasien</th>
                    {{-- <th>Unit Tujuan</th> --}}
                    <th class="text-end">Sub Total Tagihan</th>
                    <th class="text-end">Bayar</th>
                    <th class="text-end">Diskon</th>
                    <th class="text-end">Kembalian</th>
                    <th class="text-end">Total Tagihan</th>
                    <th class="text-end">Metode Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @php $grandTotalTF = 0; @endphp
                @php $grandTotalTUNAI = 0; @endphp
                @forelse($pendapatan as $key => $d)
                    @php $grandTotal += $d->total_neto; @endphp
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td><span class="fw-bold text-primary">{{ $d->id_transaksi }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($d->tgl_transaksi)->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="fw-bold">{{ $d->nomor_rm }}</div>
                            <small class="text-muted">{{ $d->nama_pasien }}</small>
                        </td>
                        {{-- <td><span class="badge bg-info text-dark">{{ $d->nama_unit }}</span></td> --}}

                        <td class="text-end fw-bold text-dark">
                            {{ number_format($d->total_bruto, 0, ',', '.') }}
                        </td>
                        <td class="text-end text-success">
                            {{ number_format($d->bayar, 0, ',', '.') }}
                        </td>
                        <td class="text-end text-success">
                            {{ number_format($d->total_diskon, 0, ',', '.') }}
                        </td>
                        <td class="text-end text-danger">
                            {{ number_format($d->kembalian, 0, ',', '.') }}
                        </td>
                        <td class="text-end text-danger">
                            {{ number_format($d->total_neto, 0, ',', '.') }}
                        </td>
                        <td>
                            @if ($d->metode_pembayaran == '2')
                                Transfer
                            @else
                                Tunai
                            @endif
                        </td>
                    </tr>
                    @if ($d->metode_pembayaran == 2)
                        @php
                            $grandTotalTF += $d->total_neto;
                        @endphp
                    @else
                        @php
                            $grandTotalTUNAI += $d->total_neto;
                        @endphp
                    @endif
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted italic">Data tidak ditemukan untuk periode
                            ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="table-secondary">
                <tr>
                    <th colspan="5" class="text-end">TOTAL PENDAPATAN TUNAI:</th>
                    <th class="text-center" colspan="4">
                        {{ 'Rp ' . number_format($grandTotalTUNAI, 0, ',', '.') }}
                    </th>
                    <th colspan="4"></th>
                </tr>
                <tr>
                    <th colspan="5" class="text-end">TOTAL PENDAPATAN TRANSFER / NON TUNAI:</th>
                    <th class="text-center" colspan="4">
                        {{ 'Rp ' . number_format($grandTotalTF, 0, ',', '.') }}
                    </th>
                    <th colspan="4"></th>
                </tr>
                <tr>
                    <th colspan="5" class="text-end">GRAND TOTAL PENDAPATAN :</th>
                    <th class="text-center" colspan="4">
                        {{ 'Rp ' . number_format($grandTotal, 0, ',', '.') }}
                    </th>
                    <th colspan="4"></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<div class="card">
    <div class="card-header">Data Pengeluaran</div>
    <div class="card-body">
        <table class="table table-sm table-bordered table-hover align-middle" id="tabelDetailPengeluaran">
            <thead class="table-light">
                <tr>
                    <th>Tanggal entry</th>
                    <th>PIC</th>
                    <th>Keterangan</th>
                    <th class="text-end">Nominal</th>
                    <th class="text-center" style="width: 80px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($detail as $d)
                    <tr id="row-pengeluaran-{{ $d->id }}">
                        <td>{{ $d->tgl_entry }}</td>
                        <td>{{ $d->nama_pic }}</td>
                        <td>{{ $d->keterangan }}</td>
                        <td class="text-end">Rp {{ number_format($d->total ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm btn-hapus-pengeluaran"
                                data-id="{{ $d->id }}" title="Hapus">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-2">Tidak ada data pengeluaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    $(document).on('click', '.btn-hapus-pengeluaran', function() {
        const id = $(this).data('id');
        const row = $('#row-pengeluaran-' + id);

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data pengeluaran yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('pengeluaran.destroy') }}",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id
                    },
                    success: function(res) {
                        if (res.status) {
                            row.fadeOut(250, function() {
                                $(this).remove();
                                if ($('#tabelDetailPengeluaran tbody tr').length ===
                                    0) {
                                    $('#tabelDetailPengeluaran tbody').html(
                                        '<tr><td colspan="5" class="text-center text-muted py-2">Tidak ada data pengeluaran.</td></tr>'
                                    );
                                }
                            });

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: res.message ||
                                    'Data pengeluaran berhasil dihapus.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire('Gagal', res.message || 'Data gagal dihapus.',
                                'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire(
                            'Error',
                            xhr.responseJSON?.message ||
                            'Terjadi kesalahan saat menghapus data.',
                            'error'
                        );
                    }
                });
            }
        });
    });
</script>
