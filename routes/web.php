<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/set/lang/{lang}', function ($lang) {
    if (in_array($lang, ['ckb', 'en', 'ar'])) {
        setcookie('lang', $lang, time() + (60 * 24 * 365), '/');
    }
    return redirect()->back();
});


Route::middleware(['lang'])->group(function () {


    Route::middleware(['auth'])->group(function () {
        Route::post('/logout', function () {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect('/user/login');
        })->name('logout');
    });
    Route::get('/', function () {
        return view('welcome');
    })->name('home');

    // superadmin routes
    Route::middleware(['auth:admin'])->prefix('admins')->group(function () {
        Route::get("/home", [AdminController::class, 'home'])->name("adminhome");
        Route::get("/adddonatin", [AdminController::class, 'adddonatin'])->name("adminadddonatin");
        Route::get("/alldonations", [AdminController::class, 'alldonations'])->name("adminalldonations");
        Route::get("/addrecipients", [AdminController::class, 'addrecipients'])->name("adminaddrecipients");
        Route::get("/allrecipients", [AdminController::class, 'allrecipients'])->name("adminallrecipients");
        Route::get("/allrequest", [AdminController::class, 'allrequest'])->name("adminallrequest");
        Route::get("/recipients/{id}", [AdminController::class, 'recipients'])->name("adminrecipientsid");
        Route::get("/recipientsmovments", [AdminController::class, 'recipientsmovments'])->name("adminrecipientsmovments");
        Route::get("/inventory", [AdminController::class, 'inventory'])->name("admininventory");
        Route::get("/inventorymovments", [AdminController::class, 'inventory_mov'])->name("admininventorymov");
        Route::get("/usersrecord", [AdminController::class, 'usersrecord'])->name("adminusersrecord");
        Route::get("/inactiveusers", [AdminController::class, 'inactive'])->name("admininactive");
        Route::get('/addnewuser', [AdminController::class, 'addnewuser'])->name('adminadduser');
        Route::get('/exunits', [AdminController::class, 'exunits'])->name('adminexunits');
        Route::get("/bannedusers", [AdminController::class, 'banned'])->name("adminbanned");
        Route::get("/reports", [AdminController::class, 'reports'])->name("adminreports");
        Route::get("/adminsrecords", [AdminController::class, 'adminsrecords'])->name("adminadminsrecords");
        Route::get("/addnewadmin", [AdminController::class, 'addnewadmin'])->name("adminaddnewadmin");
        Route::get("/allpost", [AdminController::class, 'allpost'])->name("adminallpost");
        Route::get("/posts", [AdminController::class, 'posts'])->name("adminposts");
        Route::get('/admin/report/print-base64', [ReportController::class, 'printBase64'])->name('admin.report.printBase64');
        Route::get('/admin/report/print-html', [ReportController::class, 'printHtml'])->name('admin.report.printHtml');
        Route::get('/admin/report/export',     [ReportController::class, 'export'])->name('admin.report.export');
        Route::post("/logout", function () {
            Auth::guard('admin')->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect("/admins/login");
        })->name("adminlogout");
    });
    // end superadmin routes

    // all admin routes
    Route::prefix('admins')->group(function () {
        Route::get("/login", [AdminController::class, 'login'])->name("adminlogin");
        Route::get("/register", [AdminController::class, 'register'])->name("adminregister");
        Route::get("/profile", [AdminController::class, 'adminprofile'])->name("adminprofile");
    });
    // end all admin 
    // QZ Tray print 
    Route::get('/sign-message', function (\Illuminate\Http\Request $request) {
    $privateKey = openssl_pkey_get_private(file_get_contents(storage_path('app/private-key.pem')));
    openssl_sign($request->query('request'), $signature, $privateKey, OPENSSL_ALGO_SHA512);
    return base64_encode($signature);
});
    // users route 
    Route::prefix('user')->group(function () {
        Route::get("/login", [UserController::class, 'login'])->name("userlogin");
        Route::get("/register", [UserController::class, 'register'])->name("userlregister");
        Route::get("/profile", [UserController::class, 'userprofile'])->name("userprofile");
        Route::get("/hospitals", [UserController::class, 'hospitals'])->name("userhospitals");
    });
    // end users route
});
