<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Keyword;
use App\Models\Status;
use App\Models\StatusKeyword;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class MainController extends Controller
{
    public function mainTables()
    {
        $data['statuses'] = Status::all();
        $data['trainers'] = User::where('trainer', 1)->get();
        $data['keywords'] = Keyword::orderBy('keyword')->get();
        return view('admin.mainTables', $data);
    }

    public function addTrainer(Request $request)
    {
        DB::beginTransaction();
        $request->validate([
            'email' => 'required|email|unique:users,email'
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'trainer' => 1,
        ]);

        $file = $request->file('image');
        $image = \Str::random(20) . '.' . $file->getClientOriginalExtension();
        $file->storeAs('trainers', $image, 'public');

        $user->Trainer()->create([
            'desc' => $request->desc,
            'image' => $image,
        ]);
        DB::commit();
        return redirect()->back()->with('msg', 'success');
    }
    public function addKeyword(Request $request)
    {
        $keys = explode('-', $request->keywords);
        foreach ($keys as $key => $value) {
            Keyword::create([
                'keyword' => $value,
            ]);
        }
        return redirect()->back()->with('msg', 'success');
    }
    public function addState(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:statuses,name',
            'image' => 'nullable|image',
        ]);

        if ($request->file('image')) {
            $file = $request->file('image');
            $image = \Str::random(20) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('statuses', $image, 'public');
        }

        Status::create([
            'name' => $request->name,
            'desc' => $request->desc,
            'image' => $image ?? Null,
        ]);
        return redirect()->back()->with('msg', 'success');
    }

    public function deleteState($id)
    {
        $status = Status::find($id);
        $status->delete();
        $imgPath = public_path('/images/statuses/' . $status->image);
        if (File::exists($imgPath)) {
            File::delete($imgPath);
        }
        return redirect()->back()->with('msg', 'success');
    }
    public function deleteKeyword($id)
    {
        $status = Keyword::find($id);
        $status->delete();
        return redirect()->back()->with('msg', 'success');
    }

    public function addStateKeys(Request $request)
    {
        StatusKeyword::create([
            'state_id' => $request->state_id,
            'key_id' => $request->key_id,
            'desc' => $request->desc,
        ]);
        return response()->json(['msg' => 'success'], 200);
    }

    public function messages($id = null)
    {
        $convs = Conversation::with('Messages')->where('trainer_id', Auth::id())->get();
        $conv = null;
        if ($id) {
            $conv = Conversation::with('Messages')->where('trainer_id', Auth::id())->where('id', $id)->first();
            if (!$conv) abort(404);
        }
        return view('admin.messages', compact('convs', 'conv'));
    }

    public function sendMessage(Request $request, $id)
    {
        $conv = Conversation::where('trainer_id', Auth::id())->where('id', $id)->first();
        if (!$conv) abort(404);
        $conv->Messages()->create([
            'sender' => 'trainer',
            'message' => $request->message,
        ]);
        return back();
    }
}
