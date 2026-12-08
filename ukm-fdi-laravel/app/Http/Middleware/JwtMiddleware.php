<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use App\Models\User; use Symfony\Component\HttpFoundation\Response;
class JwtMiddleware
{
 public function handle(Request $request, Closure $next): Response {
  $token=$request->bearerToken(); $parts=$token?explode('.',$token):[];
  if(count($parts)!==3) return response()->json(['message'=>'Unauthorized: token diperlukan.'],401);
  $signingInput=$parts[0].'.'.$parts[1];
  $expected=rtrim(strtr(base64_encode(hash_hmac('sha256',$signingInput,env('JWT_SECRET',config('app.key')),true)),'+/','-_'),'=');
  if(!hash_equals($expected,$parts[2])) return response()->json(['message'=>'Unauthorized: token tidak valid.'],401);
  $payload=json_decode(base64_decode(strtr($parts[1],'-_','+/')),true);
  if(!$payload || !isset($payload['sub'],$payload['exp']) || $payload['exp']<time()) return response()->json(['message'=>'Unauthorized: token kedaluwarsa.'],401);
  $user=User::find($payload['sub']); if(!$user) return response()->json(['message'=>'Unauthorized.'],401);
  $request->attributes->set('jwt_user',$user); return $next($request);
 }
}
