<?php
namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreSocialUserRequest;
use App\Models\CandidateProfile;
use App\Models\Tenant;
use App\Models\User;
use App\Services\SubscriptionService;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SocialAuthController extends Controller
{
    use ApiResponse;

    public function socialLogin(StoreSocialUserRequest $request)
    {
        $data = $request->validated();
        $role = $data['role'];

        // 1️ Find user (provider OR email)
        $user = User::where(function ($q) use ($data) {
            $q->where('provider', $data['provider'])
                ->where('provider_id', $data['provider_id']);
        })
            ->orWhere('email', $data['email'])
            ->first();

        // 2️ Download avatar (optional)
        $avatarPath = null;

        if (! empty($data['avatar_path'])) {
            try {
                $contents  = file_get_contents($data['avatar_path']);
                $imageName = Str::uuid() . '.jpg';

                $folder = 'uploads/profileImages';
                $path   = public_path($folder);

                if (! file_exists($path)) {
                    mkdir($path, 0755, true);
                }

                file_put_contents($path . '/' . $imageName, $contents);
                $avatarPath = '/' . $folder . '/' . $imageName;
            } catch (\Exception $e) {
                // Ignore avatar failure (do not block login)
            }
        }

        // 3️ Create user if not exists
        if (! $user) {
            $user = User::create([
                'first_name'        => $data['first_name'] ?? 'Unknown',
                'last_name'         => $data['last_name'] ?? null,
                'email'             => $data['email'],
                'provider'          => $data['provider'],
                'provider_id'       => $data['provider_id'],
                'password'          => Hash::make(Str::random(24)),
                'avatar_path'       => $avatarPath,
                'email_verified_at' => now(),
                'is_active'         => true,
                'tenant_id'         => null,
            ]);

            // Assign role
            if ($role === 'recruiter') {
                $user->assignRole(['recruiter']);
            } else {
                $user->assignRole('user');
            }
        }

        // 4️ Recruiter → Tenant + Trial
        if ($user->hasRole('recruiter') && ! $user->tenant_id) {

            $tenant = Tenant::create([
                'name'      => $user->first_name . ' Company',
                'slug'      => Str::slug($user->first_name . '-' . $user->id),
                'email'     => $user->email,
                'phone'     => $user->phone,
                'is_active' => true,
            ]);

            $user->update([
                'tenant_id' => $tenant->id,
            ]);

            // Start 7-day trial
            SubscriptionService::startTrial($tenant->id);
        } elseif ($user->hasRole('user') && ! $user->candidateProfile()->exists()) {
            CandidateProfile::create([
                'user_id' => $user->id,
            ]);
        }

        $token = $user->createToken('api')->plainTextToken;

        $user->fresh();
        $user->load('tenant', 'candidateProfile', 'candidateProfile.socialLinks:platform,url,sort_order');
        return $this->success([
            'user'       => $user,
            'token'      => $token,
            'token_type' => 'Bearer',
        ], 'Login successful');
    }
}
