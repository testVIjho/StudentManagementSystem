<?php

use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Pdo\Firebird;
use App\http\Controllers\StudentController;
use App\http\Controllers\UserController;



Route::get('/',function(){
return view('home');
});
Route::post('/formsubmitted',function(Request $request){
// $data = $request->only(['UserName']);
// $data = $request->except(['UserName']);
// $data = $request->has('UserName');
// $data = $request->filled('UserName');
// $data = $request->missing('UserName');
//Testing Git Commit
$request->validate([
    'UserName'=>'required|min:4|max:10',
    'email'=>'required|min:15|min:30'
]);
return redirect()->back();

})->name('formsubmitted');

Route::get('/student/report',[StudentController::class,'report'])->name('student.report');
Route::get('/student/filter',[StudentController::class,'filter'])->name('student.filter');
Route::resource('/student',StudentController::class);
Route::resource('/course',CourseController::class);

Route::get('/user',[UserController::class,'index'])->name('users.index');