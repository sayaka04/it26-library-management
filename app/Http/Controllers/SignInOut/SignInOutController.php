<?php
namespace App\Http\Controllers\SignInOut;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class SignInOutController{

    public function showAlert($alertTitle, $alertText, $alertIcon){
        Session::flash('alertShow', true);
        Session::flash('alertTitle', $alertTitle);
        Session::flash('alertText', $alertText);
        Session::flash('alertIcon', $alertIcon);
    }

    public function signInAuthenticate(Request $request){

        $handler = new SignInOutHandler();

        try {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'username' => 'required',
                'password' => 'required',
            ]);
        
            //Authenticating Credentials
        if(!$handler->authenticate($validatedData['username'], $validatedData['password'])){
            $this->showAlert("Authentication failed!", "Credentials do not match our records.", "error");
            return redirect()->back();
        }
        return $handler->goToPortal();
        }
        catch (\Illuminate\Validation\ValidationException $e) {
            $this->showAlert("Validation failed!", "Please provide valid username and password.", "warning");
            return redirect()->back();
        }

    }
    
    public function signOut(){
        Auth::logout();
        return redirect()->route('sign-in');
        
    }
    

}