<?php
namespace App\Http\Controllers;

use App\Helpers\Auth;
use Inertia\Inertia;

class CuotasInertiaController extends Controller
{
    public function index()
    {
        Auth::requireAdmin();
        Inertia::setRootView('app_inertia');
return Inertia::render('CuotasIndex');
    }
}
