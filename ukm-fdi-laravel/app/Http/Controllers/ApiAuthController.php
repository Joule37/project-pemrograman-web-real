<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class ApiAuthController extends Controller
{
    public function login(Request $request) {
        $data=$request->validate(['email'=>'required|email','password'=>'required|string']);
        $user=User::where('email',$data['email'])->first();
        if(!$user || !Hash::check($data['password'],$user->password)) return response()->json(['message'=>'Email atau password salah.'],401);
        $header=rtrim(strtr(base64_encode(json_encode(['alg'=>'HS256','typ'=>'JWT'])),'+/','-_'),'=');
        $payload=['sub'=>$user->id,'iat'=>time(),'exp'=>time()+3600];
        $encoded=rtrim(strtr(base64_encode(json_encode($payload)),'+/','-_'),'=');
        $signingInput=$header.'.'.$encoded;
        $sig=rtrim(strtr(base64_encode(hash_hmac('sha256',$signingInput,env('JWT_SECRET',config('app.key')),true)),'+/','-_'),'=');
        return response()->json(['access_token'=>$signingInput.'.'.$sig,'token_type'=>'Bearer','expires_in'=>3600,'user'=>['id'=>$user->id,'name'=>$user->name,'email'=>$user->email]]);
    }
}
