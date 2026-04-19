<?php

namespace Modules\Course\app\Livewire\CourseBuilder\Season;

use Illuminate\Support\Str;
use Livewire\Component;
use App\Traits\Toastable;
use Modules\Course\Models\Course;
use Modules\Course\Models\Season;

class CreateSeason extends Component
{
    use Toastable;
    public $course;
    public $title;

    public function addSeason()
    {
        Season::query()->create([
            'user_id' => auth()->user()->id,
            'course_id' => $this->course->id,
            'title' => $this->title,
            'slug' => Str::slug($this->title),
        ]);
        $this->toastSuccess('فصل جدید با موفقیت اضافه شد');
        $this->dispatch('seasons-updated');
    }

    public function mount($course_id): void
    {
        $this->course = Course::query()->find($course_id);
    }

    public function render()
    {
        return view('course::livewire.course-builder.season.create-season');
    }
}
