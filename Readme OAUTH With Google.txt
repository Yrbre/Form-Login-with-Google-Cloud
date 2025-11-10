OAUTH With Google

1. .env
- GOOGLE_CLINT_ID
- GOOGLE_CLIENT_SECRET
- GOOGLE_REDIRECT_URL
2. config/service.php
- add this
'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

3. web.php
- create route

4. model/user.php (for fillable google_id)
- add fillable

5. database/migrate/user (add column google_id)
- add column google_id in table user

6.controller 
- create controller socialiteController.php
-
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

view login route auth.google (name web.php)
