<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureNotCustomer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // التحقق مما إذا كان العميل مسجل دخولاً عبر الـ guard الخاص بالعملاء
        if (Auth::guard('customer')->check()) {
            // إذا كان عميلاً، نمنعه من الوصول للوحة التحكم ونوجهه للمتجر
            if ($request->expectsJson()) {
                return response()->json(['message' => 'ليس لديك صلاحية دخول لوحة التحكم.'], 403);
            }
            return redirect('/')->with('error', 'ليس لديك صلاحية دخول لوحة التحكم.');
        }

        // إذا لم يكن عميلاً (أو كان أدمن)، أكمل الطلب بشكل طبيعي
        return $next($request);
    }
}