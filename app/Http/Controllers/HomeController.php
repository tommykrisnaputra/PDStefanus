<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\TemaPd;
use Carbon\Carbon;

class HomeController extends Controller {
    public function index() {
        $temaPd = TemaPd::where('active', '=', '1')->orderBy('date')->get();
        $events = Event::where('active', '=', '1')->orderBy('order_number')->get();

        // Feature the nearest upcoming topic; fall back to the most recent one.
        $today         = Carbon::today();
        $featuredTema  = $temaPd->first(fn ($tema) => Carbon::parse($tema->date)->gte($today))
            ?? $temaPd->last();
        $upcomingTema  = $temaPd
            ->filter(fn ($tema) => $featuredTema
                && $tema->id !== $featuredTema->id
                && Carbon::parse($tema->date)->gte($today))
            ->values();

        return view('home', [
            'events'       => $events,
            'featuredTema' => $featuredTema,
            'upcomingTema' => $upcomingTema,
        ]);
        }

    public function success() {
        return view('success');
        }

    public function login() {
        return view('login');
        }
    }
