@php use Modules\Course\app\Enums\CourseStatusEnum; @endphp
<div class="grid grid-cols-1 gap-6 pt-5">
    <div class="panel">
        <div class="flex items-center justify-between mb-5">
            <h5 class="text-lg font-semibold dark:text-white-light">ایجاد دوره جدید</h5>
        </div>
        <div class="mb-5">
            <form wire:submit="store" class="space-y-5">
                <div>
                    <label for="courseName">نام دوره</label>
                    <input id="courseName" type="text" wire:model.live="title" placeholder="نام دوره را وارد کنید..."
                           class="form-input">
                </div>
                <div>
                    <label for="courseDescription">توضیحات</label>
                    <input id="courseDescription" type="text" wire:model.live="description" placeholder="توضیحات دوره..."
                           class="form-input">
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <!-- بخش آپلود تصویر با Alpine.js -->
                    <div
                        x-data="{ isUploading: false, progress: 0 }"
                        x-on:livewire-upload-start="isUploading = true"
                        x-on:livewire-upload-finish="isUploading = false"
                        x-on:livewire-upload-error="isUploading = false"
                        x-on:livewire-upload-progress="progress = $event.detail.progress"
                    >
                        @if ($image)
                            <img class="h-16 w-16 rounded-md" src="{{ $image->temporaryUrl() }}">
                        @endif
                        <label for="courseImage">تصویر دوره (کاور)</label>
                        <input type="file" id="courseImage" wire:model.live="image" accept="image/*"
                               class="form-input file:py-2 file:px-4 file:border-0 file:font-semibold p-0 file:bg-primary/90 ltr:file:mr-5 rtl:file:ml-5 file:text-white file:hover:bg-primary"/>

                        <!-- Progress Bar -->
                        <div x-show="isUploading" class="w-full h-4 mt-2 bg-gray-200 rounded-full dark:bg-gray-700">
                            <div
                                class="h-4 bg-blue-600 rounded-full text-xs text-white text-center flex items-center justify-center transition-all duration-300"
                                x-bind:style="`width: ${progress}%`" x-text="`${progress}%`"></div>
                        </div>
                        @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <!-- بخش آپلود ویدیو با Alpine.js -->
                    <div
                        x-data="{ isUploading: false, progress: 0 }"
                        x-on:livewire-upload-start="isUploading = true"
                        x-on:livewire-upload-finish="isUploading = false"
                        x-on:livewire-upload-error="isUploading = false"
                        x-on:livewire-upload-progress="progress = $event.detail.progress"
                    >
                        <label for="courseVideo">ویدیوی معرفی دوره</label>
                        <input type="file" id="courseVideo" wire:model.live="video" accept="video/*"
                               class="form-input file:py-2 file:px-4 file:border-0 file:font-semibold p-0 file:bg-primary/90 ltr:file:mr-5 rtl:file:ml-5 file:text-white file:hover:bg-primary"/>

                        <!-- Progress Bar -->
                        <div x-show="isUploading" class="w-full h-4 mt-2 bg-gray-200 rounded-full dark:bg-gray-700">
                            <div
                                class="h-4 bg-green-600 rounded-full text-xs text-white text-center flex items-center justify-center transition-all duration-300"
                                x-bind:style="`width: ${progress}%`" x-text="`${progress}%`"></div>
                        </div>
                        @error('video') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="coursePrice">قیمت</label>
                        <input id="coursePrice" type="number" wire:model.live="price" placeholder="قیمت به تومان"
                               class="form-input">
                    </div>
                    <div wire:ignore>
                        <label for="courseStatus">وضعیت</label>
                        <select id="status-select" wire:model.live="status">
                            @foreach(CourseStatusEnum::cases() as $status)
                                <option value="{{$status->value}}">{{$status->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div wire:ignore>
                        <label for="courseCategory">دسته بندی</label>
                        <select id="category-select" wire:model.live="category">
                            @foreach($categories as $key=>$value)
                                <option value="{{$value}}">{{$key}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary !mt-6">ثبت دوره</button>
            </form>
        </div>
    </div>
</div>

@assets
<script>
    document.addEventListener("DOMContentLoaded", function (e) {
        var els = document.querySelectorAll(".selectize");
        els.forEach(function (select) {
            NiceSelect.bind(select);
        });
    });

    document.addEventListener("DOMContentLoaded", function (e) {
        var options = {searchable: true};
        NiceSelect.bind(document.getElementById("category-select"), options);
        NiceSelect.bind(document.getElementById("status-select"), options);
    });
</script>
@endassets
