<?php

namespace App\Http\Controllers\user;
use App\Http\Controllers\Controller;
use App\Models\User;

# use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function viewHome() {
        $users = User::orderBy('trade_points', 'DESC')->get();

        return view("contents.user.home", [
            'users' => $users,
        ]);
    }
}
