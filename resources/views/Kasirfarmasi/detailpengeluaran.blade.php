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
