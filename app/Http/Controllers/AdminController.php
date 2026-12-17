<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->withCount(['workoutPlans', 'agendaEvents', 'meals'])
            ->orderBy('id')
            ->get();

        return view('admin.index', ['users' => $users]);
    }
}
