<?php

namespace App\Services\V1\Auth;

use App\Enums\OtpTypeEnum;
use App\Enums\PhoneTypeEnum;
use App\Enums\RoleEnum;
use App\Exceptions\Auth\LoginFailedException;
use App\Exceptions\Auth\RegisterFailedException;
use App\Exceptions\Otp\OtpIsExpiredException;
use App\Exceptions\Otp\OtpIsInValidException;
use App\Models\Patient;
use App\Models\Phone;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AccountService
{
    public function __construct(private OtpService $otpService)
    {
    }

    public function register($data)
    {
        try {
            $otp = $this->otpService->check($data['phone_number'], $data['code'], OtpTypeEnum::PHONE_NUMBER_REGISTER);

            return DB::transaction(function () use (&$data,&$otp) {

                $user = User::create([
                    'name' => $data['name'],
                ]);

                $user->assignRole(RoleEnum::CITIZEN->value);

                Phone::create([
                    'user_id' => $user->id,
                    'number' => $data['phone_number'],
                    'type' => PhoneTypeEnum::AUTH->value,
                    'verified_at' => now(),
                ]);

                if (isset($data['profile_image']) && $data['profile_image']) {
                    $user->addMedia($data['profile_image'])
                        ->toMediaCollection('profile_image');
                }

                $token = $user->createToken('auth_token')->plainTextToken;

                DB::afterCommit(function () use (&$user,&$otp) {
                    dispatch(function () use ($user,&$otp) {
                        $otp->delete();
                        $user->forceFill(['last_login_at' => now()])->save();
                    })->afterResponse();
                });

                return [
                    'user' => $user,
                    'token' => $token
                ];
            });

        } catch (OtpIsExpiredException | OtpIsInValidException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new RegisterFailedException();
        }
    }

    public function login(array $data): array
    {
        try {
            $otp = $this->otpService->check($data['phone_number'], $data['code'], OtpTypeEnum::PHONE_NUMBER_LOGIN);

            $user = Phone::where('number', $data['phone_number'])
                ->firstOrFail()
                ->user;

                DB::afterCommit(function () use (&$user,&$otp) {
                    dispatch(function () use ($user,&$otp) {
                        $otp->delete();
                        $user->forceFill(['last_login_at' => now()])->save();
                    })->afterResponse();
                });

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'user' => $user,
                'token' => $token
            ];

        } catch (OtpIsExpiredException | OtpIsInValidException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new LoginFailedException();
        }
    }
}
