<div class="fixed inset-0 bg-[black]/60 z-[999] hidden overflow-y-auto"
     :class="showEditLesson && '!block'" x-cloak>
    <div class="flex items-start justify-center min-h-screen px-4" @click.self="showEditLesson = false">
        <div x-show="showEditLesson" x-transition x-transition.duration.300
             class="panel border-0 p-0 rounded-lg overflow-hidden w-full max-w-xl my-8">
            <div class="flex bg-[#fbfbfb] dark:bg-[#121c2c] items-center justify-between px-5 py-3">
                <h5 class="font-bold text-lg">ویرایش درس</h5>
                <button type="button" class="text-white-dark hover:text-dark" @click="showEditLesson = false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                         stroke-linejoin="round" class="w-6 h-6">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="p-5">
                <!-- در کلاس لایووایر متد updateLesson را برای ذخیره تغییرات بنویس -->
                <form wire:submit="submitEditLesson" @submit="showEditLesson = false">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-1 mb-4">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-1 mb-4">
                            <div>
                                <x-input::simple-input label="نام درس" id="lesson-title" wire:model="title"
                                                       placeholder="نام درس را وارد کنید"/>
                            </div>
                        </div>
                        @if($video)
                            <div>
                                <span>
                                محتوای ویدیوئی برای این درس به صورت {{$this->typeOfUploadedVideo}} ذخیره شده است.
                                </span>
                                <video src="{{url($video)}}" class="w-full rounded py-4" controls></video>
                                <span class=" text-base font-bold">جایگزینی ویدیو</span>
                            </div>
                        @endif

                        <div x-data="{ mode: 'upload' }" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <!-- انتخاب نوع ورودی -->
                            <div class="col-span-2 flex gap-6 my-2">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" x-model="mode" value="upload">
                                    <span>آپلود ویدئو</span>
                                </label>

                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" x-model="mode" value="link">
                                    <span>قرار دادن لینک ویدئو</span>
                                </label>
                            </div>
                            <div x-show="mode === 'upload'">
                                <x-input::video-input
                                    wire:model.live="newVideo"
                                    id="courseVideo"
                                    mode="upload"
                                />
                            </div>
                            <div x-show="mode === 'link'">
                                <x-input::simple-input
                                    mode="link"
                                    wire:model="videoUrl"
                                    placeholder="لینک ویدئو را وارد کنید"
                                />
                            </div>

                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-1">
                            <div>
                                <x-input::text-area-input rows="1" id="first" wire:model="description" placeholder="s"
                                                          label="text"/>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="flex flex-col">
                                <x-input::switch-input wire:model="isFree" label="رایگان" id="isFreeSwitch"/>
                            </div>

                        </div>
                    </div>
                    <button type="submit" class="mt-6 btn btn-primary">ذخیره تغییرات</button>
                </form>
            </div>
        </div>
    </div>
</div>
