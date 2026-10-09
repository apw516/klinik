  <table class="table table-sm table-bordered text-center">
      <thead>
          <th>Tanggal masuk</th>
          <th>Unit</th>
          <th>Dokter</th>
          <th>Keluhan Utama</th>
          <th>Status Kunjungan</th>
          <th></th>
      </thead>
      <tbody>
          @foreach ($data_kunjungan as $t)
              <tr>
                  <td>{{ \Carbon\Carbon::parse($t->tgl_masuk)->locale('id')->translatedFormat('d F Y') }}
                      | {{ $t->counter }}</td>
                  <td>{{ $t->nama_unit }}</td>
                  <td>{{ $t->nama_dokter }}</td>
                  <td>{{ $t->keluhan_utama }}</td>
                  <td class="text-center">
                      @if ($t->status_kunjungan == 1)
                          aktif
                      @elseif ($t->status_kunjungan == 2)
                          Selesai
                      @elseif ($t->status_kunjungan == 3)
                          Batal
                      @endif
                  </td>
                  <td>
                      <button class="btn btn-sm btn-warning editstatus" data-bs-toggle="tooltip"
                          data-bs-title="edit status kunjungan ..." idkunjungan="{{ $t->id }}"><i
                              class="bi bi-pencil-square"></i></button>
                      <button class="btn btn-sm btn-info detailkunjungan" data-bs-toggle="tooltip"
                          data-bs-title="lihat detail kunjungan ... " idkunjungan="{{ $t->id }}"><i
                              class="bi bi-eye"></i></button>
                  </td>
              </tr>
          @endforeach
      </tbody>
  </table>
  <script>
      $(".editstatus").on('click', function(event) {
          idkunjungan = $(this).attr('idkunjungan')
          $('#modaleditkunjungan').modal('show');
          spinner = $('#loader')
          spinner.show();
          $.ajax({
              type: 'post',
              data: {
                  _token: "{{ csrf_token() }}",
                  idkunjungan
              },
              url: '<?= route('formeditkunjungan') ?>',
              success: function(response) {
                  spinner.hide();
                  $('.v_edit_kunjungan').html(response);
              }
          });
      });
      $(".detailkunjungan").on('click', function(event) {
          idkunjungan = $(this).attr('idkunjungan')
          $('#modaldetailkunjungan').modal('show');
          spinner = $('#loader')
          spinner.show();
          $.ajax({
              type: 'post',
              data: {
                  _token: "{{ csrf_token() }}",
                  idkunjungan
              },
              url: '<?= route('ambildetailkunjungan') ?>',
              success: function(response) {
                  spinner.hide();
                  $('.v_detail_kunjungan').html(response);
              }
          });
      });

      function simpaneditstatus() {
          Swal.fire({
              title: "Anda yakin ?",
              text: "status kunjungan akan diedit !",
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#3085d6",
              cancelButtonColor: "#d33",
              confirmButtonText: "Ya, edit !"
          }).then((result) => {
              if (result.isConfirmed) {
                  status = $('#status_kunjungan').val()
                  id = $('#idkunjungan').val()
                  keluhanutama = $('#keluhanutamaedit').val()
                  spinner = $('#loader')
                  spinner.show();
                  $.ajax({
                      async: true,
                      type: 'post',
                      dataType: 'json',
                      data: {
                          _token: "{{ csrf_token() }}",
                          id,
                          status,
                          keluhanutama
                      },
                      url: '<?= route('simpaneditstatus') ?>',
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
                              ambilriwayatkunjungan()
                              $('#modaleditkunjungan').modal('hide');

                          }
                      }
                  });
              }
          });
      }
  </script>
