<?php

namespace Modules\Course\app\Livewire;

use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Category\Models\Category;
use App\Traits\Toastable;
use Modules\Course\Models\Course;

class CoursesList extends Component
{
    use WithPagination, Toastable;

    #[Validate('required|unique:categories,name')]
    public $name;

    public $parent_id;
    public $selectedCategory;
    public $editMode = false;

    #[Url(except: '')]
    public $search = '', $trashSearch = '';

    private $model = Course::class;
    private $modelName = 'دوره';


    #[On('event-delete-item')]
    public function softDelete($item_id): void
    {
        $this->model::query()->findOrFail($item_id)->delete();
        $this->toastSuccess($this->modelName . ' با موفقیت حذف شد.');

    }

    public function restoreFromTrash($item_id): void
    {
        $this->model::query()->onlyTrashed()->findOrFail($item_id)->restore();
        $this->toastSuccess($this->modelName . ' با موفقیت بازگردانی شد.');
    }

    public function hardDelete($item_id): void
    {
        $this->model::query()->onlyTrashed()->findOrFail($item_id)->forceDelete();
        $this->toastSuccess($this->modelName . ' با موفقیت حذف شد.');
    }

    #[Computed]
    public function trashes()
    {
        return $this->model::onlyTrashed()
            ->where('title', 'like', '%' . $this->trashSearch . '%')
            ->paginate(5, ['*'], 'TrashPage');
    }


    #[Layout('panel::layouts.master'), Title('دوره ها')]
    public function render()
    {
        $items = $this->model::query()
            ->where('title', 'like', '%' . $this->search . '%')
            ->paginate(10, ['*'], 'Page');
        return view('course::livewire.courses-list',compact('items'));
    }
}
