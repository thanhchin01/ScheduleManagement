<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class OnboardingController extends Controller
{
    public function register(): View
    {
        return view('partner.onboarding.register.index');
    }

    public function pending(): View
    {
        return view('partner.onboarding.pending.index');
    }
}
