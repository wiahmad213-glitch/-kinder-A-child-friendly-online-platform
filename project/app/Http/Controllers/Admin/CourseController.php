<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChoiceExercise;
use App\Models\Course;
use App\Models\CourseKeyword;
use App\Models\CourseLevelExercise;
use App\Models\ExerciseContent;
use App\Models\Keyword;
use App\Models\ListenExercise;
use App\Models\SpeckExercise;
use App\Models\Status;
use App\Models\TextExercise;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CourseController extends Controller
{
    public function index()
    {
        $data['courses'] = Course::all();
        $data['statuses'] = Status::all();
        $data['keywords'] = Keyword::all();
        $data['trainers'] = User::where('trainer', 1)->get();
        return view('admin.courses', $data);
    }
    public function courseEx($id)
    {
        $data['course'] = Course::findOrFail($id);
        return view('admin.course_level_ex', $data);
    }

    public function addCourseEx(Request $request)
    {
        CourseLevelExercise::create([
            'title' => $request->title,
            'number' => $request->number,
            'course_level_id' => $request->course_level_id,
            'done_percent' => $request->done_percent,
        ]);
        return redirect()->back()->with('msg', 'success');
    }
    public function deleteCourseEx($id)
    {
        CourseLevelExercise::findOrFail($id)->delete();
        return redirect()->back()->with('msg', 'success');
    }

    public function Excersises()
    {
        $data['courses'] = Course::all();
        return view('admin.exercises', $data);
    }
    public function addCourse(Request $request)
    {
        DB::beginTransaction();
        $file = $request->image;
        $img = $file->getClientOriginalName();
        $file->storeAs("Courses", $img, 'public');

        $course = Course::create([
            'state_id' => $request->state_id,
            'trainer_id' => $request->trainer_id,
            'title' => $request->title,
            'desc' => $request->desc,
            'age' => $request->age,
            'features' => $request->features,
            'duration_per_day' => $request->duration_per_day,
            'image' => $img,
        ]);

        for ($i = 0; $i < count($request->level_desc); $i++) {
            if ($request->level_desc[$i])
                $course->Levels()->create([
                    'level' => $i + 1,
                    'desc' => $request->level_desc[$i],
                ]);
        }

        foreach ($request->keywords as $key => $value) {
            $course->Keywords()->create([
                'key_id' => $value,
            ]);
        }
        DB::commit();
        return redirect()->back()->with('msg', 'success');
    }
    public function editCourse(Request $request, $id)
    {
        DB::beginTransaction();
        $course = Course::findOrFail($id);
        $img = $course->image;
        if ($request->image) {
            $imgPath = public_path('/images/Courses/' . $course->image);
            if (File::exists($imgPath)) {
                File::delete($imgPath);
            }
            $file = $request->image;
            $img = $file->getClientOriginalName();
            $file->storeAs("Courses", $img, 'public');
        }
        $course->update([
            'state_id' => $request->state_id,
            'trainer_id' => $request->trainer_id,
            'title' => $request->title,
            'desc' => $request->desc,
            'age' => $request->age,
            'features' => $request->features,
            'duration_per_day' => $request->duration_per_day,
            'image' => $img,
        ]);

        $course->Keywords()->delete();
        foreach ($request->keywords as $key => $value) {
            $course->Keywords()->create([
                'key_id' => $value,
            ]);
        }
        DB::commit();
        return redirect()->back()->with('msg', 'success');
    }
    public function deleteCourse($id)
    {
        $c = Course::findOrFail($id);
        $c->delete();
        $imgPath = public_path('/images/Courses/' . $c->image);
        if (File::exists($imgPath)) {
            File::delete($imgPath);
        }
        return redirect()->back()->with('msg', 'success');
    }

    public function addListen(Request $request)
    {
        $file = $request->image;
        $img =  \Str::random(20) . '.' . $file->getClientOriginalExtension();
        $file->storeAs("exercises", $img, 'public');
        ListenExercise::create([
            'text' => $request->text,
            'level' => $request->level,
            'image' => $img,
        ]);
        return response()->json(['msg' => 'success'], 200);
    }

    public function deleteListen($id)
    {
        DB::beginTransaction();
        $c = ListenExercise::findOrFail($id);
        foreach ($c->Content as $key => $value) {
            $value->delete();
        }
        $c->delete();
        $imgPath = public_path('/images/exercises/' . $c->image);
        if (File::exists($imgPath)) {
            File::delete($imgPath);
        }
        DB::commit();
        return redirect()->back()->with('msg', 'success');
    }
    public function addSpeck(Request $request)
    {
        $file = $request->image;
        $img =  \Str::random(20) . '.' . $file->getClientOriginalExtension();
        $file->storeAs("exercises", $img, 'public');
        SpeckExercise::create([
            'text' => $request->text,
            'level' => $request->level,
            'image' => $img,
        ]);
        return response()->json(['msg' => 'success'], 200);
    }

    public function deleteSpeck($id)
    {
        DB::beginTransaction();
        $c = SpeckExercise::findOrFail($id);
        foreach ($c->Content as $key => $value) {
            $value->delete();
        }
        $c->delete();
        $imgPath = public_path('/images/exercises/' . $c->image);
        if (File::exists($imgPath)) {
            File::delete($imgPath);
        }
        DB::commit();
        return redirect()->back()->with('msg', 'success');
    }

    public function addChoice(Request $request)
    {
        $name = \Str::random(20);
        $coverName = null;
        if ($request->cover) {
            $cover = $request->cover;
            $coverName =  $name . '-' . $cover->getClientOriginalName();
            $cover->storeAs("exercises", $coverName, 'public');
        }

        if ($request->choice_types == 'text') {
            $choices = $request->choices;
            $correct_answer = $request->choice;
        } else if ($request->images) {
            $choices = [];
            foreach ($request->images as $key => $value) {
                $file = $value;
                $img = $name . '-' . $file->getClientOriginalName();
                $file->storeAs("exercises", $img, 'public');
                $choices[] = $img;
            }
            $choices = implode('&', $choices);
            $file = $request->image;
            $correct_answer = $name . '-' . $file->getClientOriginalName();
        } else return 0;

        ChoiceExercise::create([
            'question' => $request->question,
            'level' => $request->level,
            'choice_types' => $request->choice_types,
            'image' => $coverName,
            'choices' => $choices,
            'correct_answer' => $correct_answer,
        ]);
        return response()->json(['msg' => 'success'], 200);
    }

    public function deleteChoice($id)
    {
        DB::beginTransaction();

        $c = ChoiceExercise::findOrFail($id);

        foreach ($c->Content as $key => $value) {
            $value->delete();
        }

        $c->delete();

        if ($c->image) {
            $imgPath = public_path('/images/exercises/' . $c->image);
            if (File::exists($imgPath)) {
                File::delete($imgPath);
            }
        }

        if ($c->choice_types == 'images') {
            $imgs = explode('&', $c->choices);
            foreach ($imgs as $key => $value) {
                $imgPath = public_path('/images/exercises/' . $value);
                if (File::exists($imgPath)) {
                    File::delete($imgPath);
                }
            }
        }
        DB::commit();
        return redirect()->back()->with('msg', 'success');
    }
    public function addText(Request $request)
    {
        $name = \Str::random(20);
        $coverName = null;
        if ($request->cover) {
            $cover = $request->cover;
            $coverName =  $name . '-' . $cover->getClientOriginalName();
            $cover->storeAs("exercises", $coverName, 'public');
        }

        TextExercise::create([
            'question' => $request->question,
            'level' => $request->level,
            'image' => $coverName,
            'correct_answer' => $request->correct_answer,
        ]);
        return response()->json(['msg' => 'success'], 200);
    }

    public function deleteText($id)
    {
        DB::beginTransaction();
        $c = TextExercise::findOrFail($id);

        foreach ($c->Content as $key => $value) {
            $value->delete();
        }

        $c->delete();

        if ($c->image) {
            $imgPath = public_path('/images/exercises/' . $c->image);
            if (File::exists($imgPath)) {
                File::delete($imgPath);
            }
        }
        DB::commit();
        return redirect()->back()->with('msg', 'success');
    }

    public function addCourseExContent(Request $request)
    {
        $id = $request->id;

        if ($request->listen)
            foreach ($request->listen as $key => $value) {
                ExerciseContent::create([
                    'exercise_id' => $id,
                    'content_type' => 'App\Models\ListenExercise',
                    'content_id' =>  $value,
                ]);
            }
        if ($request->speck)
            foreach ($request->speck as $key => $value) {
                ExerciseContent::create([
                    'exercise_id' => $id,
                    'content_type' => 'App\Models\SpeckExercise',
                    'content_id' =>  $value,
                ]);
            }
        if ($request->text)
            foreach ($request->text as $key => $value) {
                ExerciseContent::create([
                    'exercise_id' => $id,
                    'content_type' => 'App\Models\TextExercise',
                    'content_id' =>  $value,
                ]);
            }
        if ($request->choose)
            foreach ($request->choose as $key => $value) {
                ExerciseContent::create([
                    'exercise_id' => $id,
                    'content_type' => 'App\Models\ChoiceExercise',
                    'content_id' =>  $value,
                ]);
            }
        return redirect()->back()->with('msg', 'success');
    }

    public function deleteCourseExContent($id)
    {
        ExerciseContent::findOrFail($id)->delete();
        return redirect()->back()->with('msg', 'success');
    }
}
