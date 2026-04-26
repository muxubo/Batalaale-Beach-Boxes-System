<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\BoxesController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\checkController;





Route::get('/', function () {
    return view('welcome');
});



Route::middleware('auth')->group(function () {
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/logout', [AdminController::class, 'AdminDestroy'])->name('admin.logout');




Route::middleware(['auth'])->group(function () {
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('index'); 
    })->name('dashboard');

    
});


Route::get('/your/profile', [AdminController::class, 'YourProfile'])->name('your.profile');
Route::post('/profile/store', [AdminController::class, 'ProfileStore'])->name('profile.store');
Route::get('/edit/profile/store/{id}', [AdminController::class, 'EditProfileStore'])->name('edit.profile.store');
Route::get('/change/password', [AdminController::class, 'ChangePassword'])->name('change.password');
Route::post('/update/password', [AdminController::class, 'UpdatePassword'])->name('update.password');





   Route::controller(AdminController::class)->group(function(){

    Route::get('/users' , 'AllUsers')->name('all.users');
    Route::get('/add/user' , 'AddUser')->name('add.user');
    Route::post('/store/user','StoreUser')->name('user.store');
    Route::get('/edit/user/{id}','Edituser')->name('edit.user');
    Route::post('/update/user','UpdateUser')->name('user.update');
    Route::get('/delete/user/{id}','DeleteUser')->name('delete.user');
    Route::post('/reset/user/{id}','ResetUserPassword')->name('reset.user.password');

});


 
  


   Route::controller(RoleController::class)->group(function(){
    Route::get('/all/permission','AllPermission')->name('all.permission');
    Route::get('/add/permission','AddPermission')->name('add.permission');
    Route::post('/store/permission','StorePermission')->name('permission.store');
    Route::get('/edit/permission/{id}','EditPermission')->name('edit.permission');
   
   Route::post('/update/permission/{id}','UpdatePermission')->name('permission.update');
      Route::get('/delete/permission/{id}','DeletePermission')->name('delete.permission');
   
   });

//Roles All Route 
Route::controller(RoleController::class)->group(function(){

    Route::get('/all/roles','AllRoles')->name('all.roles');
    //Route::get('/add/roles','AddRoles')->name('add.roles');
    Route::post('/store/roles','StoreRoles')->name('roles.store');
    Route::get('/edit/roles/{id}','EditRoles')->name('edit.roles');
   
   Route::post('/update/roles/{id}','UpdateRoles')->name('roles.update');
    Route::get('/delete/roles/{id}','DeleteRoles')->name('delete.roles');
   
   });


///Add Roles in Permission All Route 
Route::controller(RoleController::class)->group(function(){

    Route::get('/add/roles/permission','AddRolesPermission')->name('add.roles.permission');
     Route::post('/role/permission/store','StoreRolesPermission')->name('role.permission.store');
   
      Route::get('/all/roles/permission','AllRolesPermission')->name('all.roles.permission');
   
     Route::get('/admin/edit/roles/{id}','AdminEditRoles')->name('admin.edit.roles');
   
       Route::post('/role/permission/update/{id}','RolePermissionUpdate')->name('role.permission.update');
   
     Route::get('/admin/delete/roles/{id}','AdminDeleteRoles')->name('admin.delete.roles');
    
   });



    Route::controller(ReportController::class)->group(function(){

        Route::get('/reports' , 'reportView')->name('report.view');
        Route::post('/visitors/report/pdf' , 'visitorsReportPDF')->name('visitors.report.pdf');
        Route::post('/cities/report/pdf' , 'citiesReportPDF')->name('cities.report.pdf');
        Route::post('/country/report/pdf' , 'countryReportPDF')->name('country.report.pdf');
        Route::post('/boxe/report/pdf' , 'boxeReportPDF')->name('boxe.report.pdf');


       
});




Route::controller(BoxesController::class)->group(function(){

    Route::get('/all/boxes', 'Allboxes')->name('all.boxes');
    Route::post('/store/boxes', 'storeBoxes')->name('store.boxes');
    Route::post('/update/boxes/{id}', 'updateBoxes')->name('update.boxes');
    Route::get('/delete/boxes/{id}', 'deleteBoxes')->name('delete.boxes');

});

Route::controller(CountryController::class)->group(function(){

    Route::get('/all/countries', 'Allcountries')->name('all.countries');
    Route::post('/store/countries', 'storecountries')->name('store.countries');
    Route::post('/update/countries/{id}', 'updatecountries')->name('update.countries');
    Route::get('/delete/countries/{id}', 'deletecountries')->name('delete.countries');

});

Route::controller(VisitorController::class)->group(function(){

Route::get('/all/visitors', 'AllVisitors')->name('all.visitors');
Route::get('/register/visitor', 'registerVisitor')->name('register.visitor');
Route::post('/store/visitor', 'storeVisitor')->name('store.visitor');
Route::get('/edit/visitor/{id}', 'editVisitor')->name('edit.visitor');
Route::post('/update/visitor', 'updateVisitor')->name('update.visitor');
Route::get('/view/visitor', 'viewVisitor')->name('view.visitor');
Route::get('/delete/visitor/{id}', 'deleteVisitor')->name('delete.visitor');



});

Route::controller(CityController::class)->group(function(){

Route::get('/all/cities', 'AllCities')->name('all.cities');
Route::post('/store/city', 'storeCity')->name('store.city');
Route::post('/update/city/{id}', 'updateCity')->name('update.city');
Route::get('/delete/city/{id}', 'deleteCity')->name('delete.city');



});

Route::controller(TableController::class)->group(function(){

Route::get('/all/table', 'Alltable')->name('all.table');
Route::get('/register/table', 'registertable')->name('register.table');
Route::post('/store/table', 'storetable')->name('store.table');
Route::get('/edit/table', 'editVisitor')->name('edit.table');
Route::post('/update/table', 'updatetable')->name('update.table');
Route::get('/view/table', 'viewVisitor')->name('view.table');
Route::get('/delete/table/{id}', 'deletetable')->name('delete.table');

});
Route::controller(StatusController::class)->group(function(){

Route::get('/all/status', 'Allstatus')->name('all.status');
Route::post('/store/status', 'storestatus')->name('store.status');
Route::post('/update/status/{id}', 'updatestatus')->name('update.status');
Route::get('/delete/status/{id}', 'deletestatus')->name('delete.status');





});
Route::controller(checkController::class)->group(function(){

Route::get('/all/check', 'Allcheck')->name('all.check');
Route::post('/store/check', 'storecheck')->name('store.check');
Route::post('/update/status/{id}', 'updatestatus')->name('update.check');
Route::get('/delete/check/{id}', 'deletecheck')->name('delete.check');
});
});






