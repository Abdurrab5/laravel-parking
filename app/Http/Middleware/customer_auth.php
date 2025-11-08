<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class customer_auth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
         if($request->session()->has('Customer_LOGIN')){
            
        }else{
            $request->session()->flash('error','Access Denied');
            return redirect('Customer');
        }
        return $next($request);
    }
}
