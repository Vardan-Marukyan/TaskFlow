<?php

namespace App\Http\Controllers\Auth;


use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Models\User;

class LoginController extends Controller
{
    /**
     * @return Factory|View|\Illuminate\View\View
     */
    public function index()
    {
        return view('auth.login');
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $req = $request->all(['password', 'email']);

        $user = User::query()->where(['users.password' => $req['password'], 'users.email' => $req['email']])->first();

        if ($user){
            return Redirect::route('home');
        }

        return Redirect::route('login');
    }
}
