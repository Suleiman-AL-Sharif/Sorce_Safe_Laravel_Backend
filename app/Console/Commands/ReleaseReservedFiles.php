<?php

namespace App\Console\Commands;


use App\Models\File; // تأكد من استيراد النموذج المناسب
use Carbon\Carbon;
use Illuminate\Console\Command;

class ReleaseReservedFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'files:release-reserved';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Release reserved files that have exceeded the time limit';
    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        // تحديد المدة الزمنية (مثلاً: 1 ساعة)
        $timeLimit = Carbon::now()->subMinutes(2);

        // البحث عن الملفات المحجوزة والتي تجاوزت المدة المحددة
        $files = File::where('reserve', true)
            ->where('reserved_at', '<', $timeLimit)
            ->get();

        foreach ($files as $file) {
            // تحرير الملف
            $file->reserve = false;
            $file->reserved_at = null; // يمكنك أيضًا إعادة تعيين وقت الحجز إذا لزم الأمر
            $file->user_id = null;
            $file->save();
        }

        $this->info('Released reserved files successfully.');

    }
}
