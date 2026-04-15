use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\MessageController;
use App\Http\Controllers\api\ProfileController;

// Freelancer Controllers
use App\Http\Controllers\api\Freelancer\ServiceController;
use App\Http\Controllers\api\Freelancer\ApplicationController;
use App\Http\Controllers\api\Freelancer\DashboardController as FreelancerDashboard;

// Client Controllers
use App\Http\Controllers\api\Client\MissionController;
use App\Http\Controllers\api\Client\OrderController;
use App\Http\Controllers\api\Client\ReviewController;
use App\Http\Controllers\api\Client\FreelanceSearchController;
use App\Http\Controllers\api\TokenController;

// Admin Controllers
use App\Http\Controllers\api\Admin\AdminDashboardController;
use App\Http\Controllers\api\Admin\AdminController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/', function () {
    return response()->json(['status' => 'L’API MorLance est opérationnelle']);
});

Route::middleware('auth:sanctum')->group(function () {
    
    Route::get('/user', [AuthController::class, 'fetchUser'])->name('user');
    Route::post('/logout', [AuthController::class, 'logout']);

    // Profile (Shared)
    Route::get('/profile/{userId}', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    // Messages (Shared)
    Route::get('/messages', [MessageController::class, 'getConversations']);
    Route::get('/messages/{user}', [MessageController::class, 'getChat']);
    Route::post('/messages', [MessageController::class, 'sendMessage']);

    // --- Freelancer Section ---
    Route::middleware('role:freelancer')->group(function () {
        Route::apiResource('services', ServiceController::class);
        Route::get('/freelancer/dashboard', [FreelancerDashboard::class, 'index']);
        Route::get('/freelancer/applications', [ApplicationController::class, 'index']);
        Route::post('/missions/{mission}/apply', [ApplicationController::class, 'store']);
        Route::delete('/applications/{application}', [ApplicationController::class, 'cancel']);
    });

    // --- Client Section ---
    // Missions (Search for all, create for client)
    Route::get('/missions', [MissionController::class, 'index']);
    Route::get('/missions/{mission}', [MissionController::class, 'show']);
    
    // Freelancer Search
    Route::get('/freelancers', [FreelanceSearchController::class, 'index']);
    Route::get('/freelancers/{id}', [FreelanceSearchController::class, 'show']);

    Route::apiResource('orders', OrderController::class);
    Route::post('/reviews', [ReviewController::class, 'store']);
    
    // Tokens (Client)
    Route::get('/tokens/packs', [TokenController::class, 'getPacks']);
    Route::post('/tokens/buy', [TokenController::class, 'buyPack']);
    Route::get('/tokens/balance', [TokenController::class, 'getBalance']);

    Route::middleware('role:client')->group(function () {
        Route::post('/missions', [MissionController::class, 'store']);
    });

    // --- Admin Section ---
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
        Route::get('/admin/users', [AdminController::class, 'users']);
        Route::post('/admin/users/{user}/toggle', [AdminController::class, 'toggleUserStatus']);
        Route::post('/admin/token-packs', [AdminController::class, 'storeTokenPack']);
        Route::post('/admin/categories', [AdminController::class, 'storeCategory']);
    });
});
