<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminShowcaseController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'landing'])->name('home');
Route::get('/kompetisi', [PublicController::class, 'competitions'])->name('competitions.index');
Route::get('/kompetisi/{category}', [PublicController::class, 'competition'])->name('competitions.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/galeri/{work}', [GalleryController::class, 'show'])->whereNumber('work')->name('gallery.show');
Route::get('/galeri/{work}/gambar', [GalleryController::class, 'image'])->whereNumber('work')->name('gallery.image');
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');

Route::get('/masuk', [AuthController::class, 'showParticipant'])->defaults('mode', 'login')->name('login');
Route::get('/daftar-akun', [AuthController::class, 'showParticipant'])->defaults('mode', 'signup')->name('signup');
Route::post('/masuk', [AuthController::class, 'loginParticipant'])->name('login.submit');
Route::post('/daftar-akun', [AuthController::class, 'registerParticipant'])->name('signup.submit');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

Route::middleware('participant')->group(function (): void {
    Route::get('/dashboard', [ParticipantController::class, 'dashboard'])->name('dashboard');
    Route::get('/kompetisi-saya', [ParticipantController::class, 'competitions'])->name('my-competitions');
    Route::get('/kirim-karya', [ParticipantController::class, 'chooseCompetition'])->name('submit.choose');
    Route::get('/karya', [ParticipantController::class, 'submissions'])->name('submissions');
    Route::get('/akun/notifikasi', [ParticipantController::class, 'notifications'])->name('account.notifications');
    Route::post('/notifikasi/baca', [ParticipantController::class, 'markNotificationsRead'])->name('notifications.read');

    Route::get('/lomba/{category}/daftar', [CompetitionController::class, 'registration'])->name('registration.show');
    Route::post('/lomba/{category}/daftar', [CompetitionController::class, 'saveRegistration'])->name('registration.save');
    Route::get('/lomba/{category}/unggah', [CompetitionController::class, 'work'])->name('work.show');
    Route::post('/lomba/{category}/unggah', [CompetitionController::class, 'saveWork'])->name('work.save');
    Route::get('/profil', [CompetitionController::class, 'profile'])->name('profile');
    Route::post('/profil', [CompetitionController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profil/kata-sandi', [CompetitionController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/pendaftaran/{registration}', [CompetitionController::class, 'deleteRegistration'])->name('registration.delete');
    Route::get('/berkas-unduh-semua', [CompetitionController::class, 'downloadAll'])->name('files.download-all');
});

Route::get('/berkas/{registration}/{type}', [CompetitionController::class, 'downloadFile'])->whereIn('type', ['pdf', 'poster', 'word', 'kartu', 'pernyataan'])->name('files.download');

Route::get('/admin', fn () => session()->has('admin_id') ? redirect()->route('admin.dashboard') : redirect()->route('admin.login'))->name('admin');
Route::get('/admin/masuk', [AuthController::class, 'showAdmin'])->defaults('mode', 'login')->name('admin.login');
Route::get('/admin/daftar', [AuthController::class, 'showAdmin'])->defaults('mode', 'signup')->name('admin.signup');
Route::post('/admin/masuk', [AuthController::class, 'loginAdmin'])->name('admin.login.submit');
Route::post('/admin/daftar', [AuthController::class, 'registerAdmin'])->name('admin.signup.submit');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function (): void {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/tinjau/{registration}', [AdminController::class, 'review'])->name('review');
    Route::post('/tinjau/{registration}', [AdminController::class, 'updateReview'])->name('review.update');
    Route::get('/notifikasi', [AdminController::class, 'notifications'])->name('notifications');
    Route::get('/pengumuman', [AdminShowcaseController::class, 'announcements'])->name('announcements');
    Route::post('/pengumuman', [AdminShowcaseController::class, 'storeAnnouncement'])->name('announcements.store');
    Route::get('/pengumuman/{announcement}/ubah', [AdminShowcaseController::class, 'announcements'])->whereNumber('announcement')->name('announcements.edit');
    Route::post('/pengumuman/{announcement}', [AdminShowcaseController::class, 'updateAnnouncement'])->whereNumber('announcement')->name('announcements.update');
    Route::post('/pengumuman/{announcement}/hapus', [AdminShowcaseController::class, 'deleteAnnouncement'])->whereNumber('announcement')->name('announcements.delete');
    Route::get('/galeri', [AdminShowcaseController::class, 'gallery'])->name('gallery');
    Route::post('/galeri/{work}', [AdminShowcaseController::class, 'updateGallery'])->whereNumber('work')->name('gallery.update');
    Route::get('/profil', [AdminController::class, 'profile'])->name('profile');
    Route::post('/profil', [AdminController::class, 'updateProfile'])->name('profile.update');
});
