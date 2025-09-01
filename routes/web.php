    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\MovieController;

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

    // Route::get('/', function () {
    //     return view('welcome');
    // });

    Route::get('/', function () {
        return view('movie/index');
    });
    // Route::get('/cshow', action: function () {
    //     return view('movie/show');
    // });
    


    // Show insert form
Route::get('/vinsert', function () {
    return view('movie/insert'); 
})->name('insert');

// Insert movie (POST)
Route::post('/cmovieinsert', [MovieController::class, 'insert'])->name('cmovieinsert');

// Show list (Controller handles DB fetch)
Route::get('/clist', [MovieController::class, 'list'])->name('list');

Route::get('/cshow', [MovieController::class, 'show'])->name('show');




Route::get('/vupdate',function () {
    return view('movie/update');
})->name('update');





Route::get("cdelete/{mmid}",[MovieController::class,'delete'])->name('cdelete');
Route::get("csearch/{mmid}",[MovieController::class,'search'])->name('csearch');
Route::post("cupdate",[MovieController::class,'update'])->name('cupdate');


