<?php

namespace App\Http\Controllers;

use App\Models\DailyCount;
use App\Models\Project;
use Illuminate\Http\Response;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function show(): View
    {
        DailyCount::add('view');

        return view('home', ['projects' => Project::published()->get()]);
    }

    /** Counts a tap on the WhatsApp link. */
    public function hit(string $action): Response
    {
        DailyCount::add($action);

        return response()->noContent();
    }
}
