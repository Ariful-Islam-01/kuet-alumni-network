<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Class AdminDashboardController
 *
 * Handles placeholders and landing pages for the Admin dashboard.
 *
 * @package App\Http\Controllers
 */
class AdminDashboardController extends Controller
{
    /**
     * Display the Admin dashboard placeholder page.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        return view('dashboard.admin');
    }
}
