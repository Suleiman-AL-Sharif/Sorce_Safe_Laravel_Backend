<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\File;
use Illuminate\Support\Facades\Auth;

class checkReserve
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
        // افترض أن لديك معرف الملف في الطلب
        $fileId = $request->route('file_id'); // أو استخدم أي طريقة أخرى للحصول على المعرف

        // تحقق من وجود الملف وما إذا كان محجوزًا
        $file = File::find($fileId);
        if (!$file || ($file->reserve == 0)) {
            // إذا لم يكن الملف موجودًا أو لم يكن محجوزًا، يمكنك إعادة توجيه المستخدم أو إظهار رسالة خطأ
            return response()->json(['error' => 'File is not reserved or does not exist.'], 403);
        }

        // تحقق مما إذا كان المستخدم الحالي هو الذي قام بحجز الملف
        if (auth()->user()->id !== $file->user_id) {
            return response()->json(['error' => 'You are not authorized to access this file.'], 403);
        }

        return $next($request);
    }
}
