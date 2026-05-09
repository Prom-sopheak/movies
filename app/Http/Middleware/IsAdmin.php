<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response; // ✅ ត្រូវតែមានបន្ទាត់នេះ

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ឆែកមើលថា៖ ១. បាន Login នៅ? ២. តើជា Admin (is_admin=1) ដែរទេ?
        if (auth()->check() && auth()->user()->is_admin == 1) {
            return $next($request); // បើពិតជា Admin អនុញ្ញាតឱ្យទៅមុខ
        }

        // បើមិនមែន Admin ទេ បោះទៅទំព័រដើមវិញ ឬបង្ហាញ Error 403
        return redirect('/')->with('error', 'អ្នកគ្មានសិទ្ធិចូលមើលផ្នែកនេះទេ!');
    }
}