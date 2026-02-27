<?php

namespace App\Http\Controllers\SignUp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
class SignUpController
{

    public function showAlert($alertTitle, $alertText, $alertIcon){
        Session::flash('alertShow', true);
        Session::flash('alertTitle', $alertTitle);
        Session::flash('alertText', $alertText);
        Session::flash('alertIcon', $alertIcon);
    }

    public function getValues(Request $request){
        try{
            return $request->validate([
                'username' => 'required',
                'password' => 'required',
                'name' => 'required',
                'email' => 'required',
                'address' => 'required',
                'birthdate' => 'required',
                'gender' => 'required|in:Male,Female',
            ]);
        }catch (\Illuminate\Validation\ValidationException $e) {
            return false;
        }
    }

    public function signUp(Request $request){


        $data = $this->getValues($request);


        $user = new User();
        if (!empty($data)) {
            $user->User_Name = $data['name'];
            $user->Username = $data['username'];
            $user->Password = bcrypt($data['password']);
            $user->Email = $data['email'];
            $user->Address = $data['address'];
            $user->Birthdate = $data['birthdate'];
            $user->Gender = $data['gender'];
            $user->Is_Admin = 0;
            $user->save();

            $this->showAlert("Query Successful", "Successfully logged IN!", "success");
            return redirect()->back();
        }else{
            $this->showAlert("Query Unsuccessful", "Credentials error man!", "error");
            return redirect()->back();
        }
    }

}
