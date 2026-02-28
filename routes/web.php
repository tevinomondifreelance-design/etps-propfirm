<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TraderDashboardController;
use App\Http\Controllers\Admin\ChallengeController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\TradingAccountController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PublicStatsController as AdminPublicStatsController;
use App\Http\Controllers\Admin\CapitalProviderTermsController;
use App\Http\Controllers\Admin\CapitalProviderApplicationController as AdminCapitalProviderApplicationController;
use App\Http\Controllers\Admin\CapitalProviderReportsController;
use App\Http\Controllers\Admin\MarketSymbolController;
use App\Http\Controllers\Admin\MarketDataSettingsController;
use App\Http\Controllers\Admin\PayoutController;
use App\Http\Controllers\SimTradingController;
use App\Http\Controllers\ChallengePurchaseController;
use App\Http\Controllers\TradeRoomController;
use App\Http\Controllers\PublicStatsController;
use App\Http\Controllers\PublicPayoutController;
use App\Http\Controllers\TraderRankingController;
use App\Http\Controllers\CapitalProviderDashboardController;
use App\Http\Controllers\CapitalProviderApplicationController;
use App\Http\Controllers\CapitalAllocationTemplateController;
use App\Http\Controllers\MarketDataController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ChartDrawingController;
use App\Http\Controllers\Admin\CertificateSignatoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'show'])->name('admin.dashboard');

    Route::get('/challenges', [ChallengeController::class, 'index'])->name('admin.challenges.index');

    Route::get('/accounts', [TradingAccountController::class, 'index'])->name('admin.accounts.index');
});

Route::middleware(['auth', 'superadmin'])->prefix('admin')->group(function () {
    Route::get('/challenges/{challenge}/edit', [ChallengeController::class, 'edit'])->name('admin.challenges.edit');
    Route::patch('/challenges/{challenge}', [ChallengeController::class, 'update'])->name('admin.challenges.update');
    Route::patch('/accounts/{account}/status', [TradingAccountController::class, 'updateStatus'])->name('admin.accounts.update-status');

    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('admin.users.update-role');

    Route::get('/stats', [AdminPublicStatsController::class, 'edit'])->name('admin.stats.edit');
    Route::post('/stats', [AdminPublicStatsController::class, 'update'])->name('admin.stats.update');
    Route::post('/stats/{stat}/revert', [AdminPublicStatsController::class, 'revert'])->name('admin.stats.revert');

    Route::get('/capital-terms', [CapitalProviderTermsController::class, 'edit'])->name('admin.capital-terms.edit');
    Route::post('/capital-terms', [CapitalProviderTermsController::class, 'update'])->name('admin.capital-terms.update');
    Route::post('/capital-terms/{term}/revert', [CapitalProviderTermsController::class, 'revert'])->name('admin.capital-terms.revert');

    Route::get('/capital-applications', [AdminCapitalProviderApplicationController::class, 'index'])->name('admin.capital-applications.index');
    Route::post('/capital-applications/{application}/approve', [AdminCapitalProviderApplicationController::class, 'approve'])->name('admin.capital-applications.approve');
    Route::post('/capital-applications/{application}/reject', [AdminCapitalProviderApplicationController::class, 'reject'])->name('admin.capital-applications.reject');

    Route::get('/capital-reports', [CapitalProviderReportsController::class, 'index'])->name('admin.capital-reports.index');
    Route::get('/capital-reports/export', [CapitalProviderReportsController::class, 'exportCsv'])->name('admin.capital-reports.export');
    Route::get('/capital-reports/print', [CapitalProviderReportsController::class, 'printView'])->name('admin.capital-reports.print');

    Route::get('/market-symbols', [MarketSymbolController::class, 'index'])->name('admin.market-symbols.index');
    Route::post('/market-symbols', [MarketSymbolController::class, 'store'])->name('admin.market-symbols.store');
    Route::patch('/market-symbols/{symbol}', [MarketSymbolController::class, 'update'])->name('admin.market-symbols.update');
    Route::get('/market-symbols/search', [MarketSymbolController::class, 'search'])
        ->middleware('throttle:20,1')
        ->name('admin.market-symbols.search');
    Route::get('/market-symbols/check', [MarketSymbolController::class, 'check'])
        ->middleware('throttle:20,1')
        ->name('admin.market-symbols.check');
    Route::post('/market-settings', [MarketDataSettingsController::class, 'update'])
        ->name('admin.market-settings.update');

    Route::get('/payouts', [PayoutController::class, 'index'])->name('admin.payouts.index');
    Route::get('/payouts/create', [PayoutController::class, 'create'])->name('admin.payouts.create');
    Route::post('/payouts', [PayoutController::class, 'store'])->name('admin.payouts.store');
    Route::post('/payouts/import', [PayoutController::class, 'import'])->name('admin.payouts.import');
    Route::get('/payouts/{payout}/edit', [PayoutController::class, 'edit'])->name('admin.payouts.edit');
    Route::patch('/payouts/{payout}', [PayoutController::class, 'update'])->name('admin.payouts.update');
    Route::post('/certificates/signatory', [CertificateSignatoryController::class, 'update'])->name('admin.certificates.signatory');
});



Route::get('/', function () {
    return view('welcome');
});

Route::get('/capital/apply', [CapitalProviderApplicationController::class, 'create'])->name('capital.apply');
Route::post('/capital/apply', [CapitalProviderApplicationController::class, 'store'])->name('capital.apply.submit');

Route::get('/stats', [PublicStatsController::class, 'show'])->name('stats');
Route::get('/payouts', [PublicPayoutController::class, 'index'])->name('payouts');
Route::get('/rankings', [TraderRankingController::class, 'index'])->name('rankings');
Route::get('/market/price', [MarketDataController::class, 'price'])
    ->middleware('throttle:30,1')
    ->name('market.price');
Route::get('/market/history', [MarketDataController::class, 'history'])
    ->middleware(['auth', 'throttle:60,1'])
    ->name('market.history');
Route::get('/market/stream', [MarketDataController::class, 'stream'])
    ->middleware('throttle:120,1')
    ->name('market.stream');
Route::post('/market/broadcast', [MarketDataController::class, 'broadcastOnce'])
    ->middleware('throttle:10,1')
    ->name('market.broadcast');


Route::get('/dashboard', [TraderDashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::get('/traderoom', [TradeRoomController::class, 'show'])->name('traderoom');
    Route::middleware('capital')->prefix('capital')->group(function () {
        Route::get('/dashboard', [CapitalProviderDashboardController::class, 'index'])->name('capital.dashboard');
        Route::get('/terms', [CapitalProviderDashboardController::class, 'terms'])->name('capital.terms');
        Route::post('/terms', [CapitalProviderDashboardController::class, 'acceptTerms'])->name('capital.terms.accept');
        Route::get('/templates', [CapitalAllocationTemplateController::class, 'index'])->name('capital.templates');
        Route::post('/templates', [CapitalAllocationTemplateController::class, 'store'])->name('capital.templates.store');
        Route::delete('/templates/{template}', [CapitalAllocationTemplateController::class, 'destroy'])->name('capital.templates.destroy');
        Route::post('/shortlist/{trader}', [CapitalProviderDashboardController::class, 'shortlist'])->name('capital.shortlist');
        Route::post('/unshortlist/{trader}', [CapitalProviderDashboardController::class, 'unshortlist'])->name('capital.unshortlist');
        Route::post('/allocate/{trader}', [CapitalProviderDashboardController::class, 'allocate'])->name('capital.allocate');
    });
    Route::post('/challenges/purchase', [ChallengePurchaseController::class, 'store'])->name('challenges.purchase');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('sim')->group(function () {
        Route::get('/price', [SimTradingController::class, 'price'])->name('sim.price');
        Route::post('/order', [SimTradingController::class, 'order'])->name('sim.order');
        Route::post('/close', [SimTradingController::class, 'close'])->name('sim.close');
        Route::post('/close-all', [SimTradingController::class, 'closeAll'])->name('sim.close-all');
    });

    Route::get('/chart-drawings', [ChartDrawingController::class, 'show'])->name('chart-drawings.show');
    Route::post('/chart-drawings', [ChartDrawingController::class, 'store'])->name('chart-drawings.store');
});

require __DIR__.'/auth.php';
