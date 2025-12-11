<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FooterMessage;
use Inertia\Inertia;

class FooterController extends Controller
{
    public function index()
    {
        $footerMessages = FooterMessage::all();
        
        return Inertia::render('HomePage', [
            'footerMessages' => $footerMessages
        ]);
    }
}