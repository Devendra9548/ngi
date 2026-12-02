<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontendController;
use App\Http\Controllers\backendController;
use App\Http\Controllers\usersController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\HomeCmsController;
use App\Http\Controllers\BlogAdminController;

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

Route::post('/reviews', [frontendController::class, 'reviewData'])->name('reviews');

Route::get('/safty', [frontendController::class, 'websecure']);
Route::get('/destroy', [frontendController::class, 'destroy']);

Route::get('/dev', [frontendController::class, 'working']);

Route::middleware(['safty'])->group(function () {
Route::get('/', [frontendController::class, 'home'])->name('homepage');
Route::get('/home2', [frontendController::class, 'home2'])->name('homepage2');
Route::get('/about', [frontendController::class, 'about'])->name('about'); 
Route::get('/our-solution', [frontendController::class, 'oursolution'])->name('oursolution');
Route::get('/our-work', [frontendController::class, 'ourWork'])->name('ourWork');
Route::get('/our-team', [frontendController::class, 'ourTeam'])->name('ourTeam');
Route::get('/gallery', [frontendController::class, 'gallery'])->name('gallery');
Route::get('/video-gallery', [frontendController::class, 'videoGallery'])->name('videoGallery');
Route::get('/impact', [frontendController::class, 'impact'])->name('impact');
Route::get('/legal-notice', [frontendController::class, 'legalnotice'])->name('legalnotice');
Route::get('/privacy-policy', [frontendController::class, 'privacypolicy'])->name('privacy');
Route::get('/terms-and-conditions', [frontendController::class, 'termsConditions'])->name('termsConditions');
Route::get('/partner-with-us', [frontendController::class, 'partnerWithUs'])->name('partnerWithUs');
Route::get('/donation', [frontendController::class, 'donation'])->name('donation');
Route::get('/affiliation', [frontendController::class, 'affiliations'])->name('affiliations');
Route::get('/careers', [frontendController::class, 'careers'])->name('careers');

Route::get('/ncnda7', [frontendController::class, 'ncnda'])->name('ncnda');
Route::get('/ncnda', [frontendController::class, 'ncndamain'])->name('ncndamain');

Route::get('/search', [frontendController::class, 'search'])->name('front.search');
Route::get('/blog', [frontendController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [frontendController::class, 'singleblog'])->name('front.singleblog');
Route::get('/contact-us', [frontendController::class, 'contact'])->name('contact');
Route::post('/contact-us', [frontendController::class, 'sendcontact']); 
Route::post('/affiliateform-post', [frontendController::class, 'sendaffiliateform']); 


// Route::get('/categories', [frontendController::class, 'blogcategories'])->name('front.categories');
// Route::get('/categories/{slug}', [frontendController::class, 'singlecategories'])->name('front.singlecategories');

Route::get('/login',[usersController::class,'users'])->name('login.users');
Route::post('/checklogin',[usersController::class,'checklogin'])->name('checklogin.users');
Route::post('/login',[usersController::class, 'wpaddusers']);
Route::get('/logout',[usersController::class, 'logout'])->name('clogout');
Route::get('/dashboard',[usersController::class, 'dashboard'])->name('login.dashboard');
Route::get('/dashboard/{id}',[usersController::class, 'getorder']);
Route::delete('/dashboard/{id}',[usersController::class, 'deletegetorder']);
Route::post('/dashboard/userupdate',[usersController::class, 'userupdate']);
Route::post('/purchased',[usersController::class, 'purchased']);

Route::prefix('/admin')->group(function(){
  Route::get('/',[backendController::class, 'login']);
  Route::get('/dashboard',[backendController::class, 'dashboard'])->name('dashboard');
  Route::post('/login',[backendController::class, 'checklogin'])->name('login');
  Route::get('/logout',[backendController::class, 'logout'])->name('logout');

  // ---- Blogs (BlogAdminController) ----
  Route::middleware('admincms')->group(function () {
    Route::get('/all-blogs',[BlogAdminController::class, 'index'])->name('all-blogs');
    Route::get('/add-blog',[BlogAdminController::class, 'create'])->name('add-blog');
    Route::post('/add-blog',[BlogAdminController::class, 'store'])->name('wpadd-blog');
    Route::get('/edit-blog/{id}',[BlogAdminController::class, 'edit'])->name('edit-blog');
    Route::post('/update-blog',[BlogAdminController::class, 'update'])->name('update-blog');
    Route::delete('/delete-blog/{id}',[BlogAdminController::class, 'destroy'])->name('delete-blog');
  });
  // purane links ke liye
  Route::redirect('/all-products', '/admin/all-blogs');
  Route::redirect('/add-product', '/admin/add-blog');

  Route::get('/all-homes/{id}',[backendController::class, 'allhomes'])->name('all-homes');
  Route::post('/update-home',[backendController::class, 'Updatehome']);
  Route::delete('/delete-home/{id}',[backendController::class, 'Deletehome']);

  Route::get('/all-reviews',[backendController::class, 'allreviews'])->name('all-reviews');
  Route::get('/get-review/{id}',[backendController::class, 'getReview'])->name('get-review');
  Route::delete('/delete-reviews/{id}',[backendController::class, 'DeleteReviews']);

  Route::get('/all-contacts',[backendController::class, 'allContacts'])->name('all-contacts');
  Route::get('/single-contact/{id}',[backendController::class, 'singleContact'])->name('single-contact');
  Route::delete('/delete-contact/{id}',[backendController::class, 'DeleteContact']);
  Route::get('/contact-export-csv', [backendController::class, 'contactdownloadCSV'])->name('contact.export.csv');
  Route::get('/contact-export-pdf', [backendController::class, 'contactdownloadPDF'])->name('contact.export.pdf');
  Route::get('/single-contact-export-csv/{id}', [backendController::class, 'singlecontactdownloadCSV']);
  Route::get('/single-contact-export-pdf/{id}', [backendController::class, 'singlecontactdownloadPDF']);


  Route::get('/all-affiliates',[backendController::class, 'allAffiliates'])->name('all-affiliates');
  Route::get('/single-affiliate/{id}',[backendController::class, 'singleAffiliate'])->name('single-affiliate');
  Route::delete('/delete-affiliate/{id}',[backendController::class, 'DeleteAffiliate']);
  Route::get('/export-csv', [backendController::class, 'downloadCSV'])->name('export.csv');
  Route::get('/export-csv/{id}', [backendController::class, 'singledownloadCSV']);
  Route::get('/export-pdf', [backendController::class, 'downloadPDF'])->name('export.pdf');
  Route::get('/export-pdf/{id}', [backendController::class, 'singledownloadPDF']);
  

  // ---- Blog categories (BlogAdminController) ----
  Route::middleware('admincms')->group(function () {
    Route::get('/all-blogs-categories',[BlogAdminController::class, 'categories'])->name('all-blogs-categories');
    Route::get('/add-blog-category',[BlogAdminController::class, 'createCategory'])->name('add-blog-category');
    Route::post('/add-blog-category',[BlogAdminController::class, 'storeCategory'])->name('wpadd-blog-category');
    Route::get('/edit-blog-categories/{id}',[BlogAdminController::class, 'editCategory'])->name('edit-blog-category');
    Route::post('/update-blog-category',[BlogAdminController::class, 'updateCategory'])->name('update-blog-category');
    Route::delete('/delete-blog-categories/{id}',[BlogAdminController::class, 'destroyCategory'])->name('delete-blog-category');
  });

  
  Route::get('/all-customers',[backendController::class, 'allcustomers'])->name('all-customers');
  Route::delete('/delete-customers/{id}',[backendController::class, 'DeleteCustomer']);

  Route::get('/post-seo/{id}',[backendController::class, 'postseo'])->name('postseo');
  Route::post('/post-seo',[backendController::class, 'wpaddpostseo']);
  
  Route::get('/post-cat-seo/{id}',[backendController::class, 'postcatseo'])->name('postcatseo');
  Route::post('/post-cat-seo',[backendController::class, 'wpaddpostcatseo']); 

  Route::get('/global-seo',[backendController::class, 'globalseo'])->name('global-seo'); 
  Route::post('/global-seo',[backendController::class, 'wpglobalseo'])->name('wp-global-seo'); 

  Route::get('/admin-info',[backendController::class, 'admininfo'])->name('admin-info'); 
  Route::post('/admin-info',[backendController::class, 'wpadmininfo'])->name('wp-admin-info'); 

  Route::get('/page-seo',[backendController::class, 'pageseo'])->name('page-seo'); 
  Route::get('/add-page',[backendController::class, 'getpage'])->name('add-page'); 
  Route::post('/add-page',[backendController::class, 'addpage']); 
  Route::get('/edit-page/{id}',[backendController::class, 'geteditpage']); 
  Route::post('/update-page',[backendController::class, 'updatepageseo']); 
  Route::get('/delete-page/{id}',[backendController::class, 'deletepageseo']); 

  // ---- Home Page CMS ----
  Route::middleware('admincms')->prefix('/home-page')->group(function () {
    Route::get('/',[HomeCmsController::class, 'index'])->name('homecms.index');
    Route::get('/section/{section}',[HomeCmsController::class, 'edit'])->name('homecms.edit');
    Route::post('/section/{section}',[HomeCmsController::class, 'saveContent'])->name('homecms.content');
    Route::post('/section/{section}/{group}/items',[HomeCmsController::class, 'itemStore'])->name('homecms.item.store');
    Route::post('/section/{section}/{group}/bulk',[HomeCmsController::class, 'itemBulk'])->name('homecms.item.bulk');
    Route::post('/items/{id}',[HomeCmsController::class, 'itemUpdate'])->name('homecms.item.update');
    Route::delete('/items/{id}',[HomeCmsController::class, 'itemDelete'])->name('homecms.item.delete');
  });
});

Route::get('/{slug}',[frontendController::class, 'redirectpage'])->name('front.redirectpage');

});

