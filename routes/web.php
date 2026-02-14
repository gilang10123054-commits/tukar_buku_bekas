<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterUserController;
use App\Http\Controllers\Auth\LoginUserController;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserExploreController;
use App\Models\Book;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\UserLibraryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TradeController;
use App\Http\Controllers\ChatController;
use App\Models\User;
use App\Models\Trade;
use App\Models\Report;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\AdminSwapController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

// Register & Login User
Route::get('auth/register_user', [RegisterUserController::class, 'showRegistrationForm'])->name('register_user');
Route::post('auth/register_user', [RegisterUserController::class, 'register'])->name('register_user_post');

Route::get('auth/login_user', [LoginUserController::class, 'showLoginForm'])->name('login_user');
Route::post('auth/login_user', [LoginUserController::class, 'login'])->name('login_user_post');

// Admin Login/Register
Route::view('auth/login_admin', 'auth.login_admin')->name('login_admin');
Route::view('auth/register_admin', 'auth.register_admin')->name('register_admin');


/*
|--------------------------------------------------------------------------
| PUBLIC / NON-LOGIN ROUTES
|--------------------------------------------------------------------------
*/

Route::view('/', 'index')->name('index');

Route::prefix('user_non_login')->group(function () {

    // Halaman Explore (sebelum login)
    Route::get('before_explore', function () {
        $books = Book::with('user')->latest()->paginate(12);
        return view('user_non_login.before_explore', compact('books'));
    })->name('before_explore');

    // Halaman statis
    Route::view('tentang_kami', 'user_non_login.tentang_kami')
        ->name('tentang_kami');

    Route::view('term_condition', 'user_non_login.term_condition')
        ->name('term_condition');

    Route::view('privacy_policy', 'user_non_login.privacy_policy')
        ->name('privacy_policy');

    // DETAIL BOOK — diperbaiki
    Route::get('detail_book2/{id}', function ($id) {
        $book = Book::with('user')->findOrFail($id);
        return view('user_non_login.detail_book2', compact('book'));
    })->name('detail_book2');

});



/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware([AuthMiddleware::class, 'prevent-back-history'])
    ->prefix('user')
    ->group(function () {

        // Explore & Library
        Route::get('explore', [UserExploreController::class, 'index'])->name('explore');
        Route::get('library', [UserLibraryController::class, 'index'])->name('library');

        // Detail Book
        Route::get('book/{id}', [BookController::class, 'show'])->name('detail_book');

        // CRUD Buku Pengguna
        Route::delete('book/delete/{id}', [UserLibraryController::class, 'destroy'])->name('delete_book_me');
        Route::get('book/me/{id}', [BookController::class, 'detailBookMe'])->name('detail_book_me');
        Route::get('book/me/{id}/edit', [BookController::class, 'editBookMe'])->name('edit_book_me');
        Route::get('book/{id}/edit', [UserLibraryController::class, 'edit'])->name('edit_book_admin');
        Route::put('book/{id}', [UserLibraryController::class, 'update'])->name('update_book_me');

        // Swap / Trade
        Route::post('swap', [BookController::class, 'store'])->name('swap.store');
        Route::post('trade/submit/{book}', [TradeController::class, 'submit'])->name('trade.submit');
        Route::get('trade/history', [TradeController::class, 'history'])->name('trade.history');
        Route::get('trade/history/{trade}', [TradeController::class, 'showDetail'])->name('trade.detail_history');
        Route::post('/trade/status/{trade}', [TradeController::class, 'updateStatus'])->name('trade.updateStatus');

        // Profil
        Route::get('info_user', [ProfileController::class, 'index'])->name('info_user');
        Route::put('profile/update', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('update_password', [ProfileController::class, 'editPassword'])->name('update_password.edit');
        Route::put('update_password', [ProfileController::class, 'updatePassword'])->name('update_password.update');

        // Static view
        Route::view('home', 'user.home')->name('user.home');
        Route::view('swap', 'user.swap')->name('swap');
        Route::view('tentang_kami', 'user.tentang_kami')->name('tentang_kami2');
        Route::view('help', 'user.help')->name('help');
        Route::view('term_condition', 'user.term_condition')->name('term_condition2');
        Route::view('privacy_policy', 'user.privacy_policy')->name('privacy_policy2');
        Route::get('privacy_order', [TradeController::class, 'order'])->name('order');
        Route::post('report/send', [ReportController::class, 'store'])->name('reports.store');

/*
|--------------------------------------------------------------------------
| CHAT SYSTEM (FIXED)
|--------------------------------------------------------------------------
*/
Route::middleware(AuthMiddleware::class)->group(function () {

    // ==============================
    // Start chat / first chat
    // ==============================   
    Route::post('chat/start/{receiverId}', [ChatController::class, 'startChat']);

    // ==============================
    // History chat dengan receiver tertentu (detail_book)
    // ==============================
    Route::get('/chat/history/{chatId}', [ChatController::class, 'historySidebar']);

    // ==============================
    // History chat global / chat list (history_chat.blade.php)
    // ==============================
    Route::get('chat/history-list', [ChatController::class, 'historyList']);

    // ==============================
    // Kirim pesan di chat tertentu
    // ==============================
    Route::post('chat/{chat}/send', [ChatController::class, 'sendMessage']);
});

    });


/*
|--------------------------------------------------------------------------
| WISHLIST ROUTES
|--------------------------------------------------------------------------
*/

Route::post('/wishlist/add/{book_id}', [WishlistController::class, 'add'])
    ->name('wishlist.add');

Route::delete('/wishlist/remove/{id}', [WishlistController::class, 'remove'])
    ->name('wishlist.remove');    

Route::post('/logout', [LoginUserController::class, 'logout'])->name('logout');



/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\AdminUserController;

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {
    Route::get('dashboard', function () {
        $totalUsers = User::count();
        $totalBooks = Book::count();
        $activeTrades = Trade::where('status', 'pending')->count();
        $totalReports = Report::count(); 

        $recentTrades = Trade::with(['user', 'book', 'userBook'])
                             ->latest()
                             ->limit(5)
                             ->get();

        return view('admin.dashboard', compact('totalUsers', 'totalBooks', 'activeTrades', 'totalReports', 'recentTrades'));
    })->name('dashboard');

    // User Management
    Route::get('daftar_user', [AdminUserController::class, 'index'])->name('daftar_user');
    Route::post('daftar_user/add', [AdminUserController::class, 'store'])->name('daftar_user.store');

    // Book Management
    Route::get('admin_books', [AdminBookController::class, 'index'])->name('admin_books');
    Route::delete('admin_books/{id}', [AdminBookController::class, 'destroy'])->name('admin.books.delete');

    Route::view('admin_swaps', 'admin.admin_swaps')->name('admin_swaps');

    // Swap Management
    Route::get('admin_swaps', [AdminSwapController::class, 'index'])->name('admin_swaps');
    Route::delete('admin_swaps/{id}', [AdminSwapController::class, 'destroy'])->name('admin.swaps.delete');

    Route::get('admin_reports', [ReportController::class, 'index'])->name('admin_reports');
    Route::view('admin_settings', 'admin.admin_settings')->name('admin_settings');
});
