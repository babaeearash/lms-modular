<?php

namespace Modules\Course\Jobs;

use App\Traits\Toastable;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\Course\app\Enums\LessonStatusEnum;
use Modules\Course\Models\Lesson;
use Modules\Course\Services\HlsService;
use Throwable;

class ConvertToHlsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels,Toastable;

    /**
     * Create a new job instance.
     */

    // بهینه‌سازی ۲: اجازه می‌دهیم این Job تا 1 ساعت (3600 ثانیه) طول بکشد
    public $timeout = 3600;

    // اگر Job به دلیل خطا متوقف شد، تا 3 بار تلاش مجدد کند
    public $tries = 3;
    public $backoff = [60,360,3600];

    public function __construct(
        public Lesson $lesson,
        public string $videoPath,
        public int $courseId,
        public int $seasonId
    ) {
        $this->onQueue('convert-to-hls');
    }

    // it even limits the workers. on a real sceneries where we have couples of workers for a job we can limit them by middleware.
    public function middleware(): array
    {
        return [new WithoutOverlapping('video-processing')];
    }

    public function handle(): void
    {
        // لاگ ۱: ثبت شروع کار
        Log::channel('single')->info("HLS Job Started: آغاز تبدیل ویدیو برای درس آیدی {$this->lesson->id}. مسیر فایل: {$this->videoPath}");

        $hlsOutputFolder = 'course/' . $this->courseId . '/S-' . $this->seasonId . '/L-' . $this->lesson->id . '/hls';

        // لاگ ۲: قبل از درگیر شدن FFmpeg
        Log::channel('single')->info("HLS Job Processing: در حال ارسال به HlsService...");

        $hlsService = new HlsService();
        $hlsPath = $hlsService->convert($this->videoPath, $hlsOutputFolder);

        // لاگ ۳: در صورت موفقیت FFmpeg
        Log::channel('single')->info("HLS Job Converted: تبدیل با موفقیت انجام شد. مسیر خروجی: {$hlsPath}");

        $this->lesson->update([
            'video_hls' => $hlsPath,
            'status' => LessonStatusEnum::Published->value
        ]);

        Storage::disk('private')->delete($this->videoPath);

        // لاگ ۴: پایان موفقیت‌آمیز
        Log::channel('single')->info("HLS Job Completed: فایل خام حذف شد و دیتابیس آپدیت گردید.");
    }

    // مدیریت خطا در صورت شکست خوردن کامل Job
    public function failed(Throwable $exception): void
    {
        Log::channel('single')->error("HLS Job FAILED for Lesson {$this->lesson->id}!");
        Log::channel('single')->error("Reason: " . $exception->getMessage());
        Log::channel('single')->error("File: " . $exception->getFile() . " at Line: " . $exception->getLine());

        $this->lesson->update(['status' => LessonStatusEnum::Draft->value]);
    }
}
