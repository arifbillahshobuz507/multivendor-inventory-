<?php

namespace App\Http\Controllers\Api\Auth;

use App\Helper\JWTToken;
use App\Helper\ResponseFormat;
use App\Http\Controllers\Controller;
use App\Mail\OTPSend;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    // all user
    public function index(): JsonResponse
    {
        try {
            $user = User::all();
            return ResponseFormat::success('All User Face successfully!', $user);
        } catch (Exception $e) {
            return ResponseFormat::error('Something went wrong',500, $e->getMessage());
        }
    }
    public function register(Request $request):JsonResponse
    {
        try {
            //validation
            $validator  = Validator::make($request->all(),[
                'title'     => 'required',
                'phone'     => 'nullable',
                'email'    => 'required|unique:users,email',
                'password' => 'required|min:6'
            ]);
            if($validator ->fails()){
                return ResponseFormat::error('Validation Failed',$validator->errors(), 422);
            }
            $password = Hash::make($request->input('password'));
            $user = User::create([
                'title'     => $request->input('title'),
                'email'    => $request->input('email'),
                'phone' => $request->input('phone'),
                'password' => $password
            ], 201);
            return ResponseFormat::success('User Create successful!', $user,201);
        } catch (Exception $e) {
            return ResponseFormat::error('Something went wrong',$e->getMessage());
        }
    }
    //uesr login
    public function login(Request $request):JsonResponse
    {
        try {
            //validation
            $validator  = Validator::make($request->all(),[
                'email'    => 'required',
                'password' => 'required|min:6'
            ]);
            if($validator ->fails()){
                return ResponseFormat::error('Validation Failed',$validator->errors(), 422);
            }
            $email = $request->input('email');
            $password = $request->input('password');
            $user =  User::where('email', '=', $email)->first();
            if (! $user || ! Hash::check($password, $user->password)) {
                return ResponseFormat::error('unauthorized',null,401);
            }
            // frontend set this token.
            $token = JWTToken::CreateToken($email, $user->id);
            // send mail
            // Mail::to($email)->send(new ActiveAccount($user->title));
            return ResponseFormat::success('User Login successful!', $user)->cookie('token', $token, 525600);
        } catch (Exception $e) {
            return ResponseFormat::error('Something went wrong',$e->getMessage());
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
                return ResponseFormat::error('unauthorized',null,401);
            }
            $otp = rand(10000000, 99999999);
//            Mail::to($email)->send(new OTPSend($otp,$user->title));
            $user->update(['otp' => $otp]);
            return ResponseFormat::success('Please check your mail box!', $user);
        } catch (Exception $e) {
            return ResponseFormat::error('Something went wrong',$e->getMessage());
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
                return ResponseFormat::error('unauthorized',null,401);
            }
            $token = JWTToken::CreateTokenForVerify($email, $user->id);
            $user->update(['otp' => '0']);
            return ResponseFormat::success('Otp verification successful!', $user)->cookie('token', $token, 525600);
        } catch (Exception $e) {
            return ResponseFormat::error('Something went wrong',$e->getMessage());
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
                return ResponseFormat::error('unauthorized',null,401);
            }
            $user->update(['password' => Hash::make($request->input('password'))]);
            return ResponseFormat::success('Password Update Successful!', $user);
        } catch (Exception $e) {
            return ResponseFormat::error('Something went wrong',$e->getMessage());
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
