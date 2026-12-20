[1mdiff --git a/routes/web.php b/routes/web.php[m
[1mindex cf1a1fa..69d1e1d 100644[m
[1m--- a/routes/web.php[m
[1m+++ b/routes/web.php[m
[36m@@ -27,23 +27,15 @@[m
     Route::post('/logout', [AuthController::class, 'logout'])->name('logout');[m
     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');[m
 [m
[31m-<<<<<<< HEAD[m
     Route::get('/panduan', [GuideController::class, 'index'])->name('guides.index');[m
     Route::get('/panduan/{article:slug}', [GuideController::class, 'show'])->name('guides.show');[m
[31m-=======[m
[32m+[m
     Route::resource('motorcycles', MotorcycleController::class)->except('show');[m
     Route::get('/service-histories', [ServiceHistoryController::class, 'index'])[m
         ->name('service-histories.index');[m
     Route::resource('motorcycles.service-histories', ServiceHistoryController::class)[m
         ->except(['index', 'show']);[m
 [m
[31m-    // ===== PANDUAN (C) =====[m
[31m-[m
[31m-[m
[31m-    // ===== ADMIN (C) - pakai middleware 'admin' =====[m
[31m-    Route::middleware('admin')->prefix('admin')->group(function () {[m
[31m->>>>>>> f053cd6 (Menambahkan fitur motor dan service history)[m
[31m-[m
     Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {[m
         Route::redirect('/', '/admin/articles')->name('index');[m
         Route::resource('articles', AdminArticleController::class)->except('show');[m
