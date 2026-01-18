<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {

        $startDate = Carbon::now()->subDays(90);
        $trendingCourse = Course::withCount([
            'ChildCourses as course_count' => function ($query) use ($startDate) {
                $query->where('created_at', '>=', $startDate);
            }
        ])
            ->orderByRaw('(course_count) DESC')
            ->limit(3)
            ->get();
        if (count($trendingCourse) == 0) $trendingProducts = Course::latest()->take(3)->get();

        return view('index', compact('trendingCourse'));
    }

    public function register(Request $request)
    {
        DB::beginTransaction();
        $request->validate([
            'email' => 'required|email|unique:users,email'
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'trainer' => 0,
        ]);

        // $file = $request->file('image');
        // $image = Str::random(20) . '.' . $file->getClientOriginalExtension();
        // $file->storeAs('trainers', $image, 'public');

        $user->Child()->create([
            'name' => $request->name,
            'mother_name' => $request->mother_name,
            'birth_year' => $request->birth_year,
            'state_id' => $request->state_id,
            'live' => $request->live,
            'gender' => $request->gender,
            // 'image' => $image,
        ]);
        DB::commit();
        Auth::login($user);
        return redirect()->to('/')->with('msg', 'Welcome ' . $request->name);
    }
}
