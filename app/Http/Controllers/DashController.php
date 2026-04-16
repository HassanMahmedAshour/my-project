<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\category;
use App\Models\brand;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class DashController extends Controller
{
    function signin(){
        return view('admin.signin');
    }
    function store(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);
        $user = User::where('email'    , $request->email)
                    ->where('password' , $request->password)
                    ->first();
        if($user){
            Session::put('user_id'   , $user->id);
            Session::put('user_name' , $user->name);

            return redirect('dashboard');
        }
        return back();
    }
    function dashboard(){
        return view('admin.dashboard');
    }
    // function signup(){
    //     return view('admin.signup');
    // }
    function table(){
        $allproducts= product::all();
        $allusers   = User::all();
        return view('admin.table' , compact('allproducts' , 'allusers')) ;
    }
    function create(){
        $allproducts= product::all();
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.create' , compact('allproducts' , 'categories' , 'brands')) ;
    }
    function add(Request $req){
        $req->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|integer',
            'category_id' => 'required|integer',
            'brand_id' => 'required|integer',
            'stock' => 'required|integer',
        ]);
        product::create([
            'name' => $req->name,
            'price' => $req->price,
            'category_id' => $req->category_id,
            'brand_id' => $req->brand_id,
            'stock' => $req->stock,
        ]);

        return redirect()->route('table');

    }
    function edit($id){
        $product = product::find($id);
        $categories= category::all();
        $brands= brand::all();

        return view('admin.edit' , compact('product' , 'categories' , 'brands'));

    }
    function update(Request $request , $id){
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|integer',
            'category_id' => 'required|integer',
            'brand_id' => 'required|integer',
            'stock' => 'required|integer',
        ]);
        $product = product::find($id);

        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'stock' => $request->stock,
        ]);

        return redirect()->route('table');
    }
    function delete($id){
        $product= product::find($id);
        $product->delete();

        return redirect()->route('table');
    }
    function users(){
        $alluser = User::all();
        return view('admin.users', compact('alluser'));
    }
    function createadmin(){
        $allusers= User::all();
        return view('admin.createadmin' , compact('allusers')) ;
    }
    function addadmin(Request $req){
        $req->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
        ]);
        User::create([
            'name' => $req->name,
            'email' => $req->email,
            'password' => Hash::make($req->password)
        ]);

        return redirect()->route('users');

    }
    function editadmin($id){
        $user = User::find($id);
        return view('admin.editadmin' , compact('user'));
    }
    function updateadmin(Request $request , $id){
        $request->validate([
            'name' => 'required',
            'email' => 'required',
        ]);
        $product = User::find($id);

        $product->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('users');
    }
    function deleteadmin($id){
        $user= User::find($id);
        $user->delete();

        return redirect()->route('users');
    }
    function logout(Request $rq){

       Auth::logout();

       $rq->session()->invalidate();

      return redirect('signin');
}
}
