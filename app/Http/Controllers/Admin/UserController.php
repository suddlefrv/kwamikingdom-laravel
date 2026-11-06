<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Support\ExperienceService;
use App\Models\ExperienceEvent;

class UserController extends Controller
{

    public function index()
    {
        $users = User::orderBy('id')->get();
        return view('admin.users.index', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $comments = Comment::with('episode.season')
            ->where('email', $user->email)
            ->orderBy('created', 'desc')
            ->get();

        return view('admin.users.edit', [
            'user' => $user,
            'comments' => $comments,
            'experience' => app(ExperienceService::class)->progress($user),
            'experienceEvents' => ExperienceEvent::query()
                ->where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->limit(50)
                ->get(),
        ]);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:accounts,username',
            'email' => 'required|email|max:255|unique:accounts,email',
            'permission' => 'required|integer|min:0|max:3',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'permission' => $request->permission,
            'created' => now(),
            'lastupdate' => now(),
            'lastip' => request()->ip(),
        ]);

        return redirect()->route('admin.users.edit', $user->id)->with('success', 'Kullanıcı başarıyla oluşturuldu.');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'permission' => 'required|integer|min:0|max:3',
            'password' => 'nullable|string|confirmed|min:6',
            'experience_level' => 'required|integer|min:1|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user->username = $request->username;
        $user->email = $request->email;
        $user->permission = $request->permission;
        app(ExperienceService::class)->setLevel($user, (int) $request->experience_level);

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.edit', $user->id)->with('success', 'Kullanıcı başarıyla güncellendi.');
    }


    //
}
