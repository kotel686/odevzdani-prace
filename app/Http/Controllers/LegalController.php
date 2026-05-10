<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Controller for handling legal-related static pages.
 */
class LegalController extends Controller
{
    /**
     * Display the Cookie Policy page.
     */
    public function cookies(): View
    {
        return view('legal.cookies');
    }
}
