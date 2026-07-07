<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Class AdminController
 *
 * Handles the administrator home page and control panel index.
 * Only accessible by users with the admin role.
 *
 * @package App\Http\Controllers
 */
class AdminController extends Controller
{
    /**
     * Display the Admin Control Panel Home page.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        // Renders the admin index control panel view
        return view('admin.index');
    }
}
