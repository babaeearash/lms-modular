<?php

namespace Modules\Course\app\Livewire\CourseBuilder\Lesson;

use Livewire\Attributes\On;
use Livewire\Component;
use App\Traits\Toastable;
use Modules\Course\Models\Lesson;

class LessonManager extends Component
{
    use Toastable;

    #[On('move-lesson-up')]
    public function moveLessonUp($lesson_id)
    {
        $currentLesson = Lesson::find($lesson_id);
        $previousLesson = Lesson::where('season_id', $currentLesson->season_id)
            ->where('position', '<', $currentLesson->position)
            ->orderBy('position', 'desc')
            ->first();
        if ($previousLesson) {
            $currentPos = $currentLesson->position;
            $prevPos = $previousLesson->position;
            $currentLesson->update(['position' => $prevPos]);
            $previousLesson->update(['position' => $currentPos]);
        }
    }
    #[On('move-lesson-down')]
    public function moveLessonDown($lesson_id)
    {
        $currentLesson = Lesson::find($lesson_id);
        $nextLesson = Lesson::where('season_id', $currentLesson->season_id)
            ->where('position', '>', $currentLesson->position)
            ->orderBy('position', 'asc')
            ->first();
        if ($nextLesson) {
            $currentPos = $currentLesson->position;
            $nextPos = $nextLesson->position;
            $currentLesson->update(['position' => $nextPos]);
            $nextLesson->update(['position' => $currentPos]);
        }
    }

    #[On('toggle-lesson-status')]
    public function toggleLessonStatus($lesson_id)
    {
        $lesson = Lesson::find($lesson_id);

        $currentStatus = $lesson->status;

        $nextStatus = $currentStatus->next();

        $lesson->status = $nextStatus;
        $lesson->save();

        $this->toastSuccess('وضعیت درس تغییر کرد');
    }

    #[On('delete-lesson')]
    public function deleteLesson($lesson_id)
    {
        Lesson::query()->findOrFail($lesson_id)->delete();
        $this->toastSuccess('درس با موفقیت حذف شد');
        $this->dispatch('lessons-updated');
    }

    public function render()
    {
        return view('course::livewire.course-builder.lesson.lesson-manager');
    }
}
