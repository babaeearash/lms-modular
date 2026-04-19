<?php

namespace Modules\Course\app\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Modules\Course\Models\Lesson;

class LessonStreamController
{
    public function stream(Lesson $lesson, $file)
    {
        $user = auth()->user();

        // 2) مسیر کامل فایل مورد درخواست
        $path = "course/{$lesson->season->course->id}/S-{$lesson->season->id}/L-{$lesson->id}/hls/{$file}";

        if (!Storage::disk('private')->exists($path)) {
            abort(404, 'File not found');
        }

        // 3) تعیین نوع محتوا
        $ext = pathinfo($file, PATHINFO_EXTENSION);

        $mime = match ($ext) {
            'm3u8' => 'application/vnd.apple.mpegurl',
            'ts'   => 'video/MP2T',
            default => 'application/octet-stream',
        };

        // 4) برگرداندن فایل از private storage
        return response(
            Storage::disk('private')->get($path),
            200,
            ['Content-Type' => $mime]
        );
    }
}
