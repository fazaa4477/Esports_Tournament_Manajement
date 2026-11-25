<?php

namespace App\Http\Controllers\Captain;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Sesuai ketentuan redesign frontend:
     * Tidak ada dashboard khusus Captain. Captain langsung diarahkan ke homepage/portal tim.
     */
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route('captain.teams');
    }
}
