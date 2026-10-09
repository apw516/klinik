<?php

use App\Http\Controllers\authController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\dataMasterController;
use App\Http\Controllers\kasirFarmasiController;
use App\Http\Controllers\poliklinikController;
use App\Http\Controllers\rekamedisController;
use Illuminate\Support\Facades\Route;

Route::get('/', [authController::class, 'index']);
Route::get('/login', [authController::class, 'index'])->middleware('guest')->name('login');
Route::get('/logout', [authController::class, 'logout'])->name('logout');
Route::post('/login', [authController::class, 'authenticate']);
Route::post('/register', [authController::class, 'register'])->name('register');
Route::get('/dashboard', [dashboardController::class, 'index']);

Route::get('/icd10/data', [dataMasterController::class, 'getDataIcd'])->name('icd10.data');
Route::post('/storeicd10', [dataMasterController::class, 'storeicd10'])->name('icd10.store');
Route::put('/icd10/update', [dataMasterController::class, 'updateICD10'])->name('icd10.update');

Route::get('/indexstokpersediaan', [dataMasterController::class, 'indexstokpersediaan'])->name('indexstokpersediaan');
Route::get('/indexmasterpasien', [dataMasterController::class, 'indexmasterpasien'])->name('indexmasterpasien');
Route::post('/master-pasien/json', [dataMasterController::class, 'indexdatamasterpasien'])->name('masterpasien.json');
Route::get('/indexmasterbarang', [dataMasterController::class, 'indexmasterbarang'])->name('indexmasterbarang');
Route::get('/indexdataobatgenerik', [dataMasterController::class, 'indexdataobatgenerik'])->name('indexdataobatgenerik');
Route::get('/indexdataicd10', [dataMasterController::class, 'indexdataicd10'])->name('indexdataicd10');
Route::get('/indexdataicd9', [dataMasterController::class, 'indexdataicd9'])->name('indexdataicd9');
Route::get('/indexdatatarifpelayanan', [dataMasterController::class, 'indexdatatarifpelayanan'])->name('indexdatatarifpelayanan');
Route::get('/indexdatapegawai', [dataMasterController::class, 'indexdatapegawai'])->name('indexdatapegawai');
Route::get('/indexdataunit', [dataMasterController::class, 'indexdataunit'])->name('indexdataunit');
Route::get('/indexdataprovinsi', [dataMasterController::class, 'indexdataprovinsi'])->name('indexdataprovinsi');
Route::get('/indexdatakabupatenkota', [dataMasterController::class, 'indexdatakabupatenkota'])->name('indexdatakabupatenkota');
Route::get('/indexdatakecamatan', [dataMasterController::class, 'indexdatakecamatan'])->name('indexdatakecamatan');
Route::get('/indexdatadesa', [dataMasterController::class, 'indexdatadesa'])->name('indexdatadesa');
Route::get('/indexdatauser', [dataMasterController::class, 'indexdatauser'])->name('indexdatauser');
Route::get('/route.cari.generik', [dataMasterController::class, 'cariGenerik'])->name('route.cari.generik');
Route::get('/route.cari.provinsi', [dataMasterController::class, 'cariProvinsi'])->name('route.cari.provinsi');
Route::get('/route.cari.kabupaten', [dataMasterController::class, 'cariKabupaten'])->name('route.cari.kabupaten');
Route::get('/route.cari.kecamatan', [dataMasterController::class, 'cariKecamatan'])->name('route.cari.kecamatan');
Route::get('/route.cari.desa', [dataMasterController::class, 'cariDesa'])->name('route.cari.desa');
Route::get('/cari-supplier', [dataMasterController::class, 'cariSupplier'])->name('cari-supplier');
Route::post('/simpanmasterbarang', [dataMasterController::class, 'simpanmasterbarang'])->name('simpanmasterbarang');
Route::post('/simpanmastergenerik', [dataMasterController::class, 'simpanmastergenerik'])->name('simpanmastergenerik');
Route::post('/simpansupplier', [dataMasterController::class, 'simpansupplier'])->name('simpansupplier');
Route::post('/simpanstokbaranginjek', [dataMasterController::class, 'simpanstokbaranginjek'])->name('simpanstokbaranginjek');
Route::post('/hapusunit', [dataMasterController::class, 'hapusunit'])->name('hapusunit');
Route::post('/simpanunit', [dataMasterController::class, 'simpanunit'])->name('simpanunit');
Route::post('/simpaneditunit', [dataMasterController::class, 'simpaneditunit'])->name('simpaneditunit');
Route::post('/simpaneditharga', [dataMasterController::class, 'simpaneditharga'])->name('simpaneditharga');
Route::post('/simpanpasien', [dataMasterController::class, 'simpanpasien'])->name('simpanpasien');
Route::post('/simpanstatuspasien', [dataMasterController::class, 'simpanstatuspasien'])->name('simpanstatuspasien');
Route::post('/ambilformeditpasien', [dataMasterController::class, 'ambilformeditpasien'])->name('ambilformeditpasien');
Route::post('/simpaneditpasien', [dataMasterController::class, 'simpaneditpasien'])->name('simpaneditpasien');
Route::post('/ambilinfosediaan', [dataMasterController::class, 'ambilinfosediaan'])->name('ambilinfosediaan');
Route::post('/simpandesa', [dataMasterController::class, 'simpandesa'])->name('simpandesa');
Route::get('/updateNomorRM', [dataMasterController::class, 'updateNomorRM'])->name('updateNomorRM');
Route::post('/sinkronisasirm', [dataMasterController::class, 'sinkronisasirm'])->name('sinkronisasirm');
Route::post('/simpanpegawai', [dataMasterController::class, 'simpanpegawai'])->name('simpanpegawai');
Route::post('/simpanpegawaiedit', [dataMasterController::class, 'simpanpegawaiedit'])->name('simpanpegawaiedit');
Route::post('/ambildatapegawai', [dataMasterController::class, 'ambildatapegawai'])->name('ambildatapegawai');
Route::post('/hapuspegawai', [dataMasterController::class, 'hapuspegawai'])->name('hapuspegawai');
Route::post('/ambildatauser', [dataMasterController::class, 'ambildatauser'])->name('ambildatauser');
Route::post('/hapususer', [dataMasterController::class, 'hapususer'])->name('hapususer');
Route::post('/simpanedituser', [dataMasterController::class, 'simpanedituser'])->name('simpanedituser');
Route::post('/barang/store', [dataMasterController::class, 'barangstore'])->name('barang/store');
Route::post('/barang/edit', [dataMasterController::class, 'barangedit'])->name('simpaneditmasterbarang');
Route::post('/hapusmasterbarang', [dataMasterController::class, 'hapusmasterbarang'])->name('hapusmasterbarang');
Route::post('/ambilformeditbarang', [dataMasterController::class, 'ambilformeditbarang'])->name('ambilformeditbarang');
Route::post('/stok-obat/data', [dataMasterController::class, 'dataobat']);
Route::post('simpanstokpersediaan', [dataMasterController::class, 'simpanstokpersediaan'])->name('simpanstokpersediaan');
Route::post('simpantarifbaru', [dataMasterController::class, 'simpantarifbaru'])->name('simpantarifbaru');
Route::post('simpaneditpersediaan', [dataMasterController::class, 'simpaneditpersediaan'])->name('simpaneditpersediaan');
Route::post('stok-obat/proses-retur', [dataMasterController::class, 'returstokpersediaan'])->name('stok-obat/proses-retur');
Route::post('/tarif/simpan', [dataMasterController::class, 'simpanTarifBaru'])->name('simpantarifbaru');
Route::post('/tarif/update', [dataMasterController::class, 'updateTarif'])->name('updatetarif');
Route::post('/tarif/hapus', [dataMasterController::class, 'hapusTarif'])->name('hapustarif');

Route::get('/indexdaftarpelayanan', [rekamedisController::class, 'indexdaftarpelayanan'])->name('indexdaftarpelayanan');
Route::get('/indexriwayatpendaftaran', [rekamedisController::class, 'indexriwayatpendaftaran'])->name('indexriwayatpendaftaran');
Route::post('/caridatapasien', [rekamedisController::class, 'caridatapasien'])->name('caridatapasien');
Route::post('/master-pasien/data', [rekamedisController::class, 'getDataPasien'])->name('masterpasien.data');
Route::post('/ambilformpendaftaran', [rekamedisController::class, 'ambilformpendaftaran'])->name('ambilformpendaftaran');
Route::post('/simpanpendaftaranpasien', [rekamedisController::class, 'simpanpendaftaranpasien'])->name('simpanpendaftaranpasien');
Route::post('/simpaneditpendaftaranpasien', [rekamedisController::class, 'simpaneditpendaftaranpasien'])->name('simpaneditpendaftaranpasien');
Route::post('/formeditkunjungan', [rekamedisController::class, 'formeditkunjungan'])->name('formeditkunjungan');
Route::post('/simpaneditstatus', [rekamedisController::class, 'simpaneditstatus'])->name('simpaneditstatus');
Route::post('/ambildetailkunjungan', [rekamedisController::class, 'ambildetailkunjungan'])->name('ambildetailkunjungan');
Route::post('/ambildetailkunjungan_billing', [rekamedisController::class, 'ambildetailkunjungan_billing'])->name('ambildetailkunjungan_billing');
Route::post('/ambildetailkunjungan_editttv', [rekamedisController::class, 'ambildetailkunjungan_editttv'])->name('ambildetailkunjungan_editttv');
Route::post('/ambilriwayatpendaftaran', [rekamedisController::class, 'ambilriwayatpendaftaran'])->name('ambilriwayatpendaftaran');
Route::post('/ambilforminputlayanan', [rekamedisController::class, 'ambilforminputlayanan'])->name('ambilforminputlayanan');
Route::post('/simpanbilling', [rekamedisController::class, 'simpanbilling'])->name('simpanbilling');
Route::post('/simpanbatalkunjungan', [rekamedisController::class, 'simpanbatalkunjungan'])->name('simpanbatalkunjungan');
Route::post('/simpanHasilLab', [rekamedisController::class, 'simpanHasilLab'])->name('simpanHasilLab');
Route::post('/cek_kesiapan_cetak_lab', [rekamedisController::class, 'cekKesiapanCetak'])->name('cek_kesiapan_cetak_lab');
Route::get('cetak_nota_laboratorium/{kode}', [rekamedisController::class, 'cetakNota'])
     ->name('cetak.nota.lab');
//antrian
Route::get('/indexdataantrian', [rekamedisController::class, 'indexdataantrian'])->name('indexdataantrian');
Route::post('/ambildataantrian', [rekamedisController::class, 'ambildataantrian'])->name('ambildataantrian');
Route::post('/ambilformupdateantrian', [rekamedisController::class, 'ambilformupdateantrian'])->name('ambilformupdateantrian');
Route::post('/simpaneditstatusantrian', [rekamedisController::class, 'simpaneditstatusantrian'])->name('simpaneditstatusantrian');
Route::post('/ambilriwayatkunjungan', [rekamedisController::class, 'ambilriwayatkunjungan'])->name('ambilriwayatkunjungan');


//poliklinik
Route::get('/indexdatapasienpoli', [poliklinikController::class, 'indexdatapasienpoli'])->name('indexdatapasienpoli');
Route::post('/ambildatapasien', [poliklinikController::class, 'ambildatapasien'])->name('ambildatapasien');
Route::post('/ambilformerm', [poliklinikController::class, 'ambilformerm'])->name('ambilformerm');
Route::post('/simpancatatanmedis', [poliklinikController::class, 'simpancatatanmedis'])->name('simpancatatanmedis');
Route::post('/ambilriwayatbilling', [poliklinikController::class, 'ambilriwayatbilling'])->name('ambilriwayatbilling');
Route::post('/ambilriwayatresep', [poliklinikController::class, 'ambilriwayatresep'])->name('ambilriwayatresep');
Route::post('/ambilhasillab', [poliklinikController::class, 'ambilhasillab'])->name('ambilhasillab');
Route::get('/search-diagnosa', [poliklinikController::class, 'searchDiagnosa'])->name('search.diagnosa');

Route::get('/indexorderobatpasien', [kasirFarmasiController::class, 'indexorderobatpasien'])->name('indexorderobatpasien');
Route::get('/indexlogsesikasir', [kasirFarmasiController::class, 'indexlogsesikasir'])->name('indexlogsesikasir');
Route::post('/simpansesikasir', [kasirFarmasiController::class, 'simpansesikasir'])->name('simpansesikasir');
Route::post('/tutupsesikasir', [kasirFarmasiController::class, 'tutupsesikasir'])->name('tutupsesikasir');
Route::get('/indexkartustokobat', [kasirFarmasiController::class, 'indexkartustokobat'])->name('indexkartustokobat');
Route::get('/indexdatapasienkasirfarmasi', [kasirFarmasiController::class, 'indexdatapasienkasirfarmasi'])->name('indexdatapasienkasirfarmasi');
Route::get('/indexlogtransaksikasir', [kasirFarmasiController::class, 'indexlogtransaksikasir'])->name('indexlogtransaksikasir');
Route::get('/indexriwayattagihan', [kasirFarmasiController::class, 'indexriwayattagihan'])->name('indexriwayattagihan');
Route::post('/ambildataorderobatpasien', [kasirFarmasiController::class, 'ambildataorderobatpasien'])->name('ambildataorderobatpasien');
Route::post('/ambildatapasienkasirfarmasi', [kasirFarmasiController::class, 'ambildatapasienkasirfarmasi'])->name('ambildatapasienkasirfarmasi');
Route::post('/ambillogtransaksikasir', [kasirFarmasiController::class, 'ambillogtransaksikasir'])->name('ambillogtransaksikasir');
Route::post('/ambilsesikasir', [kasirFarmasiController::class, 'ambilsesikasir'])->name('ambilsesikasir');
Route::post('/ambilriwayattagihanpasien', [kasirFarmasiController::class, 'ambilriwayattagihanpasien'])->name('ambilriwayattagihanpasien');
Route::post('/ambilformpembayarankasir', [kasirFarmasiController::class, 'ambilformpembayarankasir'])->name('ambilformpembayarankasir');
Route::post('/ambilformpemberianobat', [kasirFarmasiController::class, 'ambilformpemberianobat'])->name('ambilformpemberianobat');
Route::post('/ambildataorderobat', [kasirFarmasiController::class, 'ambildataorderobat'])->name('ambildataorderobat');
Route::post('/ambildataorderresep', [kasirFarmasiController::class, 'ambildataorderresep'])->name('ambildataorderresep');
Route::post('/ambildatatagihan', [kasirFarmasiController::class, 'ambildatatagihan'])->name('ambildatatagihan');
Route::post('/terimaresep', [kasirFarmasiController::class, 'terimaresep'])->name('terimaresep');
Route::post('/simpanpembayaran', [kasirFarmasiController::class, 'simpanpembayaran'])->name('simpanpembayaran');
Route::post('/returorderobat', [kasirFarmasiController::class, 'returorderobat'])->name('returorderobat');
Route::post('/returlayanan', [kasirFarmasiController::class, 'returlayanan'])->name('returlayanan');
Route::post('/returpembayaran', [kasirFarmasiController::class, 'returpembayaran'])->name('returpembayaran');
Route::post('/detailpembayaran', [kasirFarmasiController::class, 'detailpembayaran'])->name('detailpembayaran');
Route::post('/detailtagihan', [kasirFarmasiController::class, 'detailtagihan'])->name('detailtagihan');
Route::post('/savenewbill', [kasirFarmasiController::class, 'savenewbill'])->name('savenewbill');
Route::post('/saveobt', [kasirFarmasiController::class, 'saveobt'])->name('saveobt');
Route::post('/berikanobatpasien', [kasirFarmasiController::class, 'berikanobatpasien'])->name('berikanobatpasien');
Route::get('/kartu-stok.data', [kasirFarmasiController::class, 'getKartuStok'])->name('kartu-stok.data');
Route::get('/kasir/cetak-struk/{idheader}', [kasirFarmasiController::class, 'cetaknotakasir'])->name('kasir/cetak-struk');


Route::get('/layanan/check-payment-count', [kasirFarmasiController::class, 'checkPaymentCount'])->name('layanan.checkPaymentCount');