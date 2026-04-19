<?php

namespace Modules\Course\app\Livewire;

use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\Category\Models\Category;
use App\Traits\Toastable;
use Modules\Course\Models\Course;

class CreateCourse extends Component
{
    use WithFileUploads, Toastable;

    #[Validate('required|unique:courses,title|min:3|max:255')]
    public $title;
    #[Validate('max:255')]
    public $description;
    public $price;
    public $category;
    #[Validate('nullable|mimetypes:video/mp4,video/mpeg|max:51200')]
    public $video;
    #[Validate('nullable|image|mimes:png,jpg,jpeg,webp|max:8096')]
    public $image;
    public $status;

    public function store()
    {
        $this->validate();
        $course = Course::query()->create([
            'user_id' => auth()->id(),
            'title' => $this->title,
            'slug' => str::slug($this->title),
            'status' => $this->status,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category,
        ]);

        $imagePath = '';
        $videoPath = '';
        if ($this->image) {
            $imagePath = $this->image->store('course/C-' . $course->id, 'public');
        }
        if ($this->video) {
            $videoPath = $this->video->store('course/' . $course->id, 'public');
        }

        $course->update([
            'image' => $imagePath ? $imagePath : null,
            'video' => $videoPath ? $videoPath : null,
        ]);
        $this->toastSuccess('دوره جدید با موفقیت افزوده شد');

    }

    #[Layout('panel::layouts.master'), Title('ایجاد دوره')]
    public function render()
    {
        $categories = Category::query()->get()->pluck('id', 'name');
        return view('course::livewire.create-course', compact('categories'));
    }
}
