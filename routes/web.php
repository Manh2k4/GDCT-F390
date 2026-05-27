<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\UserController;
use App\Http\Controllers\Canbo\LessonController;
use App\Http\Controllers\Canbo\QuizController;
use App\Http\Controllers\Canbo\MilitaryCultureController;
use App\Http\Controllers\Canbo\ProgressController;
use App\Http\Controllers\Canbo\DashboardCanboController;
use App\Http\Controllers\Chiensi\DashboardController;
use App\Http\Controllers\Chiensi\HocphanController;
use App\Http\Controllers\Chiensi\VanNgheController;
use App\Http\Controllers\Chiensi\CauHoiController;
use App\Http\Controllers\Chiensi\MapController;

/*
|--------------------------------------------------------------------------
| PUBLIC & AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| MIDDLEWARE AUTH - Gộp toàn bộ các chức năng yêu cầu đăng nhập
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /* --- PHÂN HỆ CHIẾN SĨ (Soldier) --- */
    Route::middleware(['role:CHIEN_SI'])->prefix('chiensi')->name('chiensi.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/tham-quan', [MapController::class, 'index'])->name('map.index');
        Route::get('/tham-quan/{id}', [MapController::class, 'show'])->name('map.show');

        // Học tập & Bài giảng
        Route::prefix('lesson')->name('lesson.')->group(function () {
            Route::get('/chuyende', [HocphanController::class, 'categoryIndex'])->name('categories.index');
            Route::get('/show/{id}', [HocphanController::class, 'show'])->name('show');
            Route::post('/update-progress/{id}', [HocphanController::class, 'updateProgress'])->name('updateProgress');
        });

        // Văn hóa quân đội (Xem)
        Route::get('/songs', [VanNgheController::class, 'indexSongs'])->name('songs.index');
        Route::get('/songs/{id}', [VanNgheController::class, 'showSong'])->name('songs.show');
        Route::get('/dances', [VanNgheController::class, 'indexDances'])->name('dances.index');
        Route::get('/dances/{id}', [VanNgheController::class, 'showDance'])->name('dances.show');

        // Thi cử (Exam)
        Route::prefix('exam')->name('exam.')->group(function () {
            Route::get('/', [CauHoiController::class, 'index'])->name('index');
            Route::get('/start/{quiz_id}', [CauHoiController::class, 'start'])->name('show');
            Route::post('/submit/{quiz_id}', [CauHoiController::class, 'submit'])->name('submit');
            Route::get('/result/{result_id}', [CauHoiController::class, 'result'])->name('result');
            Route::get('/history', [CauHoiController::class, 'history'])->name('history');
        });
    });

    /* --- PHÂN HỆ CÁN BỘ (Management) --- */
    Route::middleware(['role:ADMIN,CANBO'])->prefix('canbo')->name('canbo.')->group(function () {
        Route::get('/dashboard', [DashboardCanboController::class, 'index'])->name('dashboard');

        // Theo dõi tiến độ
        Route::prefix('progress')->name('progress.')->group(function () {
            Route::get('/', [ProgressController::class, 'index'])->name('index');
            Route::get('/user/{id}', [ProgressController::class, 'show'])->name('show');
        });

        // Quản lý Nội dung (Bài giảng & Danh mục)
        Route::prefix('lessons')->name('lessons.')->group(function () {
            Route::get('/', [LessonController::class, 'index'])->name('index');
            Route::get('/create', [LessonController::class, 'create'])->name('create');
            Route::post('/save-all', [LessonController::class, 'saveAll'])->name('saveAll');
            Route::get('/{lesson}/edit', [LessonController::class, 'edit'])->name('edit');
            Route::get('/{lesson}', [LessonController::class, 'show'])->name('show');
            Route::delete('/{lesson}', [LessonController::class, 'destroy'])->name('destroy');
            Route::post('/upload-image', [LessonController::class, 'uploadImage'])->name('uploadImage');
        });

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [LessonController::class, 'categoryIndex'])->name('index');
            Route::get('/create', [LessonController::class, 'categoryCreate'])->name('create');
            Route::post('/store', [LessonController::class, 'categoryStore'])->name('store');
            Route::get('/{category}/edit', [LessonController::class, 'categoryEdit'])->name('edit');
            Route::put('/{category}/update', [LessonController::class, 'categoryUpdate'])->name('update');
            Route::delete('/{category}', [LessonController::class, 'categoryDestroy'])->name('destroy');
        });

        // Quản lý Ngân hàng câu hỏi & Đề thi
        Route::prefix('quizzes')->name('quizzes.')->group(function () {
            Route::get('/', [QuizController::class, 'index'])->name('index');
            Route::get('/create', [QuizController::class, 'create'])->name('create');
            Route::get('/{lesson_id}/add-to-lesson', [QuizController::class, 'createByLesson'])->name('createByLesson');
            Route::post('/save-all', [QuizController::class, 'saveAll'])->name('saveAll');
            Route::get('/{quiz}/edit', [QuizController::class, 'edit'])->name('edit');
            Route::delete('/{quiz}', [QuizController::class, 'destroy'])->name('destroy');
            Route::get('/history', [QuizController::class, 'history'])->name('history');
            Route::get('/submission/{id}', [QuizController::class, 'showSubmission'])->name('submission_detail');
        });

        // Quản lý Văn hóa quân đội (CRUD)
        Route::prefix('culture')->name('culture.')->group(function () {

            // NHÓM BÀI HÁT (Songs)
            Route::prefix('songs')->name('songs.')->group(function () {
                Route::get('/', [MilitaryCultureController::class, 'indexSong'])->name('index');
                Route::get('/create', [MilitaryCultureController::class, 'createSong'])->name('create');
                Route::post('/', [MilitaryCultureController::class, 'storeSong'])->name('store');
                Route::get('/{id}/edit', [MilitaryCultureController::class, 'editSong'])->name('edit');
                Route::put('/{id}', [MilitaryCultureController::class, 'updateSong'])->name('update'); // Dùng PUT/PATCH chuẩn RESTful
                Route::delete('/{id}', [MilitaryCultureController::class, 'destroySong'])->name('destroy');
            });

            // NHÓM ĐIỆU VŨ (Dances)
            Route::prefix('dances')->name('dances.')->group(function () {
                Route::get('/', [MilitaryCultureController::class, 'indexDance'])->name('index');
                Route::get('/create', [MilitaryCultureController::class, 'createDance'])->name('create');
                Route::post('/', [MilitaryCultureController::class, 'storeDance'])->name('store');
                Route::get('/{id}/edit', [MilitaryCultureController::class, 'editDance'])->name('edit'); // Đã sửa lỗi thiếu {id} và sai method
                Route::put('/{id}', [MilitaryCultureController::class, 'updateDance'])->name('update'); // Dùng PUT/PATCH chuẩn RESTful
                Route::delete('/{id}', [MilitaryCultureController::class, 'destroyDance'])->name('destroy');
            });
        });

        Route::middleware(['role:ADMIN'])->group(function () {
            // Quản lý Tài khoản & Đơn vị
            Route::prefix('users')->name('users.')->group(function () {
                Route::get('/', [UserController::class, 'index'])->name('index');
                Route::get('/create', [UserController::class, 'create'])->name('create');
                Route::post('/store', [UserController::class, 'store'])->name('store');
                Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
                Route::put('/{user}/update', [UserController::class, 'update'])->name('update');
                Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
            });

            Route::prefix('units')->name('units.')->group(function () {
                Route::get('/', [UserController::class, 'unitIndex'])->name('index');
                Route::get('/create', [UserController::class, 'unitCreate'])->name('create');
                Route::post('/store', [UserController::class, 'unitStore'])->name('store');
                Route::get('/{unit}/edit', [UserController::class, 'unitEdit'])->name('edit');
                Route::put('/{unit}/update', [UserController::class, 'unitUpdate'])->name('update');
                Route::delete('/{unit}', [UserController::class, 'unitDestroy'])->name('destroy');
            });
        });
    });
});
