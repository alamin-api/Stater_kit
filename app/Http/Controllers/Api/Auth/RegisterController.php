<?php
namespace App\Http\Controllers\Api\Auth;

use App\Helpers\OtpHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Models\CandidateProfile;
use App\Models\Tenant;
use App\Models\User;
use App\Services\SubscriptionService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    use ApiResponse;

    public function register(StoreUserRequest $request)
    {
        $data = $request->validated();
        $role = $data['role'];
        unset($data['role']);
        $user = User::create($data);

        // Assign role
        if ($role === 'recruiter') {
            $user->assignRole([
                'recruiter',
                'manager',
                'cashier',
            ]);
        } else {
            $user->assignRole('user');
        }
        if ($user) {
            return OtpHelper::sendEmailOtp($user->email, 'register');
        }

        return $this->error(null, 'Failed to register user', 500);
    }

    public function resendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), 'Validation failed', 422);
        }

        return OtpHelper::sendEmailOtp($request->email, 'register');
    }

    public function verifyRegisterOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'otp'   => 'required|integer',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), 'Validation failed', 422);
        }

        $cacheKey  = 'user_otp_' . $request->email;
        $cachedOtp = Cache::get($cacheKey);

        if (! $cachedOtp || $cachedOtp != $request->otp) {
            return $this->error(null, 'OTP expired or invalid!', 400);
        }

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return $this->error(null, 'User not found', 404);
        }

        // Verify email
        $user->update([
            'email_verified_at' => now(),
        ]);

        // Create Tenant ONLY for Recruiter
        if ($user->hasRole('recruiter')) {

            $tenant = Tenant::create([
                'name'  => $user->first_name . ' ' . $user->last_name . ' Company',
                'slug'  => Str::slug($user->first_name . '-' . $user->id),
                'email' => $user->email,
            ]);

            // Attach tenant to recruiter
            $user->update([
                'tenant_id' => $tenant->id,
            ]);

            // Start 7-day free trial
            SubscriptionService::startTrial($tenant->id);
        } elseif ($user->hasRole('user') && ! $user->candidateProfile()->exists()) {
            CandidateProfile::create([
                'user_id' => $user->id,
            ]);
        }

        // Clear OTP
        Cache::forget($cacheKey);

        return $this->success([
            'user' => $user->fresh(),
        ], 'Email verified successfully!');
    }
}
