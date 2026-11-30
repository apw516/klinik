<table class="table table-sm table-hover table-bordered" id="tabelpasien">
    <thead>
        <th>Nomor Antrian</th>
        <th>Tanggal masuk</th>
        <th>Nomor RM</th>
        <th>Nama Pasien</th>
        <th>Unit</th>
        <th>Dokter</th>
        <th>Keluhan</th>
        <th>Jam diperiksa</th>
        <th>Status</th>
        <th class="text-center">Action</th>
    </thead>
    <tbody>
        @foreach ($data as $item)
            <tr class="">
                <td>{{ $item->nomor_antrian }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tgl_entry)->translatedFormat('d-m-Y / H:i') }}</td>
                <td>{{ $item->nomor_rm }}</td>
                <td>{{ $item->nama_pasien }}</td>
                <td>
                    @if ($item->jenis_kunjungan == 3)
                        <h5><span class="badge text-bg-warning">PASIEN TEBUS OBAT</span></h5>
                    @else
                        {{ $item->nama_unit }}
                    @endif
                </td>
                <td>{{ $item->nama_dokter }}</td>
                <td>{{ $item->keluhan_utama }}</td>
                <td>{{ \Carbon\Carbon::parse($item->time)->format('H:i') }}</td>
                <td>
                    @if ($item->status_periksa == 1)
                        <i class="bi bi-clipboard-check-fill text-danger"></i> Belum diperiksa
                    @else
                        <i class="bi bi-clipboard-check-fill text-success"></i> Sudah diperiksa <br>
                    @endif
                </td>
                <td class="text-center">
                    <button class="btn btn-success pilihpasien" idkunjungan="{{ $item->id }}"><i
                            class="bi bi-file-earmark-plus"></i></button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<script>
    $(function() {
        $("#tabelpasien").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "pageLength": 12,
            "searching": true,
            "ordering": false,
        })
    });
    $(".pilihpasien").on('click', function(event) {
        idkunjungan = $(this).attr('idkunjungan')
        spinner = $('#loader')
        spinner.show();
        $.ajax({
            type: 'post',
            data: {
                _token: "{{ csrf_token() }}",
                idkunjungan
            },
            url: '<?= route('ambilformerm') ?>',
            error: function(response) {
                spinner.hide();
                alert('error')
            },
            success: function(response) {
                spinner.hide();
                $('.v_1').attr('hidden', true)
                $('.v_2').removeAttr('hidden', true)
                $('.v_erm').html(response);
            }
        });
    });
</script>
