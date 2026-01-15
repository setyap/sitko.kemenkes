<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Auth\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    // return view('welcome');
    return redirect()->route('login');
    // echo 'test';
});

// Route::redirect('/', 'auth/login');
Route::get('/boost', 'UtilsController@boost');
Route::get('/boost2', 'UtilsController@boost2');
Route::get('/optimize', 'UtilsController@optimize');
Route::get('/get_manual_data', 'UtilsController@get_data');

// Route::get('/', [Auth\AuthController::class, 'index']);
Route::redirect('login', 'auth/login')->name('login');
Route::redirect('register', 'auth/login')->name('register');
Route::redirect('logout', 'auth/logout')->name('logout');

Route::namespace('Auth')->prefix('auth')->group(function () {
    Route::get('/login', 'AuthController@index_login')->name('auth.login.form');
    // Route::post('/login', 'AuthController@go_login')->name('auth.login.post'); //diubah routenya
    Route::post('/log_in', 'AuthController@go_login')->name('auth.login.post'); //diubah routenya
    Route::get('/logout', 'AuthController@logout')->name('auth.logout');
    Route::post('/reset', 'AuthController@postReset')->name('auth.reset');
    Route::post('/update_password', 'AuthController@update_password')->name('auth.update_password');
    Route::post('/update_account', 'AuthController@update_account')->name('auth.update_account');

    // Route::get('/reset/{token}/{email}', 'AuthController@getReset')->name('auth.reset.get');
    // Route::post('/reset/{token}/{email}', 'AuthController@postResetAction')->name('auth.reset.action');
    // Route::get('/jsonUKKGP2SP', 'DashboardController@jsonUKKGP2SP')->name('auth.jsonUKKGP2SP');
});

Route::middleware('auth')->group(function () {

    // Scope Puskesmas
    Route::prefix('puskesmas')->middleware('userscope:puskesmas')->namespace('Backend')->group(function () {
        Route::get('/', 'PuskesmasController@index')->name('pkm.index');
        Route::post('/dashboard/list_ukk', 'PuskesmasController@get_list_ukk')->name('pkm.dashboard.list_ukk');
        Route::get('/entry_data', 'PuskesmasController@entry_data')->name('pkm.entry_data');
        Route::get('/laporan', 'PuskesmasController@laporan')->name('pkm.laporan');
        Route::get('/profile', 'PuskesmasController@profile')->name('pkm.profile');
        Route::get('/skrining_kesehatan', 'PuskesmasController@skrining_kesehatan')->name('pkm.skrining_kesehatan');
        Route::post('/saveSkriningKesehatan', 'PuskesmasController@saveSkriningKesehatan')->name('pkm.saveSkriningKesehatan');

        Route::get('/rekapPAK', 'PuskesmasController@RekapPAK')->name('pkm.RekapPAK');
        Route::get('/rekapUKK', 'PuskesmasController@RekapUKK')->name('pkm.RekapUKK');
        Route::get('/rekapKerjas', 'PuskesmasController@RekapKerjas')->name('pkm.RekapKerjas');
        Route::get('/rekapFisikPKM', 'PuskesmasController@RekapFisikPKM')->name('pkm.RekapFisikPKM');
        Route::get('/rekapKebjas', 'PuskesmasController@RekapKebjas')->name('pkm.RekapKebjas');
        Route::get('/rekapKelga', 'PuskesmasController@RekapKelga')->name('pkm.RekapKelga');
        Route::get('/rekapPelKesga', 'PuskesmasController@RekapPelKesga')->name('pkm.RekapPelKesga');

        Route::get('/rekapPAK_pdf', 'PuskesmasController@RekapPAK_pdf')->name('pkm.RekapPAK_pdf');
        Route::get('/rekapUKK_pdf', 'PuskesmasController@RekapUKK_pdf')->name('pkm.RekapUKK_pdf');
        Route::get('/rekapKerjas_pdf', 'PuskesmasController@RekapKerjas_pdf')->name('pkm.RekapKerjas_pdf');
        Route::get('/rekapFisikPKM_pdf', 'PuskesmasController@RekapFisikPKM_pdf')->name('pkm.RekapFisikPKM_pdf');
        Route::get('/rekapKebjas_pdf', 'PuskesmasController@RekapKebjas_pdf')->name('pkm.RekapKebjas_pdf');
        Route::get('/rekapKelga_pdf', 'PuskesmasController@RekapKelga_pdf')->name('pkm.RekapKelga_pdf');
        Route::get('/rekapPelKesga_pdf', 'PuskesmasController@RekapPelKesga_pdf')->name('pkm.RekapPelKesga_pdf');
        Route::get('/rekapSkriningPasien_pdf', 'PuskesmasController@rekapSkriningPasien_pdf')->name('pkm.RekapSkriningPasien_pdf');

        Route::get('/rekapPAK_excel', 'PuskesmasController@RekapPAK_excel')->name('pkm.RekapPAK_excel');
        Route::get('/rekapUKK_excel', 'PuskesmasController@RekapUKK_excel')->name('pkm.RekapUKK_excel');
        Route::get('/rekapKerjas_excel', 'PuskesmasController@RekapKerjas_excel')->name('pkm.RekapKerjas_excel');
        Route::get('/rekapFisikPKM_excel', 'PuskesmasController@RekapFisikPKM_excel')->name('pkm.RekapFisikPKM_excel');
        Route::get('/rekapKebjas_excel', 'PuskesmasController@RekapKebjas_excel')->name('pkm.RekapKebjas_excel');
        Route::get('/rekapKelga_excel', 'PuskesmasController@RekapKelga_excel')->name('pkm.RekapKelga_excel');
        Route::get('/rekapPelKesga_excel', 'PuskesmasController@RekapPelKesga_excel')->name('pkm.RekapPelKesga_excel');
        Route::get('/rekapSkriningPasien_excel', 'PuskesmasController@rekapSkriningPasien_excel')->name('pkm.RekapSkriningPasien_excel');

        Route::post('/getrekapPAK', 'PuskesmasController@getRekapPAK')->name('pkm.getRekapPAK');
        Route::post('/getrekapUKK', 'PuskesmasController@getRekapUKK')->name('pkm.getRekapUKK');
        Route::post('/getrekapKerjas', 'PuskesmasController@getRekapKerjas')->name('pkm.getRekapKerjas');
        Route::post('/getrekapFisik', 'PuskesmasController@getRekapFisik')->name('pkm.getRekapFisik');
        Route::post('/getrekapKebjas', 'PuskesmasController@getRekapKebjas')->name('pkm.getRekapKebjas');
        Route::post('/getrekapKelga', 'PuskesmasController@getRekapKelga')->name('pkm.getRekapKelga');
        Route::post('/getrekapPelKesga', 'PuskesmasController@getRekapPelKesga')->name('pkm.getRekapPelKesga');

        Route::post('/save_tahunan', 'PuskesmasController@save_Tahunan')->name('pkm.save_Tahunan');
        Route::post('/save_bulanan', 'PuskesmasController@save_Bulanan')->name('pkm.save_Bulanan');
        Route::post('/getDataVariabel', 'PuskesmasController@getDataVariabel')->name('pkm.getDataVariabel');

        Route::post('/profile_Save', 'PuskesmasController@profile_Save')->name('pkm.profile_Save');
        Route::post('/save_PAK', 'PuskesmasController@save_PAK')->name('pkm.save_PAK');
        Route::post('/getdataPAK', 'PuskesmasController@getdataPAK')->name('pkm.getdataPAK');
        Route::post('/getdataUKK', 'PuskesmasController@get_UKK_PKM')->name('pkm.get_UKK_PKM');
        Route::post('/save_pemb_ukk', 'PuskesmasController@save_Pembinaan_UKK')->name('pkm.save_Pembinaan_UKK');
        Route::post('/del_ukk', 'PuskesmasController@delete_UKK')->name('pkm.delete_UKK');
        Route::post('/get_ukkid', 'PuskesmasController@get_UKK_byid')->name('pkm.get_UKK_byid');
        Route::post('/save_ukk', 'PuskesmasController@save_UKK')->name('pkm.save_UKK');

        Route::post('/getdataPerusahaan', 'PuskesmasController@get_Perusahaan_PKM')->name('pkm.get_Perusahaan_PKM');
        Route::post('/getbinaKerja', 'PuskesmasController@get_bina_Kerja')->name('pkm.get_bina_Kerja');
        Route::post('/savebinaKerja', 'PuskesmasController@save_bina_kerja')->name('pkm.save_bina_kerja');
        Route::post('/get_perusahaanid', 'PuskesmasController@get_Perusahaan_byId')->name('pkm.get_Perusahaan_byId');
        Route::post('/save_perusahaan', 'PuskesmasController@save_Perusahaan')->name('pkm.save_Perusahaan');
        Route::post('/del_perusahaan', 'PuskesmasController@delete_Perusahaan')->name('pkm.delete_Perusahaan');

        Route::post('/get_fisikpuskesmas', 'PuskesmasController@get_Fisik_kesmas')->name('pkm.get_Fisik_kesmas');
        Route::post('/save_fisikpuskesmas', 'PuskesmasController@save_Fisik_kesmas')->name('pkm.save_Fisik_kesmas');

        Route::post('/get_kebjas_sekolah', 'PuskesmasController@get_kebjas_Sekolah')->name('pkm.get_kebjas_Sekolah');
        Route::post('/save_kebjas_sekolah', 'PuskesmasController@save_kebjas_Sekolah')->name('pkm.save_kebjas_Sekolah');

        Route::post('/get_kelompok_bugar', 'PuskesmasController@get_kelompok_bugar')->name('pkm.get_kelompok_bugar');
        Route::post('/save_kelompok_bugar', 'PuskesmasController@save_kelompok_bugar')->name('pkm.save_kelompok_bugar');

        Route::post('/get_kebjas_lansia', 'PuskesmasController@get_kebjas_Lansia')->name('pkm.get_kebjas_Lansia');
        Route::post('/save_kebjas_lansia', 'PuskesmasController@save_kebjas_Lansia')->name('pkm.save_kebjas_Lansia');

        Route::post('/get_kebjas_asn', 'PuskesmasController@get_kebjas_Asn')->name('pkm.get_kebjas_Asn');
        Route::post('/get_kebjas_asn_id', 'PuskesmasController@get_kebjas_ASN_id')->name('pkm.get_kebjas_ASN_id');
        Route::post('/save_kebjas_asn', 'PuskesmasController@save_kebjas_ASN')->name('pkm.save_kebjas_ASN');
        Route::post('/del_kebjas_asn', 'PuskesmasController@del_kebjas_ASN')->name('pkm.del_kebjas_ASN');

        Route::post('/get_kebjas_haji', 'PuskesmasController@get_kebjas_Haji')->name('pkm.get_kebjas_Haji');
        Route::post('/get_kebjas_haji_id', 'PuskesmasController@get_kebjas_Haji_id')->name('pkm.get_kebjas_Haji_id');
        Route::post('/save_kebjas_haji', 'PuskesmasController@save_kebjas_Haji')->name('pkm.save_kebjas_Haji');
        Route::post('/del_kebjas_haji', 'PuskesmasController@del_kebjas_Haji')->name('pkm.del_kebjas_Haji');

        Route::post('/get_kelga_bumil', 'PuskesmasController@get_kelga_Bumil')->name('pkm.get_kelga_Bumil');
        Route::post('/save_kelga_bumil', 'PuskesmasController@save_kelga_bumil')->name('pkm.save_kelga_bumil');

        Route::post('/get_pel_kesorga', 'PuskesmasController@get_Pel_Kesorga')->name('pkm.get_Pel_Kesorga');
        Route::post('/save_pel_kesorga', 'PuskesmasController@save_Pel_Kesorga')->name('pkm.save_Pel_Kesorga');

        Route::post('/get_kelga_masyarakat', 'PuskesmasController@get_kelga_Masyarakat')->name('pkm.get_kelga_Masyarakat');
        Route::post('/get_kelga_masyarakat_id', 'PuskesmasController@get_kelga_Masyarakat_id')->name('pkm.get_kelga_Masyarakat_id');
        Route::post('/save_kelga_masyarakat', 'PuskesmasController@save_kelga_Masyarakat')->name('pkm.save_kelga_Masyarakat');
        Route::post('/del_kelga_masyarakat', 'PuskesmasController@del_kelga_Masyarakat')->name('pkm.del_kelga_Masyarakat');

        Route::post('/get_data_dukung', 'PuskesmasController@get_Data_Dukung')->name('pkm.get_Data_Dukung');
        Route::post('/save_data_dukung', 'PuskesmasController@save_Data_Dukung')->name('pkm.save_Data_Dukung');
        Route::post('/del_data_dukung', 'PuskesmasController@del_Data_Dukung')->name('pkm.del_Data_Dukung');
        Route::post('/view_data_dukung', 'PuskesmasController@view_Data_Dukung')->name('pkm.view_Data_Dukung');

    });

    // Scope kotkab
    Route::prefix('kota')->middleware('userscope:kotkab')->namespace('Backend')->group(function () {
        Route::get('/', 'KabupatenController@index')->name('kotkab.index');
        Route::get('/entry_data', 'KabupatenController@entry_data')->name('kotkab.entry_data');
        Route::post('/saveSkriningKesehatan', 'KabupatenController@saveSkriningKesehatan')->name('kotkab.saveSkriningKesehatan');
        Route::post('/getSkrining_Id', 'KabupatenController@getSkrining_Id')->name('kotkab.getSkrining_Id');
        Route::post('/delSkrining_Id', 'KabupatenController@delSkrining_Id')->name('kotkab.delSkrining_Id');

        Route::get('/skrining_kesehatan_pasien', 'KabupatenController@skrining_kesehatan_pasien')->name('kotkab.skrining_kesehatan_pasien');
        Route::get('/rekapskriningpasien_pdf', 'KabupatenController@rekapSkriningPasien_pdf')->name('kotkab.rekapSkriningPasien_pdf');
        Route::get('/rekapskriningpasien_excel', 'KabupatenController@rekapSkriningPasien_excel')->name('kotkab.rekapSkriningPasien_excel');

        Route::get('/rekapskriningpekerja_pdf', 'KabupatenController@rekapSkriningPekerja_pdf')->name('kotkab.rekapSkriningPekerja_pdf');
        Route::get('/rekapskriningpekerja_excel', 'KabupatenController@rekapSkriningPekerja_excel')->name('kotkab.rekapSkriningPekerja_excel');

        // Route::get('/profile', 'KabupatenController@profile')->name('kota.profile');

        // Management Data
        Route::get('/data_user', 'KabupatenController@data_user')->name('kotkab.data_user');
        Route::get('/data_puskesmas', 'KabupatenController@data_puskesmas')->name('kotkab.data_puskesmas');

        // Get Data Management
        Route::post('/get_data_user', 'KabupatenController@get_Data_Users')->name('kotkab.get_Data_User');
        Route::post('/get_data_puskesmas', 'KabupatenController@get_Data_Puskesmas')->name('kotkab.get_Data_Puskesmas');

        // Get Single Data Management
        Route::post('/get_puskesmas_id', 'KabupatenController@get_Puskesmas_id')->name('kotkab.get_Puskesmas_id');
        Route::post('/get_user_id', 'KabupatenController@get_User_id')->name('kotkab.get_User_id');

        // Save Data Management
        Route::post('/save_user', 'KabupatenController@save_user')->name('kotkab.save_user');
        Route::post('/save_puskesmas', 'KabupatenController@save_puskesmas')->name('kotkab.save_puskesmas');

        // Delete Data Management
        Route::post('/del_user', 'KabupatenController@del_user')->name('kotkab.del_user');
        Route::post('/del_puskesmas', 'KabupatenController@del_puskesmas')->name('kotkab.del_puskesmas');

        // Laporan
        Route::get('/laporan', 'KabupatenController@laporan')->name('kotkab.laporan');

        // View Laporan
        Route::get('/rekapPAK', 'KabupatenController@RekapPAK')->name('kotkab.RekapPAK');
        Route::get('/rekapUKK', 'KabupatenController@RekapUKK')->name('kotkab.RekapUKK');
        Route::get('/rekapKerjas', 'KabupatenController@RekapKerjas')->name('kotkab.RekapKerjas');
        Route::get('/rekapFisikPKM', 'KabupatenController@RekapFisikPKM')->name('kotkab.RekapFisikPKM');
        Route::get('/rekapKebjas', 'KabupatenController@RekapKebjas')->name('kotkab.RekapKebjas');
        Route::get('/rekapKelga', 'KabupatenController@RekapKelga')->name('kotkab.RekapKelga');
        Route::get('/rekapPelKesga', 'KabupatenController@RekapPelKesga')->name('kotkab.RekapPelKesga');

        // Get Data Laporan
        Route::post('/getrekapPAK', 'KabupatenController@getRekapPAK')->name('kotkab.getRekapPAK');
        Route::post('/getrekapUKK', 'KabupatenController@getRekapUKK')->name('kotkab.getRekapUKK');
        Route::post('/getrekapKerjas', 'KabupatenController@getRekapKerjas')->name('kotkab.getRekapKerjas');
        Route::post('/getrekapFisik', 'KabupatenController@getRekapFisik')->name('kotkab.getRekapFisik');
        Route::post('/getrekapKebjas', 'KabupatenController@getRekapKebjas')->name('kotkab.getRekapKebjas');
        Route::post('/getrekapKelga', 'KabupatenController@getRekapKelga')->name('kotkab.getRekapKelga');
        Route::post('/getrekapPelKesga', 'KabupatenController@getRekapPelKesga')->name('kotkab.getRekapPelKesga');

        // Get Rekap PDF (Unused)
        Route::get('/rekapPAK_pdf', 'KabupatenController@RekapPAK_pdf')->name('kotkab.RekapPAK_pdf');
        Route::get('/rekapUKK_pdf', 'KabupatenController@RekapUKK_pdf')->name('kotkab.RekapUKK_pdf');
        Route::get('/rekapKerjas_pdf', 'KabupatenController@RekapKerjas_pdf')->name('kotkab.RekapKerjas_pdf');
        Route::get('/rekapFisikPKM_pdf', 'KabupatenController@RekapFisikPKM_pdf')->name('kotkab.RekapFisikPKM_pdf');
        Route::get('/rekapKebjas_pdf', 'KabupatenController@RekapKebjas_pdf')->name('kotkab.RekapKebjas_pdf');
        Route::get('/rekapKelga_pdf', 'KabupatenController@RekapKelga_pdf')->name('kotkab.RekapKelga_pdf');
        Route::get('/rekapPelKesga_pdf', 'KabupatenController@RekapPelKesga_pdf')->name('kotkab.RekapPelKesga_pdf');
        Route::get('/rekapSkriningPasien_pdf', 'KabupatenController@rekapSkriningPasien_pdf')->name('kotkab.RekapSkriningPasien_pdf');

        // Get Rekap Excel
        Route::get('/rekapPAK_excel', 'KabupatenController@RekapPAK_excel')->name('kotkab.RekapPAK_excel');
        Route::get('/rekapUKK_excel', 'KabupatenController@RekapUKK_excel')->name('kotkab.RekapUKK_excel');
        Route::get('/rekapKerjas_excel', 'KabupatenController@RekapKerjas_excel')->name('kotkab.RekapKerjas_excel');
        Route::get('/rekapFisikPKM_excel', 'KabupatenController@RekapFisikPKM_excel')->name('kotkab.RekapFisikPKM_excel');
        Route::get('/rekapKebjas_excel', 'KabupatenController@RekapKebjas_excel')->name('kotkab.RekapKebjas_excel');
        Route::get('/rekapKelga_excel', 'KabupatenController@RekapKelga_excel')->name('kotkab.RekapKelga_excel');
        Route::get('/rekapPelKesga_excel', 'KabupatenController@RekapPelKesga_excel')->name('kotkab.RekapPelKesga_excel');
        Route::get('/rekapSkriningPasien_excel', 'KabupatenController@rekapSkriningPasien_excel')->name('kotkab.RekapSkriningPasien_excel');
    });

    // Scope Provinsi
    Route::prefix('provinsi')->middleware('userscope:provinsi')->namespace('Backend')->group(function () {
        Route::get('/', 'ProvinsiController@index')->name('provinsi.index');
        Route::get('/entry_data', 'ProvinsiController@entry_data')->name('provinsi.entry_data');
        Route::get('/skrining_kesehatan_pasien', 'ProvinsiController@skrining_kesehatan_pasien')->name('provinsi.skrining_kesehatan_pasien');
        // Route::get('/profile', 'KabupatenController@profile')->name('kota.profile');

        Route::get('/rekapskriningpekerja_pdf', 'ProvinsiController@rekapSkriningPekerja_pdf')->name('provinsi.rekapSkriningPekerja_pdf');
        Route::get('/rekapskriningpekerja_excel', 'ProvinsiController@rekapSkriningPekerja_excel')->name('provinsi.rekapSkriningPekerja_excel');

        Route::get('/rekapskriningpasien_pdf', 'ProvinsiController@rekapSkriningPasien_pdf')->name('provinsi.rekapSkriningPasien_pdf');
        Route::get('/rekapskriningpasien_excel', 'ProvinsiController@rekapSkriningPasien_excel')->name('provinsi.rekapSkriningPasien_excel');

        // Management Data
        Route::get('/data_user', 'ProvinsiController@data_user')->name('provinsi.data_user');
        Route::get('/data_kabupaten', 'ProvinsiController@data_kabupaten')->name('provinsi.data_kabupaten');
        Route::get('/data_puskesmas', 'ProvinsiController@data_puskesmas')->name('provinsi.data_puskesmas');

        // Get Data Management
        Route::post('/get_data_user', 'ProvinsiController@get_Data_Users')->name('provinsi.get_Data_User');
        Route::post('/get_data_kabupaten', 'ProvinsiController@get_Data_Kabupaten')->name('provinsi.get_Data_Kabupaten');
        Route::post('/get_data_puskesmas', 'ProvinsiController@get_Data_Puskesmas')->name('provinsi.get_Data_Puskesmas');

        // Get Single Data Management
        Route::post('/get_kabupaten_id', 'ProvinsiController@get_Kabupaten_id')->name('provinsi.get_Kabupaten_id');
        Route::post('/get_puskesmas_id', 'ProvinsiController@get_Puskesmas_id')->name('provinsi.get_Puskesmas_id');
        Route::post('/get_user_id', 'ProvinsiController@get_User_id')->name('provinsi.get_User_id');

        // Save Data Management
        Route::post('/save_kabupaten', 'ProvinsiController@save_kabupaten')->name('provinsi.save_kabupaten');
        Route::post('/save_user', 'ProvinsiController@save_user')->name('provinsi.save_user');
        Route::post('/save_puskesmas', 'ProvinsiController@save_puskesmas')->name('provinsi.save_puskesmas');

        // Delete Data Management
        Route::post('/del_user', 'ProvinsiController@del_user')->name('provinsi.del_user');
        Route::post('/del_puskesmas', 'ProvinsiController@del_puskesmas')->name('provinsi.del_puskesmas');
        Route::post('/del_kabupaten', 'ProvinsiController@del_kabupaten')->name('provinsi.del_kabupaten');

        // Laporan
        Route::get('/laporan', 'ProvinsiController@laporan')->name('provinsi.laporan');

        // View Laporan
        Route::get('/rekapPAK', 'ProvinsiController@RekapPAK')->name('provinsi.RekapPAK');
        Route::get('/rekapUKK', 'ProvinsiController@RekapUKK')->name('provinsi.RekapUKK');
        Route::get('/rekapKerjas', 'ProvinsiController@RekapKerjas')->name('provinsi.RekapKerjas');
        Route::get('/rekapFisikPKM', 'ProvinsiController@RekapFisikPKM')->name('provinsi.RekapFisikPKM');
        Route::get('/rekapKebjas', 'ProvinsiController@RekapKebjas')->name('provinsi.RekapKebjas');
        Route::get('/rekapKelga', 'ProvinsiController@RekapKelga')->name('provinsi.RekapKelga');
        Route::get('/rekapPelKesga', 'ProvinsiController@RekapPelKesga')->name('provinsi.RekapPelKesga');

        // Get Data Laporan
        Route::post('/getrekapPAK', 'ProvinsiController@getRekapPAK')->name('provinsi.getRekapPAK');
        Route::post('/getrekapUKK', 'ProvinsiController@getRekapUKK')->name('provinsi.getRekapUKK');
        Route::post('/getrekapKerjas', 'ProvinsiController@getRekapKerjas')->name('provinsi.getRekapKerjas');
        Route::post('/getrekapFisik', 'ProvinsiController@getRekapFisik')->name('provinsi.getRekapFisik');
        Route::post('/getrekapKebjas', 'ProvinsiController@getRekapKebjas')->name('provinsi.getRekapKebjas');
        Route::post('/getrekapKelga', 'ProvinsiController@getRekapKelga')->name('provinsi.getRekapKelga');
        Route::post('/getrekapPelKesga', 'ProvinsiController@getRekapPelKesga')->name('provinsi.getRekapPelKesga');

        // Get Rekap PDF (Unused)
        Route::get('/rekapPAK_pdf', 'ProvinsiController@RekapPAK_pdf')->name('provinsi.RekapPAK_pdf');
        Route::get('/rekapUKK_pdf', 'ProvinsiController@RekapUKK_pdf')->name('provinsi.RekapUKK_pdf');
        Route::get('/rekapKerjas_pdf', 'ProvinsiController@RekapKerjas_pdf')->name('provinsi.RekapKerjas_pdf');
        Route::get('/rekapFisikPKM_pdf', 'ProvinsiController@RekapFisikPKM_pdf')->name('provinsi.RekapFisikPKM_pdf');
        Route::get('/rekapKebjas_pdf', 'ProvinsiController@RekapKebjas_pdf')->name('provinsi.RekapKebjas_pdf');
        Route::get('/rekapKelga_pdf', 'ProvinsiController@RekapKelga_pdf')->name('provinsi.RekapKelga_pdf');
        Route::get('/rekapPelKesga_pdf', 'ProvinsiController@RekapPelKesga_pdf')->name('provinsi.RekapPelKesga_pdf');
        Route::get('/rekapSkriningPasien_pdf', 'ProvinsiController@rekapSkriningPasien_pdf')->name('provinsi.RekapSkriningPasien_pdf');

        // Get Rekap Excel
        Route::get('/rekapPAK_excel', 'ProvinsiController@RekapPAK_excel')->name('provinsi.RekapPAK_excel');
        Route::get('/rekapUKK_excel', 'ProvinsiController@RekapUKK_excel')->name('provinsi.RekapUKK_excel');
        Route::get('/rekapKerjas_excel', 'ProvinsiController@RekapKerjas_excel')->name('provinsi.RekapKerjas_excel');
        Route::get('/rekapFisikPKM_excel', 'ProvinsiController@RekapFisikPKM_excel')->name('provinsi.RekapFisikPKM_excel');
        Route::get('/rekapKebjas_excel', 'ProvinsiController@RekapKebjas_excel')->name('provinsi.RekapKebjas_excel');
        Route::get('/rekapKelga_excel', 'ProvinsiController@RekapKelga_excel')->name('provinsi.RekapKelga_excel');
        Route::get('/rekapPelKesga_excel', 'ProvinsiController@RekapPelKesga_excel')->name('provinsi.RekapPelKesga_excel');
        Route::get('/rekapSkriningPasien_excel', 'ProvinsiController@rekapSkriningPasien_excel')->name('provinsi.RekapSkriningPasien_excel');
    });

    // Scope Pusat
    Route::prefix('pusat')->middleware('userscope:nasional')->namespace('Backend')->group(function () {
        Route::get('/', 'PusatController@index')->name('pusat.index');
        Route::get('/entry_data', 'PusatController@entry_data')->name('pusat.entry_data');
        // Route::get('/profile', 'KabupatenController@profile')->name('kota.profile');

        Route::get('/rekapskriningpekerja_pdf', 'PusatController@rekapSkriningPekerja_pdf')->name('pusat.rekapSkriningPekerja_pdf');
        Route::get('/rekapskriningpekerja_excel', 'PusatController@rekapSkriningPekerja_excel')->name('pusat.rekapSkriningPekerja_excel');

        // Management Data
        Route::get('/data_user', 'PusatController@data_user')->name('pusat.data_user');
        Route::get('/data_provinsi', 'PusatController@data_provinsi')->name('pusat.data_provinsi');
        Route::get('/data_kabupaten', 'PusatController@data_kabupaten')->name('pusat.data_kabupaten');
        Route::get('/data_puskesmas', 'PusatController@data_puskesmas')->name('pusat.data_puskesmas');

        // Get Data Management
        Route::post('/get_data_user', 'PusatController@get_Data_Users')->name('pusat.get_Data_User');
        Route::post('/get_data_provinsi', 'PusatController@get_Data_Provinsi')->name('pusat.get_Data_Provinsi');
        Route::post('/get_data_kabupaten', 'PusatController@get_Data_Kabupaten')->name('pusat.get_Data_Kabupaten');
        Route::post('/get_data_puskesmas', 'PusatController@get_Data_Puskesmas')->name('pusat.get_Data_Puskesmas');

        // Get Single Data Management
        Route::post('/get_provinsi_id', 'PusatController@get_Provinsi_id')->name('pusat.get_Provinsi_id');
        Route::post('/get_kabupaten_id', 'PusatController@get_Kabupaten_id')->name('pusat.get_Kabupaten_id');
        Route::post('/get_puskesmas_id', 'PusatController@get_Puskesmas_id')->name('pusat.get_Puskesmas_id');
        Route::post('/get_user_id', 'PusatController@get_User_id')->name('pusat.get_User_id');

        // Save Data Management
        Route::post('/save_provinsi', 'PusatController@save_provinsi')->name('pusat.save_provinsi');
        Route::post('/save_kabupaten', 'PusatController@save_kabupaten')->name('pusat.save_kabupaten');
        Route::post('/save_user', 'PusatController@save_user')->name('pusat.save_user');
        Route::post('/save_puskesmas', 'PusatController@save_puskesmas')->name('pusat.save_puskesmas');

        // Delete Data Management
        Route::post('/del_user', 'PusatController@del_user')->name('pusat.del_user');
        Route::post('/del_puskesmas', 'PusatController@del_puskesmas')->name('pusat.del_puskesmas');
        Route::post('/del_provinsi', 'PusatController@del_provinsi')->name('pusat.del_provinsi');
        Route::post('/del_kabupaten', 'PusatController@del_kabupaten')->name('pusat.del_kabupaten');

        // Laporan
        Route::get('/laporan', 'PusatController@laporan')->name('pusat.laporan');

        // View Laporan
        Route::get('/rekapPAK', 'PusatController@RekapPAK')->name('pusat.RekapPAK');
        Route::get('/rekapUKK', 'PusatController@RekapUKK')->name('pusat.RekapUKK');
        Route::get('/rekapKerjas', 'PusatController@RekapKerjas')->name('pusat.RekapKerjas');
        Route::get('/rekapFisikPKM', 'PusatController@RekapFisikPKM')->name('pusat.RekapFisikPKM');
        Route::get('/rekapKebjas', 'PusatController@RekapKebjas')->name('pusat.RekapKebjas');
        Route::get('/rekapKelga', 'PusatController@RekapKelga')->name('pusat.RekapKelga');
        Route::get('/rekapPelKesga', 'PusatController@RekapPelKesga')->name('pusat.RekapPelKesga');

        // Get Data Laporan
        Route::post('/getrekapPAK', 'PusatController@getRekapPAK')->name('pusat.getRekapPAK');
        Route::post('/getrekapUKK', 'PusatController@getRekapUKK')->name('pusat.getRekapUKK');
        Route::post('/getrekapKerjas', 'PusatController@getRekapKerjas')->name('pusat.getRekapKerjas');
        Route::post('/getrekapFisik', 'PusatController@getRekapFisik')->name('pusat.getRekapFisik');
        Route::post('/getrekapKebjas', 'PusatController@getRekapKebjas')->name('pusat.getRekapKebjas');
        Route::post('/getrekapKelga', 'PusatController@getRekapKelga')->name('pusat.getRekapKelga');
        Route::post('/getrekapPelKesga', 'PusatController@getRekapPelKesga')->name('pusat.getRekapPelKesga');

        // Get Rekap PDF (Unused)
        Route::get('/rekapPAK_pdf', 'PusatController@RekapPAK_pdf')->name('pusat.RekapPAK_pdf');
        Route::get('/rekapUKK_pdf', 'PusatController@RekapUKK_pdf')->name('pusat.RekapUKK_pdf');
        Route::get('/rekapKerjas_pdf', 'PusatController@RekapKerjas_pdf')->name('pusat.RekapKerjas_pdf');
        Route::get('/rekapFisikPKM_pdf', 'PusatController@RekapFisikPKM_pdf')->name('pusat.RekapFisikPKM_pdf');
        Route::get('/rekapKebjas_pdf', 'PusatController@RekapKebjas_pdf')->name('pusat.RekapKebjas_pdf');
        Route::get('/rekapKelga_pdf', 'PusatController@RekapKelga_pdf')->name('pusat.RekapKelga_pdf');
        Route::get('/rekapPelKesga_pdf', 'PusatController@RekapPelKesga_pdf')->name('pusat.RekapPelKesga_pdf');
        Route::get('/rekapSkriningPasien_pdf', 'PusatController@rekapSkriningPasien_pdf')->name('pusat.RekapSkriningPasien_pdf');

        // Get Rekap Excel
        Route::get('/rekapPAK_excel', 'PusatController@RekapPAK_excel')->name('pusat.RekapPAK_excel');
        Route::get('/rekapUKK_excel', 'PusatController@RekapUKK_excel')->name('pusat.RekapUKK_excel');
        Route::get('/rekapKerjas_excel', 'PusatController@RekapKerjas_excel')->name('pusat.RekapKerjas_excel');
        Route::get('/rekapFisikPKM_excel', 'PusatController@RekapFisikPKM_excel')->name('pusat.RekapFisikPKM_excel');
        Route::get('/rekapKebjas_excel', 'PusatController@RekapKebjas_excel')->name('pusat.RekapKebjas_excel');
        Route::get('/rekapKelga_excel', 'PusatController@RekapKelga_excel')->name('pusat.RekapKelga_excel');
        Route::get('/rekapPelKesga_excel', 'PusatController@RekapPelKesga_excel')->name('pusat.RekapPelKesga_excel');
        Route::get('/rekapSkriningPasien_excel', 'PusatController@rekapSkriningPasien_excel')->name('pusat.RekapSkriningPasien_excel');
    });
});

Route::namespace('Backend')->group(function(){
    Route::post('/getkec', 'WilayahController@getKecamatan_byidkab')->name('wil.kecamatan');
    Route::post('/getkotkab', 'WilayahController@getKabupaten_byidprov')->name('wil.kotkab');
    Route::post('/getpuskesmas', 'WilayahController@getPuskesmas_byidkotkab')->name('wil.puskesmas');
});
