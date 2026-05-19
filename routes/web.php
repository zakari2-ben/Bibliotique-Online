<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\ProfileController;
use App\Models\Book;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'fr'])) {
        session(['locale' => $locale]);
        App::setLocale($locale);
    }

    return redirect()->back();
})->name('locale.switch');

// 1.  index
Route::get('/', function () {
    $categories = Book::select('categorie')
        ->distinct()
        ->whereNotNull('categorie')
        ->where('categorie', '!=', '')
        ->orderBy('categorie', 'asc')
        ->pluck('categorie');
        
    return view('index', compact('categories'));
})->name('home');

// 2.  contact & about costant page 
Route::get('/contact', function () { return view('contact'); })->name('contact');
Route::get('/about', function () { return view('about'); })->name('about');

// 3. affichage les livres tout les users (public)
Route::get('/book/index', [BookController::class, 'index'])->name('book.index');
Route::get('/books/{id}/details', [BookController::class, 'show'])->name('book.show');
Route::get('/search', [BookController::class, 'search'])->name('book.search');

// 4. Dashboard et les categories 
Route::get('/dashboard', function () {
    $categories = Book::select('categorie')
        ->distinct()
        ->whereNotNull('categorie')
        ->where('categorie', '!=', '')
        ->orderBy('categorie', 'asc')
        ->pluck('categorie');

    return view('.dashboard', compact('categories'));
})->middleware(['auth', 'verified'])->name('dashboard');

// 5.  auth et les liens de user  
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/books/{id}/purchase', [BookController::class, 'purchase'])->name('book.purchase');
});

// 6.  CRUD pour Admin 
Route::middleware(['auth', 'admin'])->group(function () {

Route::resource('book', BookController::class)->except(['index', 'show']);
});

require __DIR__.'/auth.php';
