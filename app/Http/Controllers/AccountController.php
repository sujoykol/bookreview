<?php
/* Author :: Sujoy Garai */
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\user;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\File;


class AccountController extends Controller
{
    public function register(){
        return view('account.register');
    }
    public function login(){
        return view('account.login');
    }
    public function authentication(Request $request){

        $validator = Validator::make($request->all(),[
            'email' =>"required|email",
            "password" =>"required"
         ]);
         if($validator->fails()){
            return redirect()->route('account.login')->withInput()->withErrors($validator);
        }

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];
          //dd($credentials);
          if (Auth::attempt($credentials)) {
            return redirect()->route('account.profile');
        }
        else {
            return redirect()->route('account.login')->with("error" ,"Login  is invalid");
        }
    }

    public function profile()
    {
        $user = User::find(Auth::user()->id);
        return view('account.profile', ['users'=>$user]);
    }

    public function updateuserprofile(Request $request)
    {
        $rules=[
            'name'=>"required|min:3",
            'email' =>'required|email|unique:users,email,'.Auth::user()->id.',id'
        ];

      /*  if(!empty($request->image)){
            $rules['image'] = 'image|mimes:jpg,png,jpeg,gif,svg';
        }*/

        $validator = Validator::make($request->all(),$rules);

        if($validator->fails()){
            return redirect()->route('account.profile')->withInput()->withErrors($validator);
        }
        $user = User::find(Auth::user()->id);
        $user->name=$request->name;
        $user->email=$request->email;
        $user->save();
        if(!empty($request->file('image'))){

        File::delete(public_path("uploads/profile/".Auth::user()->image));
        File::delete(public_path("uploads/profile/thumb/".Auth::user()->image));
        $image = $request->file('image');
        $ext = $image->getClientOriginalExtension();
        $imagename= time().'.'.$ext;
        $image->move(public_path("uploads/profile"),$imagename);
        $user->image=$imagename;
        $user->save();
        $manager = new ImageManager(Driver::class);
        $img = $manager->read(public_path("uploads/profile/".$imagename));
        $img->cover(150, 150);
        $img->save(public_path("uploads/profile/thumb/".$imagename));
        }
        return redirect()->route('account.profile')->with("success","Profile is updated");
    }

    public function changepassword ()
    {
        return view('account.changepassword');
    }
    public function postchangepassword(Request $request){
         $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'password' => 'required|min:5',
            'password_confirm' => 'required|same:password'
        ]);
        if($validator->fails()){
            return redirect()->route('account.changepassword')->withInput()->withErrors($validator);
        }

        if (Hash::check($request->old_password, Auth::user()->password) == false) {
            return redirect()->route('account.changepassword')->with("error","Old password is wrong");

        }
        $user = new User();
        $finduser = User::find(Auth::user()->id);
        $finduser->password=$request->password;
        $finduser->save();
        return redirect()->route('account.changepassword')->with("success","Password is changed");
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('account.login');
    }


    public function process(Request $request){
        $validator = Validator::make($request->all(),[
           'name'=>"required|min:3",
           'email' =>"required|email|unique:users,email",
           "password" =>"required|confirmed|min:5",
           "password_confirmation" =>"required"
        ]);

        if($validator->fails()){
            return redirect()->route('account.register')->withInput()->withErrors($validator);
        }
         $user = new User();
         $user->name=$request->name;
         $user->email=$request->email;
         $user->password=Hash::make($request->password);
         $user->save();
         return redirect()->route('account.login')->with("success" ,"Registation is done");
    }
    public function userlist()
    {
        $users = User::select('*')->where("role", 'user')->paginate(5);
        return view('user.list',["users"=>$users]);
    }
}
