<?php 

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\PortfolioProfiles;
use App\Models\Skills;
use App\Models\Projects;
use App\Models\Experiences;
use App\Models\Educations;
use App\Models\Certificates;
use App\Models\Testimonials;
use App\Models\SocialLinks;
use App\Models\BlogPosts;
use App\Models\ContactMessages;
use App\Models\Users;
use Illuminate\Http\Request;

/**
 * Home Page Controller
 * @category  Controller
 */
class HomeController extends Controller{
    /**
     * Index Action
     * @return \Illuminate\View\View
     */
    public function index(){
        if(auth()->check()){
            $user = auth()->user();
            return view("pages.home.index", compact('user'));
        }

        // support multiple portfolio profiles (for profile navigation)
        $profiles = PortfolioProfiles::all();
        $profile = $profiles->first();

        // determine user_id to scope all queries (fallback to first user)
        $userId = null;
        if($profile && $profile->user_id) {
            $userId = $profile->user_id;
        } else {
            $firstUser = Users::first();
            $userId = $firstUser ? $firstUser->id : null;
        }

        $skills = $userId ? Skills::where('user_id', $userId)->get() : Skills::all();
        $projects = $userId ? Projects::where('user_id', $userId)->where('status','Published')->latest()->get() : Projects::where('status','Published')->latest()->get();
        $experiences = $userId ? Experiences::where('user_id', $userId)->latest()->get() : Experiences::latest()->get();
        $educations = $userId ? Educations::where('user_id', $userId)->latest()->get() : Educations::latest()->get();
        $certificates = $userId ? Certificates::where('user_id', $userId)->latest()->get() : Certificates::latest()->get();
        $testimonials = $userId ? Testimonials::where('user_id', $userId)->latest()->get() : Testimonials::latest()->get();
        $blogs = $userId ? BlogPosts::where('user_id', $userId)->where('status','Published')->latest()->get() : BlogPosts::where('status','Published')->latest()->get();
        $socials = $userId ? SocialLinks::where('user_id', $userId)->get() : SocialLinks::all();

        $contactUser = null;
        if($profile && $profile->user_id) {
            $contactUser = Users::find($profile->user_id);
        }
        if(!$contactUser) {
            $contactUser = Users::first();
        }

        $contactPhone = $contactUser ? $contactUser->phone : null;
        $whatsappPhone = null;
        if($contactPhone) {
            $numbers = preg_replace('/[^0-9]/', '', $contactPhone);
            if(str_starts_with($numbers, '0')) {
                $whatsappPhone = '62'.ltrim($numbers, '0');
            } else {
                $whatsappPhone = $numbers;
            }
        }

        return view('pages.index', compact(
            'profile',
            'profiles',
            'skills',
            'projects',
            'experiences',
            'educations',
            'certificates',
            'testimonials',
            'blogs',
            'socials',
            'contactPhone',
            'whatsappPhone'
        ));
    }

    /**
     * Show profile by id at root path like /1 or /2
     */
    public function showProfile($slug)
    {
        $profile = PortfolioProfiles::where('slug', $slug)->first();
        if(!$profile){
            // fallback to numeric id for backward compatibility
            $profile = PortfolioProfiles::findOrFail($slug);
        }

        // load other page data scoped to this profile's user_id
        $userId = $profile && $profile->user_id ? $profile->user_id : (Users::first() ? Users::first()->id : null);

        $skills = $userId ? Skills::where('user_id', $userId)->get() : Skills::all();
        $projects = $userId ? Projects::where('user_id', $userId)->where('status','Published')->latest()->get() : Projects::where('status','Published')->latest()->get();
        $experiences = $userId ? Experiences::where('user_id', $userId)->latest()->get() : Experiences::latest()->get();
        $educations = $userId ? Educations::where('user_id', $userId)->latest()->get() : Educations::latest()->get();
        $certificates = $userId ? Certificates::where('user_id', $userId)->latest()->get() : Certificates::latest()->get();
        $testimonials = $userId ? Testimonials::where('user_id', $userId)->latest()->get() : Testimonials::latest()->get();
        $blogs = $userId ? BlogPosts::where('user_id', $userId)->where('status','Published')->latest()->get() : BlogPosts::where('status','Published')->latest()->get();
        $socials = $userId ? SocialLinks::where('user_id', $userId)->get() : SocialLinks::all();

        $contactUser = null;
        if($profile && $profile->user_id) {
            $contactUser = Users::find($profile->user_id);
        }
        if(!$contactUser) {
            $contactUser = Users::first();
        }

        $contactPhone = $contactUser ? $contactUser->phone : null;
        $whatsappPhone = null;
        if($contactPhone) {
            $numbers = preg_replace('/[^0-9]/', '', $contactPhone);
            if(str_starts_with($numbers, '0')) {
                $whatsappPhone = '62'.ltrim($numbers, '0');
            } else {
                $whatsappPhone = $numbers;
            }
        }

        // also pass all profiles for navigation
        $profiles = PortfolioProfiles::all();

        return view('pages.index', compact(
            'profile',
            'profiles',
            'skills',
            'projects',
            'experiences',
            'educations',
            'certificates',
            'testimonials',
            'blogs',
            'socials',
            'contactPhone',
            'whatsappPhone'
        ));
    }

    /**
     * Contact form submit
     */
    public function contact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        ContactMessages::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'is_read' => 0,
        ]);

        return redirect('/#contact')->with('success', 'Pesan Anda telah dikirim. Terima kasih!');
    }
}
