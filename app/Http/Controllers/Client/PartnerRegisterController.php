<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\PartnerRegisterRequest;
use App\Services\PartnerRegistrationService;
use Illuminate\Http\Request;

class PartnerRegisterController extends Controller
{
    public function __construct(
        private PartnerRegistrationService $registrationService
    ) {}

    /**
     * Hien thi form dang ky doi tac
     */
    public function showForm()
    {
        $user = auth()->user();

        // Neu da co ho so doi tac, chuyen den trang partner
        if ($user->partnerProfile) {
            return redirect()->route('partner.dashboard')
                ->with('info', 'Ban da dang ky doi tac roi.');
        }

        return view('user.partner-register');
    }

    /**
     * Xu ly dang ky doi tac
     */
    public function register(PartnerRegisterRequest $request)
    {
        $user = auth()->user();

        // Kiem tra trung lap
        if ($user->partnerProfile) {
            return back()->with('error', 'Ban da co ho so doi tac.');
        }

        $partner = $this->registrationService->register(
            $user,
            $request->businessData(),
            $request->locationData()
        );

        return redirect()->route('home')
            ->with('success', 'Dang ky doi tac thanh cong! Ho so cua ban dang cho duyet.');
    }
}
