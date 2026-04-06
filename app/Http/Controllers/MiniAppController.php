<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class MiniAppController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('MiniApp', [
            'user' => request()->user(),
        ]);
    }
}
