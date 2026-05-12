<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'string'],
        ]);

        $email = strtolower(trim($request->email));

        // Deep Debugging: Log the lookup
        $userFound = \App\Models\User::where('email', $email)->first();
        \Illuminate\Support\Facades\Log::info('Password Reset Lookup', [
            'input_email' => $email,
            'user_found' => $userFound ? 'YES' : 'NO',
            'user_id' => $userFound->id ?? null,
            'is_soft_deleted' => $userFound && $userFound->deleted_at ? 'YES' : 'NO'
        ]);

        try {
            $status = Password::sendResetLink(['email' => $email]);

            return $status == Password::RESET_LINK_SENT
                        ? back()->with('status', __($status))
                        : back()->withInput($request->only('email'))
                            ->withErrors(['email' => __($status)]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('SMTP Failure during Password Reset', [
                'email' => $email,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => __('auth.smtp_error') . ': ' . $e->getMessage()]);
        }
    }
}
