Route::middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [ContentController::class, 'dashboard'])->name('admin.dashboard');

    // Schedule Management
    Route::get('/content/schedule', [ContentController::class, 'editSchedule'])->name('admin.content.schedule');
    Route::post('/content/schedule', [ContentController::class, 'storeSchedule'])->name('admin.content.schedule.store');
    Route::put('/content/schedule/{id}', [ContentController::class, 'updateSchedule'])->name('admin.content.schedule.update');
    Route::delete('/content/schedule/{id}', [ContentController::class, 'deleteSchedule'])->name('admin.content.schedule.delete');
    
    // Trainer Management
    Route::get('/content/trainers', [ContentController::class, 'editTrainers'])->name('admin.content.trainers');
    Route::post('/content/trainers', [ContentController::class, 'storeTrainer'])->name('admin.content.trainers.store');
    Route::put('/content/trainers/{id}', [ContentController::class, 'updateTrainer'])->name('admin.content.trainers.update');
    Route::delete('/content/trainers/{id}', [ContentController::class, 'deleteTrainer'])->name('admin.content.trainers.delete');
    
    // Other content routes
}); 