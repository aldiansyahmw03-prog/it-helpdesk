<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request;
class PanelRole { public function handle(Request $request,Closure $next,string $role){$user=$request->user(); abort_unless($user && $user->is_active && $user->role === 'admin',403); return $next($request);} }
