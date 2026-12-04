<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\IcalController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RealtyCalendarWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Доступны всем)
|--------------------------------------------------------------------------
*/

// Главная страница - наш каталог квартир
Route::get('/', [ApartmentController::class, 'index'])->name('apartments.index');

// Страница детального просмотра одной квартиры
Route::get('/apartments/{id}', [ApartmentController::class, 'show'])->name('apartments.show');

// Маршрут для экспорта календаря (публичный)
Route::get('/ical/apartment/{apartment}', [ApartmentController::class, 'exportIcal'])->name('apartments.ical');

Route::post('/webhook/realty-calendar', [RealtyCalendarWebhookController::class, 'handle'])
    ->name('webhook.realty-calendar');

Route::get('/fake-ical-service', function () {
    $content = "BEGIN:VCALENDAR\r\n";
    $content .= "VERSION:2.0\r\C_PRODID:fake-service\r\n";

    // Бронь 1
    $content .= "BEGIN:VEVENT\r\n";
    $content .= "UID:booking-123@external.com\r\n";
    $content .= "DTSTART:20261110T000000Z\r\n";
    $content .= "DTEND:20261115T000000Z\r\n";
    $content .= "SUMMARY:Занято через Авито\r\n";
    $content .= "END:VEVENT\r\n";

    // Бронь 2
    $content .= "BEGIN:VEVENT\r\n";
    $content .= "UID:booking-456@external.com\r\n";
    $content .= "DTSTART:20261201T000000Z\r\n";
    $content .= "DTEND:20261205T000000Z\r\n";
    $content .= "SUMMARY:Занято через Броневик\r\n";
    $content .= "END:VEVENT\r\n";

    $content .= "END:VCALENDAR";

    return response($content)->header('Content-Type', 'text/calendar');
});

/*
|--------------------------------------------------------------------------
| Protected Routes (Только для авторизованных пользователей)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // Личный кабинет Breeze
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Управление профилем пользователя
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //Удаление отзыва
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Страница моих бронирований для гостя
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('my.bookings');
    Route::post('/bookings/{booking}/pay', [BookingController::class, 'pay'])->name('bookings.pay');
    // Отмена брони гостем
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    //Создание отзыва от гостя
    Route::post('/apartments/{apartment}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    /* 
       ПАНЕЛЬ АДМИНИСТРАТОРА 
       Здесь мы управляем квартирами
    */
    // ТОЛЬКО для суперадмина (например, управление другими админами)
    Route::middleware(['auth', 'role:superadmin'])->group(function () {
        Route::get('/super-settings', [AdminController::class, 'superSettings'])->name('super.settings');
    });
    // Только для админов и суперадминов
    Route::middleware(['auth', 'role:admin,superadmin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/create', [AdminController::class, 'create'])->name('create');
        Route::post('/store', [AdminController::class, 'store'])->name('store');
        Route::post('/update/{id}', [AdminController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [AdminController::class, 'destroy'])->name('destroy');

        Route::get('/ical/import/{apartment}', [IcalController::class, 'import'])->name('ical.import');

        // Редактирование квартиры
        Route::get('/apartments/{id}/edit', [AdminController::class, 'edit'])->name('apartments.edit');
        Route::patch('/apartments/{id}', [AdminController::class, 'update'])->name('apartments.update');
        Route::delete('/apartments/images/{image}', [AdminController::class, 'deleteImage'])->name('apartments.image.destroy');


        Route::prefix('bookings')->name('bookings.')->group(function () {
            // Список всех бронирований
            Route::get('/', [AdminController::class, 'bookings'])->name('index');
            // Обновление статуса бронирования (подтвердить/отменить)
            Route::patch('/{id}', [AdminController::class, 'updateBookingStatus'])->name('update');
            // Удаление бронирования
            Route::delete('/{id}', [AdminController::class, 'destroyBooking'])->name('destroy');
        });
    });

    Route::post('/bookings/store', [BookingController::class, 'store'])->name('bookings.store');

    // Раздел управления гостями
    Route::prefix('admin/guests')->name('admin.guests.')->group(function () {
        Route::get('/', [GuestController::class, 'index'])->name('index');
        Route::get('/create', [GuestController::class, 'create'])->name('create');
        Route::post('/store', [GuestController::class, 'store'])->name('store');
        Route::get('/{guest}', [GuestController::class, 'show'])->name('show');
        Route::patch('/{guest}', [GuestController::class, 'update'])->name('update');
    });
});

// Информационные страницы
Route::view('/terms', 'pages.terms')->name('pages.terms'); // Пользовательское соглашение
Route::view('/rules', 'pages.rules')->name('pages.rules'); // Правила проживания
Route::get('/about', function () {
    $apartments = \App\Models\Apartment::where('active', true)
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->get()
        ->groupBy(function ($apartment) {
            return $apartment->latitude . ',' . $apartment->longitude;
        });

    return view('pages.about', compact('apartments'));
})->name('pages.about'); // О нас/Контакты


// Подключаем маршруты авторизации (login, register, logout)
require __DIR__ . '/auth.php';
