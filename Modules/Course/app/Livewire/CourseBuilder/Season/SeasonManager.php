<?php

namespace Modules\Course\app\Livewire\CourseBuilder\Season;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Traits\Toastable;
use Modules\Course\Models\Season;

class SeasonManager extends Component
{
    use Toastable;

    #[On('move-lesson-up')]
    public function moveSeasonUp($lesson_id)
    {
        $currentSeason = Season::find($lesson_id);
        $previousSeason = Season::where('season_id', $currentSeason->season_id)
            ->where('position', '<', $currentSeason->position)
            ->orderBy('position', 'desc')
            ->first();
        if ($previousSeason) {
            $currentPos = $currentSeason->position;
            $prevPos = $previousSeason->position;
            $currentSeason->update(['position' => $prevPos]);
            $previousSeason->update(['position' => $currentPos]);
        }
    }
    #[On('move-lesson-down')]
    public function moveSeasonDown($lesson_id)
    {
        $currentSeason = Season::find($lesson_id);
        $nextSeason = Season::where('season_id', $currentSeason->season_id)
            ->where('position', '>', $currentSeason->position)
            ->orderBy('position', 'asc')
            ->first();
        if ($nextSeason) {
            $currentPos = $currentSeason->position;
            $nextPos = $nextSeason->position;
            $currentSeason->update(['position' => $nextPos]);
            $nextSeason->update(['position' => $currentPos]);
        }
    }

    #[On('toggle-season-status')]
    public function toggleSeasonStatus($season_id)
    {
        $season = Season::find($season_id);

        $currentStatus = $season->status;

        $nextStatus = $currentStatus->next();

        $season->status = $nextStatus;
        $season->save();

        $this->toastSuccess('وضعیت درس تغییر کرد');
    }

    #[On('event-delete-season')]
    public function deleteSeason($season_id)
    {
        Season::query()->find($season_id)->delete();
        $this->dispatch('seasons-updated');
        $this->toastSuccess('فصل مورد نظر با موفقیت حذف شد.');
    }

    public function render(): View
    {
        return view('course::livewire.course-builder.season.season-manager');
    }

}
