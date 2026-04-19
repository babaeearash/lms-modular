<?php

namespace Modules\Category\app\Livewire;

use Illuminate\Contracts\View\View;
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

class Categories extends Component
{
    use WithPagination, Toastable;

    #[Validate('required|unique:categories,name')]
    public $name;

    public $parent_id;
    public $selectedCategory;
    public $editMode = false;

    #[Url(except: '')]
    public $search = '', $trashSearch = '';

    private $model = Category::class;
    private $modelName = 'دسته بندی';

    public function store(): void
    {
        $this->validate();
        $this->model::query()->create([
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'parent_id' => $this->parent_id ? $this->parent_id : null,
        ]);
        $this->toastSuccess($this->modelName . ' با موفقیت ایجاد شد.');
    }

    public function edit($item_id): void
    {
        $this->editMode = true;
        $this->selectedCategory = $this->model::query()->findOrFail($item_id);
        $this->name = $this->selectedCategory->name;
        $this->parent_id = $this->selectedCategory->parent_id;
    }

    public function submitEdit(): void
    {
        $this->validate(['name'=>'required']);
        $this->model::query()->findOrFail($this->selectedCategory->id)->update([
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'parent_id' => $this->parent_id ? $this->parent_id : null,
        ]);
        $this->toastSuccess($this->modelName . ' با موفقیت ویرایش شد.');
        $this->reset(['name', 'parent_id', 'editMode', 'selectedCategory']);
    }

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
            ->with('parent')
            ->where('name', 'like', '%' . $this->trashSearch . '%')
            ->paginate(5, ['*'], 'TrashPage');
    }


    #[Layout('panel::layouts.master'), Title('دسته بندی ها')]
    public function render(): View
    {
        $items = $this->model::query()
            ->where('name', 'like', '%' . $this->search . '%')
            ->paginate(10, ['*'], 'Page');

        return view('category::livewire.categories', compact('items'));
    }


}
