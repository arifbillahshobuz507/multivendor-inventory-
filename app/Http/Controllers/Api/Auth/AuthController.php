<?php

namespace App\Http\Controllers\Api\Auth;

use App\Helper\JWTToken;
use App\Http\Controllers\Controller;
use App\Mail\OTPSend;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    // all user
    public function index(): JsonResponse
    {
        try {
            $user = User::all();
            return response()->json([
                'status' => 'success',
                'message' => 'All User Face successfully!',
                'data' => $user
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'Fail',
                'message' => 'Something went wrong',
                'errors' => $e->getMessage()
            ], 500);
        }
    }
    public function register(Request $request):JsonResponse
    {
        try {
            $request->validate([
                'title'     => 'required',
                'phone'     => 'nullable',
                'email'    => 'required|unique:users,email',
                'password' => 'required|min:6'
            ]);
            $password = Hash::make($request->input('password'));
            $email = $request->input('email');
            $title = $request->input('title');
            $phone = $request->input('phone');
            $user = User::create([
                'title'     => $title,
                'email'    => $email,
                'phone' => $phone,
                'password' => $password
            ], 201);
            return response()->json([
                'status' => 'success',
                'message' => 'User Create successful!',
                'data' => $user
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'Fail',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'Fail',
                'message' => 'Something went wrong',
                'errors' => $e->getMessage()
            ], 500);
        }
    }
    //uesr login
    public function login(Request $request):JsonResponse
    {
        try {
            $request->validate([
                'email'    => 'required',
                'password' => 'required|min:6'
            ]);
            $email = $request->input('email');
            $password = $request->input('password');
            $user =  User::where('email', '=', $email)->first();
            if (! $user || ! Hash::check($password, $user->password)) {
                return response()->json([
                    'status'  => 'failed',
                    'message' => 'unauthorized'
                ], 200);
            }
            // frontend set this token.
            $token = JWTToken::CreateToken($email, $user->id);
            // send mail
            // Mail::to($email)->send(new ActiveAccount($user->title));
            return response()->json([
                'status' => 'success',
                'message' => 'User Login successful!',
                'data' => $user
            ], 200)->cookie('token', $token, 525600);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'Fail',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'Fail',
                'message' => 'Something went wrong',
                'errors' => $e->getMessage()
            ], 500);
        }
    }
    // send otp
    public function sendOtp(Request $request):JsonResponse
    {
        try {
            $request->validate([
                'email'    => 'required'
            ]);
            $email= $request->input('email');
            $user = User::where('email', '=', $email)->first();
            if ($user == null) {
                return response()->json([
                    'status'  => 'Fail',
                    'message' => 'unauthorized'
                ], 401);
            }
            $otp = rand(10000000, 99999999);
            Mail::to($email)->send(new OTPSend($otp,$user->title));
            $user->update(['otp' => $otp]);
            return response()->json([
                'status' => 'Success',
                'message' => 'Please check your mail box!',
                'otp' => $otp
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'Fail',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'Fail',
                'message' => 'Something went wrong',
                'errors' => $e->getMessage()
            ], 500);
        }
    }
    //verify otp
    public function verifyOtp(Request $request):JsonResponse
    {
        try {
            $request->validate([
                'otp' => 'required|min:8'
            ]);
            $email = $request->input('email');
            $otp = $request->input('otp');
            $user = User::where('email', '=', $email)->where('otp', '=', $otp)->first();
            if ($user == null) {
                return response()->json([
                    'status'  => 'Fail',
                    'message' => 'unauthorized'
                ], 401);
            }
            $token = JWTToken::CreateTokenForVerify($email, $user->id);
            $user->update(['otp' => '0']);
            return response()->json([
                'status' => 'Success',
                'message' => 'Otp verification successful!',
                'token' => $token
            ], 200)->cookie('token', $token, 525600);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'Fail',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'Fail',
                'message' => 'Something went wrong',
                'errors' => $e->getMessage()
            ], 500);
        }
    }
    //reset Password
    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'password' => 'required|min:8'
            ]);
            $email= $request->header('email');
            $user = User::where('email', '=', $email)->first();
            if ($user == null) {
                return response()->json([
                    'status'  => 'failed',
                    'message' => 'unauthorized'
                ], 200);
            }
            $user->update(['password' => Hash::make($request->input('password'))]);
            return response()->json([
                'status' => 'success',
                'message' => 'Password Update Successful!'
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'Fail',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'Fail',
                'message' => 'Something went wrong',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

    // user login page
    public function userLogin():view
    {
        return  view('auth.login');
    }
    public function userIndex():view
    {
        return  view('auth.login');
    }
    public function userRegister():view
    {
        return  view('auth.register');
    }
    public function userSendOtp():view
    {
        return  view('auth.sendOtp');
    }
    public function userVerifyOtp():view
    {
        return  view('auth.verifyOtp');
    }
    public function userResetPassword():view
    {
        return  view('auth.resetPassword');
    }
    public function dashboard():view
    {
        return  view('auth.resetPassword');
    }


}
