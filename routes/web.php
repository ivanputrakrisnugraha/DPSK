<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// // halaman utama
// Route::get('/', function () {
//     return view('welcome');
// });

// ==================================================DISINI TEMPAT HALAMAN UTAMA DARI SETIAP ROLE ========================================================================================
// halaman dashboard kepala kantor===================================
Route::get('/dashboardkepalakantor', function () {
    return view('KEPALAKANTOR.menukepalakantor');
});

// halaman dashboard operator 1
Route::get('/dashboaroperator1', function () {
    return view('OPERATOR1.menuoperator1');
});

// halaman dashboard operator 2
Route::get('/dashboaroperator2', function () {
    return view('OPERATOR2.menuoperator2');
});

// halaman dashboard operator 2
Route::get('/menuadmin', function () {
    return view('ADMIN.menuadmin');
});

// ====================================================DISINI BAGIAN KEPALA KANTOR YAAAAAA ========================================================================================
// DISINI BAGIAN mitra&sekolah ===================================

Route::get('/mitra&sekolahkepala', function () {
    return view('KEPALAKANTOR.mitra&sekolahkepala');
})->name('mitra&sekolahkepala');

Route::get('/inputmitrakepala', function () {
    return view('KEPALAKANTOR.inputmitrakepala');
})->name('inputmitrakepala');

Route::get('/editmitrakepala', function () {
    return view('KEPALAKANTOR.editmitrakepala');
})->name('editmitrakepala');

Route::get('/inputsekolahkepala', function () {
    return view('KEPALAKANTOR.inputsekolahkepala');
})->name('inputsekolahkepala');

Route::get('/editsekolahkepala', function () {
    return view('KEPALAKANTOR.editsekolahkepala');
})->name('editsekolahkepala');


// DISINI BAGIAN nilai aktuaria =============================
Route::get('/nilaiaktuariakepala', function () {
    return view('KEPALAKANTOR.nilaiaktuariakepala');
})->name('nilaiaktuariakepala');

Route::get('/datanilaiaktuariakepala', function () {
    return view('KEPALAKANTOR.datanilaiaktuariakepala');
})->name('datanilaiaktuariakepala');


// DISINI BAGIAN KEPENSIUNAN ===================================

Route::get('/pengajuanpensiunkepala', function () {
    return view('KEPALAKANTOR.pengajuanpensiunkepala');
})->name('pengajuanpensiunkepala');

Route::get('/perubahanpensiunkepala', function () {
    return view('KEPALAKANTOR.perubahanpensiunkepala');
})->name('perubahanpensiunkepala');

Route::get('/lihatpensiunkepala', function () {
    return view('KEPALAKANTOR.lihatpensiunkepala');
})->name('lihatpensiunkepala');

Route::get('/manfaatkepala', function () {
    return view('KEPALAKANTOR.manfaatkepala');
})->name('manfaatkepala');

Route::get('/riwayatkepala', function () {
    return view('KEPALAKANTOR.riwayatkepala');
})->name('riwayatkepala');

Route::get('/daftarterminasikepala', function () {
    return view('KEPALAKANTOR.daftarterminasikepala');
})->name('daftarterminasikepala');

Route::get('/detailterminasipensiunkepala', function () {
    return view('KEPALAKANTOR.detailterminasipensiunkepala');
})->name('detailterminasipensiunkepala');

Route::get('/pemberianmanfaatkepala', function () {
    return view('KEPALAKANTOR.pemberianmanfaatkepala');
})->name('pemberianmanfaatkepala');

Route::get('/pemberianmanfaatcekkepala', function () {
    return view('KEPALAKANTOR.pemberianmanfaatcekkepala');
})->name('pemberianmanfaatcekkepala');

Route::get('/riwayatmanfaatkepala', function () {
    return view('KEPALAKANTOR.riwayatmanfaatkepala');
})->name('riwayatmanfaatkepala');

Route::get('/daftarpensiunkepala', function () {
    return view('KEPALAKANTOR.daftarpensiunkepala');
})->name('daftarpensiunkepala');

Route::get('/pengajuanpensiunkepala', function () {
    return view('KEPALAKANTOR.pengajuanpensiunkepala');
})->name('pengajuanpensiunkepala');

Route::get('/riwayatmanfaat1kepala', function () {
    return view('KEPALAKANTOR.riwayatmanfaat1kepala');
})->name('riwayatmanfaat1kepala');

Route::get('/riwayatmanfaatcekkepala', function () {
    return view('KEPALAKANTOR.riwayatmanfaatcekkepala');
})->name('riwayatmanfaatcekkepala');

Route::get('/formpengajuanpensiunkepala', function () {
    return view('KEPALAKANTOR.formpengajuanpensiunkepala');
})->name('formpengajuanpensiunkepala');

Route::get('/detailpensiunkepala', function () {
    return view('KEPALAKANTOR.detailpensiunkepala');
})->name('detailpensiunkepala');

Route::get('/ubahpensiunkepala', function () {
    return view('KEPALAKANTOR.ubahpensiunkepala');
})->name('ubahpensiunkepala');

Route::get('/daftarpesertakepala', function () {
    return view('KEPALAKANTOR.daftarpesertakepala');
})->name('daftarpesertakepala');

Route::get('/ubahpesertakepala', function () {
    return view('KEPALAKANTOR.ubahpesertakepala');
})->name('ubahpesertakepala');

Route::get('/pendaftaranpesertakepala', function () {
    return view('KEPALAKANTOR.pendaftaranpesertakepala');
})->name('pendaftaranpesertakepala');

Route::get('/detailpesertakepala', function () {
    return view('KEPALAKANTOR.detailpesertakepala');
})->name('detailpesertakepala');

Route::get('/tanggunganpesertakepala', function () {
    return view('KEPALAKANTOR.tanggunganpesertakepala');
})->name('tanggunganpesertakepala');

Route::get('/ahliwarispesertakepala', function () {
    return view('KEPALAKANTOR.ahliwarispesertakepala');
})->name('ahliwarispesertakepala');

Route::get('/tambahanggotapesertakepala', function () {
    return view('KEPALAKANTOR.tambahanggotapesertakepala');
})->name('tambahanggotapesertakepala');

Route::get('/editanggotaahliwarispesertakepala', function () {
    return view('KEPALAKANTOR.editanggotaahliwarispesertakepala');
})->name('editanggotaahliwarispesertakepala');

Route::get('/ubahahliwarispesertakepala1', function () {
    return view('KEPALAKANTOR.ubahahliwarispesertakepala1');
})->name('ubahahliwarispesertakepala1');

// DISINI BAGIAN KEPESERTAAN ===================================
Route::get('/iuranpesertakepala', function () {
    return view('KEPALAKANTOR.iuranpesertakepala');
})->name('iuranpesertakepala');

Route::get('/bukamitrakepala', function () {
    return view('KEPALAKANTOR.bukamitrakepala');
})->name('bukamitrakepala');

Route::get('/daftarpesertaiurankepala', function () {
    return view('KEPALAKANTOR.daftarpesertaiurankepala');
})->name('daftarpesertaiurankepala');

Route::get('/daftarpesertaiuran1kepala', function () {
    return view('KEPALAKANTOR.daftarpesertaiuran1kepala');
})->name('daftarpesertaiuran1kepala');

Route::get('/editpesertaiurankepala', function () {
    return view('KEPALAKANTOR.editpesertaiurankepala');
})->name('editpesertaiurankepala');



// =======================================================DISINI BAGIAN OPERATOR 2 YAAAAAAAA ========================================================================================

// DISINI BAGIAN mitra&sekolah =============================

Route::get('/mitra&sekolahope2', function () {
    return view('OPERATOR2.mitra&sekolahope2');
});
Route::get('/inputmitraope2', function () {
    return view('OPERATOR2.inputmitraope2');
})->name('inputmitraope2');

Route::get('/inputsekolahope2', function () {
    return view('OPERATOR2.inputsekolahope2');
})->name('inputsekolahope2');

Route::get('/editsekolahope2', function () {
    return view('OPERATOR2.editsekolahope2');
})->name('editsekolahope2');

Route::get('/editmitraope2', function () {
    return view('OPERATOR2.editmitraope2');
})->name('editmitraope2');

//DISINI BAGIAN nilai aktuaria=============================

Route::get('/nilaiaktuariaope2', function () {
    return view('OPERATOR2.nilaiaktuariaope2');
})->name('nilaiaktuariaope2');

Route::get('/datanilaiaktuariaope2', function () {
    return view('OPERATOR2.datanilaiaktuariaope2');
})->name('datanilaiaktuariaope2');

// =======================================================DISINI BAGIAN OPERATOR 1 YAAAAAAAA ========================================================================================

// DISINI BAGIAN mitra&sekolah =============================
Route::get('/daftarpesertaope1', function () {
    return view('OPERATOR1.daftarpesertaope1');
})->name('daftarpesertaope1');

Route::get('/pendaftaranpesertaope1', function () {
    return view('OPERATOR1.pendaftaranpesertaope1');
})->name('pendaftaranpesertaope1');

Route::get('/ubahpesertaope1', function () {
    return view('OPERATOR1.ubahpesertaope1');
})->name('ubahpesertaope1');

Route::get('/detailpesertaope1', function () {
    return view('OPERATOR1.detailpesertaope1');
})->name('detailpesertaope1');

Route::get('/tanggunganpesertaope1', function () {
    return view('OPERATOR1.tanggunganpesertaope1');
})->name('tanggunganpesertaope1');

Route::get('/ahliwarispesertaope1', function () {
    return view('OPERATOR1.ahliwarispesertaope1');
})->name('ahliwarispesertaope1');

Route::get('/tambahanggotapesertaope1', function () {
    return view('OPERATOR1.tambahanggotapesertaope1');
})->name('tambahanggotapesertaope1');

Route::get('/editanggotaahliwarispesertaope1', function () {
    return view('OPERATOR1.editanggotaahliwarispesertaope1');
})->name('editanggotaahliwarispesertaope1');

Route::get('/ubahahliwarispesertaope1', function () {
    return view('OPERATOR1.ubahahliwarispesertaope1');
})->name('ubahahliwarispesertaope1');


// ==================================================DISINI TEMPAT adminnnnnnn ========================================================================================
// halaman dashboard kepala kantor===================================

Route::get('/daftarpesertaadmin', function () {
    return view('ADMIN.daftarpesertaadmin');
})->name('daftarpesertaadmin');

Route::get('/pendaftaranpesertaadmin', function () {
    return view('ADMIN.pendaftaranpesertaadmin');
})->name('pendaftaranpesertaadmin');

Route::get('/ubahpesertaadmin', function () {
    return view('ADMIN.ubahpesertaadmin');
})->name('ubahpesertaadmin');

Route::get('/detailpesertaadmin', function () {
    return view('ADMIN.detailpesertaadmin');
})->name('detailpesertaadmin');

Route::get('/tanggunganpesertaadmin', function () {
    return view('ADMIN.tanggunganpesertaadmin');
})->name('tanggunganpesertaadmin');

Route::get('/editanggotaahliwarispesertaadmin', function () {
    return view('ADMIN.editanggotaahliwarispesertaadmin');
})->name('editanggotaahliwarispesertaadmin');

Route::get('/tambahanggotapesertaadmin', function () {
    return view('ADMIN.tambahanggotapesertaadmin');
})->name('tambahanggotapesertaadmin');

Route::get('/ahliwarispesertaadmin', function () {
    return view('ADMIN.ahliwarispesertaadmin');
})->name('ahliwarispesertaadmin');

Route::get('/ubahahliwarispesertaadmin1', function () {
    return view('ADMIN.ubahahliwarispesertaadmin1');
})->name('ubahahliwarispesertaadmin1');

Route::get('/iuranpesertaadmin', function () {
    return view('ADMIN.iuranpesertaadmin');
})->name('iuranpesertaadmin');

Route::get('/bukamitraadmin', function () {
    return view('ADMIN.bukamitraadmin');
})->name('bukamitraadmin');

Route::get('/daftarpesertaiuranadmin', function () {
    return view('ADMIN.daftarpesertaiuranadmin');
})->name('daftarpesertaiuranadmin');

Route::get('/daftarpesertaiuran1admin', function () {
    return view('ADMIN.daftarpesertaiuran1admin');
})->name('daftarpesertaiuran1admin ');

Route::get('/editpesertaiuranadmin', function () {
    return view('ADMIN.editpesertaiuranadmin');
})->name('editpesertaiuranadmin');

Route::get('/mitra&sekolahadmin', function () {
    return view('ADMIN.mitra&sekolahadmin');
})->name('mitra&sekolahadmin');

Route::get('/inputmitraadmin', function () {
    return view('ADMIN.inputmitraadmin');
})->name('inputmitraadmin');

Route::get('/editmitraadmin', function () {
    return view('ADMIN.editmitraadmin');
})->name('editmitraadmin');

Route::get('/inputsekolahadmin', function () {
    return view('ADMIN.inputsekolahadmin');
})->name('inputsekolahadmin');

Route::get('/editsekolahadmin', function () {
    return view('ADMIN.editsekolahadmin');
})->name('editsekolahadmin');

Route::get('/nilaiaktuariaadmin', function () {
    return view('ADMIN.nilaiaktuariaadmin');
})->name('nilaiaktuariaadmin');

Route::get('/datanilaiaktuariaadmin', function () {
    return view('ADMIN.datanilaiaktuariaadmin');
})->name('datanilaiaktuariaadmin');

Route::get('/pengajuanpensiunadmin', function () {
    return view('ADMIN.pengajuanpensiunadmin');
})->name('pengajuanpensiunadmin');

Route::get('/formpengajuanpensiunadmin', function () {
    return view('ADMIN.formpengajuanpensiunadmin');
})->name('formpengajuanpensiunadmin');

Route::get('/daftarpensiunadmin', function () {
    return view('ADMIN.daftarpensiunadmin');
})->name('daftarpensiunadmin');

Route::get('/detailpensiunadmin', function () {
    return view('ADMIN.detailpensiunadmin');
})->name('detailpensiunadmin');

Route::get('/ubahpensiunadmin', function () {
    return view('ADMIN.ubahpensiunadmin');
})->name('ubahpensiunadmin');

Route::get('/pemberianmanfaatadmin', function () {
    return view('ADMIN.pemberianmanfaatadmin');
})->name('pemberianmanfaatadmin');

Route::get('/pemberianmanfaatcekadmin', function () {
    return view('ADMIN.pemberianmanfaatcekadmin');
})->name('pemberianmanfaatcekadmin');

Route::get('/riwayatmanfaatadmin', function () {
    return view('ADMIN.riwayatmanfaatadmin');
})->name('riwayatmanfaatadmin');

Route::get('/riwayatmanfaat1admin', function () {
    return view('ADMIN.riwayatmanfaat1admin');
})->name('riwayatmanfaat1admin');

Route::get('/riwayatmanfaatcekadmin', function () {
    return view('ADMIN.riwayatmanfaatcekadmin');
})->name('riwayatmanfaatcekadmin');

Route::get('/daftarterminasiadmin', function () {
    return view('ADMIN.daftarterminasiadmin');
})->name('daftarterminasiadmin');

Route::get('/detailterminasipensiunadmin', function () {
    return view('ADMIN.detailterminasipensiunadmin');
})->name('detailterminasipensiunadmin');






