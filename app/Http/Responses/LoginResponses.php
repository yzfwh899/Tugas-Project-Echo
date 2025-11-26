<?php

namespace App\Http\Responses;

use Faker\Provider\Base;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard;
use Filament\Auth\http\Responses\Auth\Responses\LoginResponses as BaseloginResponse;
use Illuminate\Http\RedirectResponse;

class LoginResponses extends BaseloginResponses
{
    public function toResponse($request): RedirectResponse
    {
        $user = $request->user();
        $panel = Filament::getCurrentPanel() ?? Filament::getPanel('admin');
        
        if ($user) {
            return redirect()->to(Dashboard::getUrl(panel: 'user'));
        }

        if ($user -> hasRole('admin')) {
            return redirect()->to(Dashboard::getUrl(panel: 'admin'));
        }

        if ($user->hasRole('technician')) {
            return redirect()->to(Dashboard::getUrl(panel: 'technician'));
        }

        return redirect()->to(Dashboard::getUrl(panel: 'user'));

    }
}