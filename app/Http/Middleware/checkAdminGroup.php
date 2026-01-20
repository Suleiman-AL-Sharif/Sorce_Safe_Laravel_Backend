<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\File;
use App\Models\Group;
use App\Models\GroupUser;

class checkAdminGroup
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
        $group_id = $request->route('group_id'); // أو استخدم أي طريقة أخرى للحصول على المعرف

        // تحقق من وجود الملف وما إذا كان محجوزًا
        $file = GroupUser::where([
            'group_id' =>  $group_id,
            'user_id'=>auth()->user()->id
        ])->first();

        if($file->permission=='Admin'){

            return $next($request);

        }

        return response()->json(['message'=>"unAuthenticated"]);



    }
}
