<?php

namespace App\Http\Controllers\Account;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

class AccountController
{

    public function showAlert($alertTitle, $alertText, $alertIcon){
        Session::flash('alertShow', true);
        Session::flash('alertTitle', $alertTitle);
        Session::flash('alertText', $alertText);
        Session::flash('alertIcon', $alertIcon);
    }

    public function updateAccountDetails(Request $request){

        try {
            // Validate the incoming request data
            $data = $request->validate([
                'name' => 'required',
                'email' => 'required',
                'address' => 'required',
                'birthdate' => 'required',
                'gender' => 'required'
            ]);


            $user = User::find(Auth::id());

            if ($user) {
                $user->User_Name = $data['name'];
                $user->Email = $data['email'];
                $user->Address = $data['address'];
                $user->Birthdate = $data['birthdate'];
                $user->Gender = $data['gender'];
                $user->save();
                $this->showAlert("Change Successful!", "Account details has been changed", "warning");
                return redirect()->back();
            }
        }
        catch (\Illuminate\Validation\ValidationException $e) {
            $this->showAlert("Validation failed!", "Please provide valid username and password.", "warning");
            return redirect()->back();
        }

    }



    public function updateAccountUsername(Request $request){

        try {
            // Validate the incoming request data
            $data = $request->validate([
                'old_username' => 'required',
                'new_username' => 'required',
                'confirm_username' => 'required',
            ]);


            $user = User::find(Auth::id());

            if(Auth::user()->Username == $data['old_username']){
                if($data['new_username'] == $data['confirm_username']){
                    if ($user) {
                        $user->Username = $data['new_username'];
                        $user->save();
                        $this->showAlert("Change Successful!", "Account details has been changed", "success");
                        return redirect()->back();
                    }else{
                        $this->showAlert("System Error!", "User not found!", "warning");
                        return redirect()->back();
                    }
                }
                else{
                    $this->showAlert("Username Mismatch", "New Usernames do not match!", "warning");
                    return redirect()->back();
                }
            }
            else{
                $this->showAlert("Credential error", "Old Username is incorrect!", "warning");
                return redirect()->back();
            }

        }
        catch (\Illuminate\Validation\ValidationException $e) {
            $this->showAlert("Validation failed!", "Please provide valid username and password.", "warning");
            return redirect()->back();
        }

    }







    public function updateAccountPassword(Request $request){

        try {
            // Validate the incoming request data
            $data = $request->validate([
                'old_password' => 'required',
                'new_password' => 'required',
                'confirm_password' => 'required',
            ]);


            $user = User::find(Auth::id());

            if(Hash::check($data['old_password'], Auth::user()->Password)) {
                if($data['new_password'] == $data['confirm_password']) {
                    if ($user) {
                        $user->Password = bcrypt($data['new_password']); // Hashing the new password
                        $user->save();
                        $this->showAlert("Change Successful!", "Account details have been changed", "success");
                        return redirect()->back();
                    } else {
                        $this->showAlert("System Error!", "User not found!", "warning");
                        return redirect()->back();
                    }
                } else {
                    $this->showAlert("Password Mismatch!", "New passwords do not match!", "warning");
                    return redirect()->back();
                }
            } else {
                $this->showAlert("Incorrect Password!", "The old password is incorrect!", "warning");
                return redirect()->back();
            }
            

        }
        catch (\Illuminate\Validation\ValidationException $e) {
            $this->showAlert("Validation failed!", "Please provide valid username and password.", "warning");
            return redirect()->back();
        }

    }
}
