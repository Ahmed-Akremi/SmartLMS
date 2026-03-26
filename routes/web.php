<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;   
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FormateurController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\ChapitreController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\CertifController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\CalanderController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\StripeController;  
use App\Http\Controllers\DashController;
use App\Models\Dash;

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

Route::get('/', function () {
    return view('auth.login');
});
Route::get('/LMS', function () {
    return view('auth.userlogin');
});
Route::get('/ajouter-admin', function () {
    return view('ajouter-admin');
});
Route::get('/ajouter-etudiant', function () {
    return view('ajouter-etudiant');
});
Route::get('/ajouter-formateur', function () {
    return view('ajouter-formateur');
});
Route::get('/ajouter-categorie', function () {
    return view('ajouter-categorie');
});
Route::get('/ajouter-cours', function () {
    return view('ajouter-cours');
});
Route::get('/ajouter-courses', function () {
    return view('front.ajouter-cour');
});
Route::get('/ajouter-chapitre', function () {
    return view('ajouter-chapitre');
});
Route::get('/ajouter-test', function () {
    return view('ajouter-test');
});
Route::get('/ajouter-certifs', function () {
    return view('ajouter-certifs');
})
;
Route::get('/ajouter-calander', function () {
    return view('ajouter-calander');
});
Route::get('/ajouter-contact', function () {
    return view('front.ajouter-contact');
});
Route::get('/ajouter-paiement', function () {
    return view('ajouter-paiement');
});
Route::get('/indexe', function () {
    return view('front.indexe');
});
Route::get('/courses', function () {
    return view('front.liste-cours');
});

Route::get('/dash-etudiant', function () {
    return view('front.dash-etudiant');
});
Route::get('/chapitre', function () {
    return view('front.chapitre');
});






//Route::get('/dash-etudiant',[DashController::class,'getDash']);



Route::get('/liste-admin',[AdminController::class,'getAdmin']);
Route::get('/liste-etudiant',[EtudiantController::class,'getEtudiant']);
Route::get('/liste-categorie',[CategorieController::class,'getCategorie']);
Route::get('/liste-cours',[CoursController::class,'getCours']);
Route::get('/courses',[CoursController::class,'getCourse']);
Route::get('/liste-chapitre',[ChapitreController::class,'getChapitre']);
Route::get('/liste-test',[TestController::class,'getTest']);
Route::get('/liste-formateur',[FormateurController::class,'getFormateur']);
Route::get('/liste-certifs',[CertifController::class,'getCertifs']);
Route::get('/liste-calander',[CalanderController::class,'getCalander']);
Route::get('/liste-contact',[ContactController::class,'getContact']);
Route::get('/liste-paiement',[PaiementController::class,'getPaiement']);
Route::get('/chapitre',[ChapitreController::class,'getChap']);

Route::get('/dash-etudiant',[DashController::class,'getDash']);




Route::get('/suppAdmin/{id}',[AdminController::class,'deleteAdmin']);
Route::get('/suppEtudiant/{id}',[EtudiantController::class,'deleteEtudiant']);
Route::get('/suppFormateur/{id}',[FormateurController::class,'deleteFormateur']);
Route::get('/suppCours/{id}',[CoursController::class,'deleteCours']);
Route::get('/suppChapitre/{id}',[ChapitreController::class,'deleteChapitre']);
Route::get('/suppTest/{id}',[TestController::class,'deleteTest']);
Route::get('/suppCertifs/{id}',[CertifController::class,'deleteCertifs']);
Route::get('/suppCalander/{id}',[CalanderController::class,'deleteCalander']);
Route::get('/suppContact/{id}',[ContactController::class,'deleteContact']);
Route::get('/suppPaiement/{id}',[PaiementController::class,'deletePaiement']);





Route::post('/ajoutadmin',[AdminController::class,'addAdmin']);
Route::post('/ajoutetudiant',[EtudiantController::class,'addEtudiant']);
Route::post('/ajoutformateur',[FormateurController::class,'addFormateur']);
Route::post('/ajoutcategorie',[CategorieController::class,'addCategorie']);
Route::post('/ajoutcours',[CoursController::class,'addCours']);
Route::post('/ajoutcourses',[CoursController::class,'addCourses']);
Route::post('/ajoutchapitre',[ChapitreController::class,'addChapitre']);
Route::post('/ajouttest',[TestController::class,'addTest']);
Route::post('/ajoutcertifs',[CertifController::class,'addCertif']);
Route::post('/ajoutcalander',[CalanderController::class,'addCalander']);
Route::post('/ajoutcontact',[ContactController::class,'addContact']);
Route::post('/ajoutpaiement',[PaiementController::class,'addPaiement']);




Route::get('/modifier-admin/{id}',[AdminController::class,'getAdminId'])->middleware('auth');

Route::get('/modifier-etudiant/{id}',[EtudiantController::class,'getEtudiantId']);
Route::get('/modifier-formateur/{id}',[FormateurController::class,'getFormateurId']);
Route::get('/modifier-categorie/{id}',[CategorieController::class,'getCategorieId']);
Route::get('/modifier-cours/{id}',[CoursController::class,'getCoursId']);
Route::get('/modifier-chapitre/{id}',[ChapitreController::class,'getChapitreId']);
Route::get('/modifier-test/{id}',[TestController::class,'getTestId']);
Route::get('/modifier-certifs/{id}',[CertifController::class,'getCertifsId']);
Route::get('/modifier-calander/{id}',[CalanderController::class,'getCalanderId']);
Route::get('/modifier-contact/{id}',[ContactController::class,'getContactId']);
Route::get('/modifier-paiement/{id}',[PaiementController::class,'getPaiementId']);
Route::get('/afficher-contact/{id}',[ContactController::class,'getContactId']);





Route::post('/modifAdmin',[AdminController::class,'updateAdmin']);
Route::post('/modifEtudiant',[EtudiantController::class,'updateEtudiant']);
Route::post('/modifFormateur',[FormateurController::class,'updateFormateur']);
Route::post('/modifCategorie',[CategorieController::class,'updateCategorie']);
Route::post('/modifCours',[CoursController::class,'updateCours']);
Route::post('/modifChapitre',[ChapitreController::class,'updateChapitre']); //* na77i id ya rass l7am
Route::post('/modifTest',[TestController::class,'updateTest']);

Route::post('/modifCalander',[CalanderController::class,'updateCalander']);



Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::get('/liste-admin', [AdminController::class, 'getadmin'])->name('liste-admin');
Route::get('/front/dash-etudiant', [CoursController::class, 'getCourse'])->name('front.dash-etudiant')->middleware('auth');
Route::get('/indexe', [FormateurController::class, 'getIndexe'])->name('front.indexe');





Route::get('/detail/{id}',[CoursController::class,'getDetailId']);


Route::get('/checkout', [StripeController::class, 'checkout']);
Route::post('/checkout/session', [StripeController::class, 'createCheckoutSession']);



Route::get('/checkout/success', [StripeController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [StripeController::class, 'cancel'])->name('checkout.cancel');





