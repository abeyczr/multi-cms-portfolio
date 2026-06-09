<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\HomeController;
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



	Route::get('/', [HomeController::class, 'index']);
	Route::post('/contact', [HomeController::class, 'contact'])->name('contact.store');

	Route::get('index/login', 'IndexController@login')->name('login');
	
	Route::post('auth/login', 'AuthController@login')->name('auth.login');
	Route::any('auth/logout', 'AuthController@logout')->name('logout')->middleware(['auth']);

	Route::get('auth/accountcreated', 'AuthController@accountcreated')->name('accountcreated');
	Route::get('auth/accountpending', 'AuthController@accountpending')->name('accountpending');
	Route::get('auth/accountblocked', 'AuthController@accountblocked')->name('accountblocked');
	Route::get('auth/accountinactive', 'AuthController@accountinactive')->name('accountinactive');


	
	Route::post('auth/login', 'AuthController@login')->name('auth.login');

/**
 * All routes which requires auth
 */
Route::middleware(['auth'])->group(function () {
		
	Route::get('home', 'HomeController@index')->name('home');

	

/* routes for BlogPosts Controller */
	Route::get('blogposts', 'BlogPostsController@index')->name('blogposts.index');
	Route::get('blogposts/index/{filter?}/{filtervalue?}', 'BlogPostsController@index')->name('blogposts.index');	
	Route::get('blogposts/view/{rec_id}', 'BlogPostsController@view')->name('blogposts.view');	
	Route::get('blogposts/add', 'BlogPostsController@add')->name('blogposts.add');
	Route::post('blogposts/add', 'BlogPostsController@store')->name('blogposts.store');
		
	Route::any('blogposts/edit/{rec_id}', 'BlogPostsController@edit')->name('blogposts.edit');	
	Route::get('blogposts/delete/{rec_id}', 'BlogPostsController@delete');

/* routes for Certificates Controller */
	Route::get('certificates', 'CertificatesController@index')->name('certificates.index');
	Route::get('certificates/index/{filter?}/{filtervalue?}', 'CertificatesController@index')->name('certificates.index');	
	Route::get('certificates/view/{rec_id}', 'CertificatesController@view')->name('certificates.view');	
	Route::get('certificates/add', 'CertificatesController@add')->name('certificates.add');
	Route::post('certificates/add', 'CertificatesController@store')->name('certificates.store');
		
	Route::any('certificates/edit/{rec_id}', 'CertificatesController@edit')->name('certificates.edit');	
	Route::get('certificates/delete/{rec_id}', 'CertificatesController@delete');

/* routes for ContactMessages Controller */
	Route::get('contactmessages', 'ContactMessagesController@index')->name('contactmessages.index');
	Route::get('contactmessages/index/{filter?}/{filtervalue?}', 'ContactMessagesController@index')->name('contactmessages.index');	
	Route::get('contactmessages/view/{rec_id}', 'ContactMessagesController@view')->name('contactmessages.view');	
	Route::get('contactmessages/add', 'ContactMessagesController@add')->name('contactmessages.add');
	Route::post('contactmessages/add', 'ContactMessagesController@store')->name('contactmessages.store');
		
	Route::any('contactmessages/edit/{rec_id}', 'ContactMessagesController@edit')->name('contactmessages.edit');	
	Route::get('contactmessages/delete/{rec_id}', 'ContactMessagesController@delete');

/* routes for Educations Controller */
	Route::get('educations', 'EducationsController@index')->name('educations.index');
	Route::get('educations/index/{filter?}/{filtervalue?}', 'EducationsController@index')->name('educations.index');	
	Route::get('educations/view/{rec_id}', 'EducationsController@view')->name('educations.view');	
	Route::get('educations/add', 'EducationsController@add')->name('educations.add');
	Route::post('educations/add', 'EducationsController@store')->name('educations.store');
		
	Route::any('educations/edit/{rec_id}', 'EducationsController@edit')->name('educations.edit');	
	Route::get('educations/delete/{rec_id}', 'EducationsController@delete');

/* routes for Experiences Controller */
	Route::get('experiences', 'ExperiencesController@index')->name('experiences.index');
	Route::get('experiences/index/{filter?}/{filtervalue?}', 'ExperiencesController@index')->name('experiences.index');	
	Route::get('experiences/view/{rec_id}', 'ExperiencesController@view')->name('experiences.view');	
	Route::get('experiences/add', 'ExperiencesController@add')->name('experiences.add');
	Route::post('experiences/add', 'ExperiencesController@store')->name('experiences.store');
		
	Route::any('experiences/edit/{rec_id}', 'ExperiencesController@edit')->name('experiences.edit');	
	Route::get('experiences/delete/{rec_id}', 'ExperiencesController@delete');

/* routes for PortfolioProfiles Controller */
	Route::get('portfolioprofiles', 'PortfolioProfilesController@index')->name('portfolioprofiles.index');
	Route::get('portfolioprofiles/index/{filter?}/{filtervalue?}', 'PortfolioProfilesController@index')->name('portfolioprofiles.index');	
	Route::get('portfolioprofiles/view/{rec_id}', 'PortfolioProfilesController@view')->name('portfolioprofiles.view');	
	Route::get('portfolioprofiles/add', 'PortfolioProfilesController@add')->name('portfolioprofiles.add');
	Route::post('portfolioprofiles/add', 'PortfolioProfilesController@store')->name('portfolioprofiles.store');
		
	Route::any('portfolioprofiles/edit/{rec_id}', 'PortfolioProfilesController@edit')->name('portfolioprofiles.edit');	
	Route::get('portfolioprofiles/delete/{rec_id}', 'PortfolioProfilesController@delete');

/* routes for ProjectImages Controller */
	Route::get('projectimages', 'ProjectImagesController@index')->name('projectimages.index');
	Route::get('projectimages/index/{filter?}/{filtervalue?}', 'ProjectImagesController@index')->name('projectimages.index');	
	Route::get('projectimages/view/{rec_id}', 'ProjectImagesController@view')->name('projectimages.view');	
	Route::get('projectimages/add', 'ProjectImagesController@add')->name('projectimages.add');
	Route::post('projectimages/add', 'ProjectImagesController@store')->name('projectimages.store');
		
	Route::any('projectimages/edit/{rec_id}', 'ProjectImagesController@edit')->name('projectimages.edit');	
	Route::get('projectimages/delete/{rec_id}', 'ProjectImagesController@delete');

/* routes for Projects Controller */
	Route::get('projects', 'ProjectsController@index')->name('projects.index');
	Route::get('projects/index/{filter?}/{filtervalue?}', 'ProjectsController@index')->name('projects.index');	
	Route::get('projects/view/{rec_id}', 'ProjectsController@view')->name('projects.view');
	Route::get('projects/masterdetail/{rec_id}', 'ProjectsController@masterDetail')->name('projects.masterdetail');	
	Route::get('projects/add', 'ProjectsController@add')->name('projects.add');
	Route::post('projects/add', 'ProjectsController@store')->name('projects.store');
		
	Route::any('projects/edit/{rec_id}', 'ProjectsController@edit')->name('projects.edit');	
	Route::get('projects/delete/{rec_id}', 'ProjectsController@delete');

/* routes for Skills Controller */
	Route::get('skills', 'SkillsController@index')->name('skills.index');
	Route::get('skills/index/{filter?}/{filtervalue?}', 'SkillsController@index')->name('skills.index');	
	Route::get('skills/view/{rec_id}', 'SkillsController@view')->name('skills.view');	
	Route::get('skills/add', 'SkillsController@add')->name('skills.add');
	Route::post('skills/add', 'SkillsController@store')->name('skills.store');
		
	Route::any('skills/edit/{rec_id}', 'SkillsController@edit')->name('skills.edit');	
	Route::get('skills/delete/{rec_id}', 'SkillsController@delete');

/* routes for SocialLinks Controller */
	Route::get('sociallinks', 'SocialLinksController@index')->name('sociallinks.index');
	Route::get('sociallinks/index/{filter?}/{filtervalue?}', 'SocialLinksController@index')->name('sociallinks.index');	
	Route::get('sociallinks/view/{rec_id}', 'SocialLinksController@view')->name('sociallinks.view');	
	Route::get('sociallinks/add', 'SocialLinksController@add')->name('sociallinks.add');
	Route::post('sociallinks/add', 'SocialLinksController@store')->name('sociallinks.store');
		
	Route::any('sociallinks/edit/{rec_id}', 'SocialLinksController@edit')->name('sociallinks.edit');	
	Route::get('sociallinks/delete/{rec_id}', 'SocialLinksController@delete');

/* routes for Testimonials Controller */
	Route::get('testimonials', 'TestimonialsController@index')->name('testimonials.index');
	Route::get('testimonials/index/{filter?}/{filtervalue?}', 'TestimonialsController@index')->name('testimonials.index');	
	Route::get('testimonials/view/{rec_id}', 'TestimonialsController@view')->name('testimonials.view');	
	Route::get('testimonials/add', 'TestimonialsController@add')->name('testimonials.add');
	Route::post('testimonials/add', 'TestimonialsController@store')->name('testimonials.store');
		
	Route::any('testimonials/edit/{rec_id}', 'TestimonialsController@edit')->name('testimonials.edit');	
	Route::get('testimonials/delete/{rec_id}', 'TestimonialsController@delete');

/* routes for Users Controller */
	Route::get('users', 'UsersController@index')->name('users.index');
	Route::get('users/index/{filter?}/{filtervalue?}', 'UsersController@index')->name('users.index');	
	Route::get('users/view/{rec_id}', 'UsersController@view')->name('users.view');
	Route::get('users/masterdetail/{rec_id}', 'UsersController@masterDetail')->name('users.masterdetail');	
	Route::any('account/edit', 'AccountController@edit')->name('account.edit');	
	Route::get('account', 'AccountController@index');	
	Route::get('users/add', 'UsersController@add')->name('users.add');
	Route::post('users/add', 'UsersController@store')->name('users.store');
		
	Route::any('users/edit/{rec_id}', 'UsersController@edit')->name('users.edit');	
	Route::get('users/delete/{rec_id}', 'UsersController@delete');
});


	
Route::get('componentsdata/user_id_option_list',  function(Request $request){
		$compModel = new App\Models\ComponentsData();
		return $compModel->user_id_option_list($request);
	}
)->middleware(['auth']);
	
Route::get('componentsdata/project_id_option_list',  function(Request $request){
		$compModel = new App\Models\ComponentsData();
		return $compModel->project_id_option_list($request);
	}
)->middleware(['auth']);
	
Route::get('componentsdata/users_email_value_exist',  function(Request $request){
		$compModel = new App\Models\ComponentsData();
		return $compModel->users_email_value_exist($request);
	}
)->middleware(['auth']);
	
Route::get('componentsdata/users_username_value_exist',  function(Request $request){
		$compModel = new App\Models\ComponentsData();
		return $compModel->users_username_value_exist($request);
	}
)->middleware(['auth']);


Route::post('fileuploader/upload/{fieldname}', 'FileUploaderController@upload');
Route::post('fileuploader/s3upload/{fieldname}', 'FileUploaderController@s3upload');
Route::post('fileuploader/remove_temp_file', 'FileUploaderController@remove_temp_file');

// (removed numeric root route) profile routes will be declared after static routes to avoid conflicts


/**
 * All static content routes
 */
Route::get('info/about',  function(){
		return view("pages.info.about");
	}
);
Route::get('info/faq',  function(){
		return view("pages.info.faq");
	}
);

Route::get('info/contact',  function(){
	return view("pages.info.contact");
}
);
Route::get('info/contactsent',  function(){
	return view("pages.info.contactsent");
}
);

Route::post('info/contact',  function(Request $request){
		$request->validate([
			'name' => 'required',
			'email' => 'required|email',
			'message' => 'required'
		]);

		$senderName = $request->name;
		$senderEmail = $request->email;
		$message = $request->message;

		$receiverEmail = config("mail.from.address");

		Mail::send(
			'pages.info.contactemail', [
				'name' => $senderName,
				'email' => $senderEmail,
				'comment' => $message
			],
			function ($mail) use ($senderEmail, $receiverEmail) {
				$mail->from($senderEmail);
				$mail->to($receiverEmail)
					->subject('Contact Form');
			}
		);
		return redirect("info/contactsent");
	}
);


Route::get('info/features',  function(){
		return view("pages.info.features");
	}
);

// Slug-based profile route (must be last to avoid catching other routes)
Route::get('/{slug}', [HomeController::class, 'showProfile'])->where('slug', '[A-Za-z0-9\-]+')->name('profile.show');
Route::get('info/privacypolicy',  function(){
		return view("pages.info.privacypolicy");
	}
);
Route::get('info/termsandconditions',  function(){
		return view("pages.info.termsandconditions");
	}
);

Route::get('info/changelocale/{locale}', function ($locale) {
	app()->setlocale($locale);
	session()->put('locale', $locale);
    return redirect()->back();
})->name('info.changelocale');