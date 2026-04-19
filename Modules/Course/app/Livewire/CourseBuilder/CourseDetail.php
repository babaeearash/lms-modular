<?php

namespace Modules\Course\app\Livewire\CourseBuilder;

use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Traits\Toastable;
use Modules\Course\Models\Course;
use Modules\Course\Models\Lesson;
use Modules\Course\Models\Season;

class CourseDetail extends Component
{
    use Toastable, WithFileUploads;

    public Course $course;

    #[Computed, On('seasons-updated')]
    public function getSeasons()
    {
        return $this->course
            ->seasons;
    }
    #[Computed, On('lessons-updated')]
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

    #[Layout('panel::layouts.master'), Title('جزئیات دوره')]
    public function render()
    {
        return view('course::livewire.course-builder.course-detail');
    }
}
