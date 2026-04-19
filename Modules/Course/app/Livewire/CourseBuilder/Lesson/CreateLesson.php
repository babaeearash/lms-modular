<?php

namespace Modules\Course\app\Livewire\CourseBuilder\Lesson;

use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\Course\app\Enums\LessonStatusEnum;
use App\Traits\Toastable;
use Modules\Course\Jobs\ConvertToHlsJob;
use Modules\Course\Models\Course;
use Modules\Course\Models\Lesson;
use Modules\Course\Services\HlsService;

class CreateLesson extends Component
{
    use WithFileUploads, Toastable;
    public $title;
    public $status;
    public $isFree = false;
    public $description;
    public $video;
    public $course;
    public $selectedSeason;

    #[On('openAddLesson')]
    public function setSeason($season_id)
    {
        $this->selectedSeason = $season_id;
    }

    public function storeLesson()
    {
        $max_position = Lesson::query()->max('position');
        $lesson = Lesson::query()->create([
            'season_id' => $this->selectedSeason,
            'title' => $this->title,
            'slug' => Str::slug($this->title),
            'position' => $max_position + 1,
            'status' => LessonStatusEnum::Draft->value,
            'is_free' => $this->isFree,
            'description' => $this->description,
        ]);
        $videoPath = null;
        $hlsPath = null;
        if ($this->video) {

            $videoPath = $this->video->store(
                'course/' . $this->course->id . '/S-' . $this->selectedSeason . '/L-' . $lesson->id,
                'private'
            );
        }
        $lesson->update([
            'video' => $videoPath,
        ]);

        ConvertToHlsJob::dispatch($lesson, $videoPath, $this->course->id, $this->selectedSeason);
        $this->toastSuccess('جلسه جدید اضافه شد و ویدیو در حال پردازش است...');
        $this->dispatch('lessons-updated');
    }

    public function render()
    {
        return view('course::livewire.course-builder.lesson.create-lesson');
    }

    public function mount($course_id): void
    {
        $this->course = Course::query()->find($course_id);
    }

}
