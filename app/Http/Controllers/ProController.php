<?php

namespace App\Http\Controllers;

use App\Models\Coding;
use App\Models\product;
use App\Models\cart;
use Illuminate\Http\Request;

class ProController extends Controller
{
    function loginPost(Request $request){
    if($request->email == "admin@gmail.com" && $request->password == "123456"){
        session()->put('user', $request->email);
        return redirect()->route('index');
        if(!session()->has('user')){
            return redirect()->route('login');
        }
    }else{
        return back()->with('error', 'Invalid Data');
    }
   }
   function index(){
    $allproduct = product::all();
     return view('index' , compact('allproduct'));
   }
   function shop(){
    $allproduct = product::all();
     return view('shop', compact('allproduct'));
   }
   function single($id){
     $product = product::all();
     $productid = product::find($id);
     return view('single' , compact('productid' , 'product'));
   }
   function addToCart($id){
    $product = product::find($id);

    $cart = session()->get('cart', []);

    if(isset($cart[$id])){
        $cart[$id]['quantity']++;
    }else{
        $cart[$id] = [
            "name" => $product->name,
            "price" => $product->price,
            "quantity" => 1
        ];
    }

    session()->put('cart', $cart);

    return redirect()->route('cart');
   }
   function cart(){
    $cart = session()->get('cart', []);
    return view('cart', compact('cart'));
   }
   function remove($id){
    $cart = session()->get('cart');

    if(isset($cart[$id])){
        unset($cart[$id]);
        session()->put('cart', $cart);
    }

    return back();
    }
   function delete($id){
        $cart= cart::find($id);
        $cart->delete();

        return redirect()->route('index');
    }
   function cheackout(){
     return view('cheackout');
   }
   function contact(){
     return view('contact');
   }
   function bestseller(){
     return view('bestseller');
   }
}
