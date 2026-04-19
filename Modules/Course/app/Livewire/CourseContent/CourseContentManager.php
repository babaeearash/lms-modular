<?php

namespace Modules\Course\app\Livewire\CourseContent;

use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Course\Models\Course;
use Modules\Course\Models\Lesson;

class CourseContentManager extends Component
{
    public Course $course;
    public Lesson $activeLesson;


    #[Computed]
    public function getSeasons()
    {
        return $this->course
            ->seasons;
    }
    #[Computed]
    public function getLessons()
    {
        // مرحله ۱: استخراج ID تمام فصل‌های این دوره
        $seasonIds = $this->getSeasons->pluck('id');

        // مرحله ۲: فقط درس‌های مربوط به فصل‌های همین دوره
        return Lesson::query()
            ->whereIn('season_id', $seasonIds)
            ->orderBy('position')
            ->get()
            ->groupBy('season_id');
    }

    public function selectLesson(int $lesson_id)
    {
        $this->activeLesson = Lesson::query()->find($lesson_id);
        $this->dispatch('lesson-changed', id: $lesson_id);

        // ساخت لینک روت برای فایل master.m3u8
        $hlsUrl = route('lessons.hls', [
            'lesson' => $this->activeLesson->id,
            'file'   => 'master.m3u8'
        ]);

        // ارسال یک رویداد به جاوااسکریپت برای شروع پخش
        $this->dispatch('play-lesson-video', url: $hlsUrl);

    }



    #[Layout('panel::layouts.master'), Title('')]
    public function render()
    {
        return view('course::livewire.course-content.course-content-manager');
    }
}
