<?php

namespace Modules\Course\app\Livewire\CourseBuilder\Lesson;

use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Traits\Toastable;
use Modules\Course\Jobs\ConvertToHlsJob;
use Modules\Course\Models\Lesson;

class EditLesson extends Component
{
    use Toastable, WithFileUploads;

    public $title;
    public $status;
    public $isFree = false;
    public $description;
    public $video;
    public $newVideo;
    public $videoHls;
    public $videoUrl;
    public $selectedLesson;
    public $existingVideoUrl;

    #[On('edit-lesson-event')]
    public function editLesson($lesson_id)
    {
        $lesson = Lesson::query()->find($lesson_id);
        $this->selectedLesson = Lesson::query()->find($lesson_id);
        $this->title = $lesson->title;
        $this->description = $lesson->description;
        $this->isFree = $lesson->is_free;
        $this->status = $lesson->status;
        $this->video = $lesson->video;

    }

    public function submitEditLesson()
    {

        $videoPath = '';
        if ($this->newVideo and $this->videoUrl) {
            $this->toastError('فیلد فایل و لینک نمی‌توانند همزمان مقدار داشته باشند.');
            $this->reset('newVideo', 'videoUrl');
            return false;
        }
        else if ($this->newVideo) {
            $videoPath = $this->newVideo->store(
                'course/' . $this->selectedLesson->season->course->id . '/S-' . $this->selectedLesson->season->id . '/L-' . $this->selectedLesson->id,
                'private'
            );
        } else if ($this->videoUrl) {
            $videoPath = $this->videoUrl;
        }
        $this->selectedLesson->update([
            'title' => $this->title,
            'slug' => Str::slug($this->title),
            'status' => $this->status,
            'is_free' => $this->isFree,
            'description' => $this->description,
            'video' => $videoPath ? $videoPath : $this->video,
        ]);
        if($this->newVideo){
            ConvertToHlsJob::dispatch($this->selectedLesson, $videoPath, $this->selectedLesson->season->course->id, $this->selectedLesson->season->id);
            $this->toastSuccess('درس با موفقیت ویرایش شد و ویدئو جلسه در حال پردازش است...');
        }
//        $this->toastSuccess('درس با موفقیت ویرایش شد');
        $this->dispatch('lessons-updated');
    }

    #[Computed]
    public function checkIfVideoIsUploaded()
    {
        if ($this->selectedLesson)
            return (bool)$this->selectedLesson->video;
        return false;
    }

    #[Computed]
    public function typeOfUploadedVideo()
    {
        if (!$this->checkIfVideoIsUploaded()) {
            return;
        }
        return str_contains($this->existingVideoUrl, 'http') ? 'link' : 'upload';
    }


    public function render()
    {
        return view('course::livewire.course-builder.lesson.edit-lesson');
    }
}
