<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicController;

// Public Pages Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/programs', [PublicController::class, 'programs'])->name('programs.index');
Route::get('/programs/{slug}', [PublicController::class, 'programDetail'])->name('programs.show');
Route::get('/events', [PublicController::class, 'events'])->name('events.index');
Route::get('/events/{slug}', [PublicController::class, 'eventDetail'])->name('events.show');
Route::post('/events/{slug}/register', [PublicController::class, 'registerEvent'])->name('events.register');
Route::get('/news', [PublicController::class, 'news'])->name('news.index');
Route::get('/news/{slug}', [PublicController::class, 'newsDetail'])->name('news.show');
Route::get('/gallery', [PublicController::class, 'gallery'])->name('gallery');
Route::get('/umkm', [PublicController::class, 'umkm'])->name('umkm');
Route::get('/campaigns', [PublicController::class, 'campaigns'])->name('campaigns.index');
Route::get('/campaigns/{slug}', [PublicController::class, 'campaignDetail'])->name('campaigns.show');
Route::post('/confirm-donation', [PublicController::class, 'confirmDonation'])->name('confirm-donation');
Route::get('/register-volunteer', [PublicController::class, 'volunteer'])->name('volunteer.index');
Route::post('/register-volunteer', [PublicController::class, 'registerVolunteer'])->name('volunteer.register');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');

Route::redirect('/admin', '/admin/dashboard');
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->hasAnyRole(['Super Admin', 'Content Admin', 'Event Admin', 'Donation Admin'])) {
        return redirect()->route('admin.dashboard');
    }
    $member = $user->member;
    if (!$member) {
        return redirect()->route('member.register');
    }
    if ($member->status === 'pending' || $member->status === 'rejected') {
        return redirect()->route('member.status');
    }
    return redirect()->route('member.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Programs
    Route::resource('programs', App\Http\Controllers\Admin\ProgramController::class)->middleware('role:Super Admin|Content Admin');
    
    // Events
    Route::get('events/{event}/registrations', [App\Http\Controllers\Admin\EventController::class, 'registrations'])
        ->name('events.registrations')->middleware('role:Super Admin|Event Admin');
    Route::post('event-registrations/{id}/status', [App\Http\Controllers\Admin\EventController::class, 'updateRegistrationStatus'])
        ->name('events.registrations.status')->middleware('role:Super Admin|Event Admin');
    Route::resource('events', App\Http\Controllers\Admin\EventController::class)->middleware('role:Super Admin|Event Admin');
    
    // News
    Route::resource('news', App\Http\Controllers\Admin\NewsController::class)->middleware('role:Super Admin|Content Admin');
    
    // Galleries
    Route::resource('galleries', App\Http\Controllers\Admin\GalleryController::class)->middleware('role:Super Admin|Content Admin');
    
    // Products
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class)->middleware('role:Super Admin|Content Admin');
    
    // Volunteers
    Route::get('volunteers', [App\Http\Controllers\Admin\VolunteerController::class, 'index'])
        ->name('volunteers.index')->middleware('role:Super Admin|Content Admin|Event Admin');
    Route::post('volunteers/{id}/approve', [App\Http\Controllers\Admin\VolunteerController::class, 'approve'])
        ->name('volunteers.approve')->middleware('role:Super Admin|Content Admin|Event Admin');
    Route::post('volunteers/{id}/reject', [App\Http\Controllers\Admin\VolunteerController::class, 'reject'])
        ->name('volunteers.reject')->middleware('role:Super Admin|Content Admin|Event Admin');
    Route::delete('volunteers/{id}', [App\Http\Controllers\Admin\VolunteerController::class, 'destroy'])
        ->name('volunteers.destroy')->middleware('role:Super Admin|Content Admin|Event Admin');
    
    // Donations
    Route::get('donations', [App\Http\Controllers\Admin\DonationController::class, 'index'])
        ->name('donations.index')->middleware('role:Super Admin|Donation Admin');
    Route::get('donation-campaigns/create', [App\Http\Controllers\Admin\DonationController::class, 'createCampaign'])
        ->name('donation-campaigns.create')->middleware('role:Super Admin|Donation Admin');
    Route::post('donation-campaigns', [App\Http\Controllers\Admin\DonationController::class, 'storeCampaign'])
        ->name('donation-campaigns.store')->middleware('role:Super Admin|Donation Admin');
    Route::get('donation-campaigns/{id}/edit', [App\Http\Controllers\Admin\DonationController::class, 'editCampaign'])
        ->name('donation-campaigns.edit')->middleware('role:Super Admin|Donation Admin');
    Route::put('donation-campaigns/{id}', [App\Http\Controllers\Admin\DonationController::class, 'updateCampaign'])
        ->name('donation-campaigns.update')->middleware('role:Super Admin|Donation Admin');
    Route::delete('donation-campaigns/{id}', [App\Http\Controllers\Admin\DonationController::class, 'destroyCampaign'])
        ->name('donation-campaigns.destroy')->middleware('role:Super Admin|Donation Admin');
    Route::post('donations/{id}/verify', [App\Http\Controllers\Admin\DonationController::class, 'verifyDonation'])
        ->name('donations.verify')->middleware('role:Super Admin|Donation Admin');
    Route::post('donations/{id}/reject', [App\Http\Controllers\Admin\DonationController::class, 'rejectDonation'])
        ->name('donations.reject')->middleware('role:Super Admin|Donation Admin');
    
    // Partners
    Route::resource('partners', App\Http\Controllers\Admin\PartnerController::class)->middleware('role:Super Admin|Content Admin');
    
    // Testimonials
    Route::resource('testimonials', App\Http\Controllers\Admin\TestimonialController::class)->middleware('role:Super Admin|Content Admin');
    
    // Banners
    Route::resource('banners', App\Http\Controllers\Admin\BannerController::class)->middleware('role:Super Admin|Content Admin');
    
    // Settings
    Route::get('settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])
        ->name('settings.index')->middleware('role:Super Admin');
    Route::post('settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])
        ->name('settings.update')->middleware('role:Super Admin');
    
    // Users
    Route::resource('users', App\Http\Controllers\Admin\UserController::class)->middleware('role:Super Admin');
    
    // Team Members
    Route::resource('team-members', App\Http\Controllers\Admin\TeamMemberController::class)->middleware('role:Super Admin');

    // Member Verification
    Route::get('members', [App\Http\Controllers\Admin\MemberVerificationController::class, 'index'])->name('members.index')->middleware('role:Super Admin');
    Route::get('members/{id}', [App\Http\Controllers\Admin\MemberVerificationController::class, 'show'])->name('members.show')->middleware('role:Super Admin');
    Route::post('members/{id}/approve', [App\Http\Controllers\Admin\MemberVerificationController::class, 'approve'])->name('members.approve')->middleware('role:Super Admin');
    Route::post('members/{id}/reject', [App\Http\Controllers\Admin\MemberVerificationController::class, 'reject'])->name('members.reject')->middleware('role:Super Admin');
    Route::post('settings/wa-link', [App\Http\Controllers\Admin\MemberVerificationController::class, 'updateWaLink'])->name('settings.wa-link')->middleware('role:Super Admin');

    // Ruang Belajar (Admin)
    Route::resource('ruang-belajar/categories', App\Http\Controllers\Admin\AdminRuangBelajarCategoryController::class, ['names' => 'ruang-belajar-categories'])->middleware('role:Super Admin|Content Admin');
    Route::resource('ruang-belajar/contents', App\Http\Controllers\Admin\AdminRuangBelajarContentController::class, ['names' => 'ruang-belajar-contents'])->middleware('role:Super Admin|Content Admin');
    Route::post('ruang-belajar/contents/reorder', [App\Http\Controllers\Admin\AdminRuangBelajarContentController::class, 'reorder'])->name('ruang-belajar-contents.reorder')->middleware('role:Super Admin|Content Admin');

    // Batch Learning (Admin)
    Route::resource('batches', App\Http\Controllers\Admin\AdminBatchController::class)->middleware('role:Super Admin|Event Admin');
    Route::get('batches/{batch}/sessions', [App\Http\Controllers\Admin\AdminBatchController::class, 'sessions'])->name('batches.sessions')->middleware('role:Super Admin|Event Admin');
    Route::post('batches/{batch}/sessions', [App\Http\Controllers\Admin\AdminBatchController::class, 'storeSession'])->name('batches.sessions.store')->middleware('role:Super Admin|Event Admin');
    Route::put('batches/{batch}/sessions/{session}', [App\Http\Controllers\Admin\AdminBatchController::class, 'updateSession'])->name('batches.sessions.update')->middleware('role:Super Admin|Event Admin');
    Route::delete('batches/{batch}/sessions/{session}', [App\Http\Controllers\Admin\AdminBatchController::class, 'destroySession'])->name('batches.sessions.destroy')->middleware('role:Super Admin|Event Admin');
    Route::get('batches/{batch}/participants', [App\Http\Controllers\Admin\AdminBatchController::class, 'participants'])->name('batches.participants')->middleware('role:Super Admin|Event Admin');
    Route::post('batches/{batch}/participants/{participant}/score', [App\Http\Controllers\Admin\AdminBatchController::class, 'inputScore'])->name('batches.participants.score')->middleware('role:Super Admin|Event Admin');
    Route::post('batches/{batch}/participants/{participant}/certificate', [App\Http\Controllers\Admin\AdminBatchController::class, 'uploadCertificate'])->name('batches.participants.certificate')->middleware('role:Super Admin|Event Admin');
    Route::post('batches/{batch}/participants/{participant}/status', [App\Http\Controllers\Admin\AdminBatchController::class, 'updateParticipantStatus'])->name('batches.participants.status')->middleware('role:Super Admin|Event Admin');

    // Batch Assignments & Submissions (Admin)
    Route::get('batches/{batch}/assignments', [App\Http\Controllers\Admin\AdminBatchController::class, 'assignments'])->name('batches.assignments')->middleware('role:Super Admin|Event Admin');
    Route::post('batches/{batch}/assignments', [App\Http\Controllers\Admin\AdminBatchController::class, 'storeAssignment'])->name('batches.assignments.store')->middleware('role:Super Admin|Event Admin');
    Route::put('batches/{batch}/assignments/{assignment}', [App\Http\Controllers\Admin\AdminBatchController::class, 'updateAssignment'])->name('batches.assignments.update')->middleware('role:Super Admin|Event Admin');
    Route::delete('batches/{batch}/assignments/{assignment}', [App\Http\Controllers\Admin\AdminBatchController::class, 'destroyAssignment'])->name('batches.assignments.destroy')->middleware('role:Super Admin|Event Admin');
    Route::get('batches/{batch}/assignments/{assignment}/submissions', [App\Http\Controllers\Admin\AdminBatchController::class, 'submissions'])->name('batches.assignments.submissions')->middleware('role:Super Admin|Event Admin');
    Route::post('batches/submissions/{submission}/grade', [App\Http\Controllers\Admin\AdminBatchController::class, 'gradeSubmission'])->name('batches.submissions.grade')->middleware('role:Super Admin|Event Admin');

    // Reports (Admin)
    Route::get('reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index')->middleware('role:Super Admin');
    Route::get('reports/export/members', [App\Http\Controllers\Admin\ReportController::class, 'exportMembers'])->name('reports.export.members')->middleware('role:Super Admin');
    Route::get('reports/export/batches', [App\Http\Controllers\Admin\ReportController::class, 'exportBatches'])->name('reports.export.batches')->middleware('role:Super Admin');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Member Routes (Protected by auth and custom member_status middleware)
Route::middleware(['auth', 'member_status'])->group(function () {
    Route::get('/member/register', [App\Http\Controllers\MemberController::class, 'registerForm'])->name('member.register');
    Route::post('/member/register', [App\Http\Controllers\MemberController::class, 'storeRegister'])->name('member.register.store');
    Route::get('/member/status', [App\Http\Controllers\MemberController::class, 'status'])->name('member.status');
    Route::get('/member/dashboard', [App\Http\Controllers\MemberController::class, 'dashboard'])->name('member.dashboard');

    // Ruang Belajar (Member Area)
    Route::get('/ruang-belajar', [App\Http\Controllers\RuangBelajarController::class, 'index'])->name('ruang-belajar.index');
    Route::get('/ruang-belajar/kategori/{slug}', [App\Http\Controllers\RuangBelajarController::class, 'category'])->name('ruang-belajar.category');
    Route::get('/ruang-belajar/konten/{slug}', [App\Http\Controllers\RuangBelajarController::class, 'show'])->name('ruang-belajar.show');

    // Batch Learning (Member Area)
    Route::get('/batches', [App\Http\Controllers\BatchController::class, 'index'])->name('batches.index');
    Route::get('/batches/{slug}', [App\Http\Controllers\BatchController::class, 'show'])->name('batches.show');
    Route::post('/batches/{slug}/register', [App\Http\Controllers\BatchController::class, 'register'])->name('batches.register');
    Route::get('/batches/{slug}/thank-you', [App\Http\Controllers\BatchController::class, 'thankYou'])->name('batches.thank_you');
    Route::post('/batches/{slug}/assignments/{assignmentId}/submit', [App\Http\Controllers\BatchController::class, 'submitAssignment'])->name('batches.assignments.submit');
    Route::get('/member/my-batches', [App\Http\Controllers\BatchController::class, 'myBatches'])->name('member.my-batches');
});

// Temporary hosting utility routes (bisa dihapus setelah hosting selesai)
Route::get('/jalankan-migrasi', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        return 'Migrasi Database Berhasil!';
    } catch (\Exception $e) {
        return 'Error Migrasi: ' . $e->getMessage();
    }
});

Route::get('/buat-symlink', function () {
    try {
        $targetFolder = base_path('storage/app/public');
        $linkFolder = public_path('storage');
        if (file_exists($linkFolder)) {
            return 'Symlink storage sudah ada!';
        }
        symlink($targetFolder, $linkFolder);
        return 'Symlink storage Berhasil dibuat!';
    } catch (\Exception $e) {
        return 'Error Symlink: ' . $e->getMessage();
    }
});

