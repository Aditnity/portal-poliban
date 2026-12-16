<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $data = [
            'postsCount' => Post::query()->count(),
            'publishedPostsCount' => Post::query()->published()->count(),
            'recentPosts' => Post::query()->with('author')->latest('updated_at')->take(5)->get(),
        ];

        if ($user->isAdmin()) {
            $data += [
                'programsCount' => StudyProgram::query()->count(),
                'facilitiesCount' => Facility::query()->count(),
                'heroSlidesCount' => HeroSlide::query()->count(),
                'testimonialsCount' => Testimonial::query()->count(),
                'galleriesCount' => Gallery::query()->count(),
                'siteLinksCount' => SiteLink::query()->count(),
                'usersCount' => User::query()->count(),
            ];
        }

        return view('admin.dashboard', $data);
    }
}
