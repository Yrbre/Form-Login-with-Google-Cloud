<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class socialiteController extends Controller
{


    public function googleLogin(){
        return Socialite::driver('google')->redirect();
    }

        public function googleCallback(){
            try{
                $googleuser = Socialite::driver('google')->user();

            $user =User::where('google_id', $googleuser->id)->first();

            if($user){
                Auth::login($user);
                return redirect()->route('dashboard');
            }else{
                $newUser = User::create([
                    'name' => $googleuser->name,
                    'email' => $googleuser->email,
                    'password' => Hash::make('Password@123'),
                    'google_id' => $googleuser->id,
                ]);
                if($newUser){
                Auth::login($newUser);
                return redirect()->route('dashboard');
                }
            }

        }catch(Exception $e){
            dd($e);
        }

        }
}
