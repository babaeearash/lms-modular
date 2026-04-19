@php
    use Modules\Course\app\Enums\CourseStatusEnum;
    use Modules\Course\app\Enums\LessonStatusEnum;
@endphp


<div class="grid grid-cols-1 gap-6 pt-5"
     x-data="{ showAddSeason: false, showAddLesson: false, showEditLesson: false }">
<livewire:Course::CourseBuilder.Lesson.CreateLesson :course_id="$course->id" />
    @livewire('Course::CourseBuilder.Lesson.EditLesson')
    @livewire('Course::CourseBuilder.Lesson.LessonManager')
<livewire:Course::CourseBuilder.Season.CreateSeason :course_id="$course->id"/>
    <livewire:Course::CourseBuilder.Season.SeasonManager/>

    {{-- محتوای اصلی صفحه --}}
    <div class="panel">
        <div class="flex items-center justify-between mb-5">
            <h5 class="text-lg font-semibold dark:text-white-light">جزئیات دوره {{$course->title}}</h5>
        </div>

        <div class="flex items-center justify-end mb-5">
            <!-- باز کردن مودال افزودن فصل -->
            <button @click="showAddSeason = true" type="button"
                    class="btn btn-outline-primary flex justify-between gap-1 pr-4">
                افزودن فصل
            </button>
        </div>

        <!-- مدیریت آکاردئون‌ها با Alpine -->
        <div  class="mb-5 flex flex-col gap-2" x-data="{ activeSeason: null }">

            @foreach($this->getSeasons as $season)
                    <!-- استفاده از wire:key برای هر فصل (بسیار مهم در لایووایر) -->
                <div wire:key="season-{{ $season->id }}" class="rounded border border-[#d3d3d3] dark:border-[#1b2e4b]">

                    <!-- دکمه آکاردئون -->
                    <button type="button" class="flex w-full items-center p-4 text-white-dark dark:bg-[#1b2e4b]"
                            :class="{'!text-primary' : activeSeason === {{ $season->id }}}"
                            @click="activeSeason === {{ $season->id }} ? activeSeason = null : activeSeason = {{ $season->id }}">
                        {{$season->title}}
                        <div class="ltr:ml-auto rtl:mr-auto"
                             :class="{'rotate-180' : activeSeason === {{ $season->id }}}">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                 class="w-4 h-4 transition-transform duration-300">
                                <path d="M19 9L12 15L5 9" stroke="currentColor" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </button>

                    <!-- محتوای آکاردئون (دروس) -->
                    <div wire:ignore.self x-cloak x-show="activeSeason === {{ $season->id }}" x-collapse>
                        <div
                            class="space-y-2 border-t border-[#d3d3d3] p-4 text-[13px] text-white-dark dark:border-[#1b2e4b]">

                            <div class="mb-4">
                                @foreach($this->getLessons[$season->id] ?? [] as $lesson)
                                    <!-- استفاده از wire:key برای هر درس -->
                                    <div wire:key="lesson-{{ $lesson->id }}"
                                         class="flex mb-4 p-3 rounded-xl border divide-gray-500 shadow-sm">
                                        <div class="flex-1 flex justify-start items-center gap-1">
                                            @if($lesson->is_free)
                                                <span class="grid text-base rounded-md p-2 place-content-center bg-success-light text-success dark:bg-success dark:text-success-light">
                                                رایگان
                                                </span>
                                            @endif
                                                @if($lesson->status)
                                                    <a wire:click="$dispatch('toggle-lesson-status', {lesson_id : {{$lesson->id}} })" class="btn btn-outline-info cursor-pointer">
                                                {{$lesson->status}}
                                                </a>
                                                @endif
                                            <div class="px-3 text-base">
                                                {{$lesson->title}}
                                            </div>
                                        </div>
                                        <div class="w-fit flex flex-row items-center justify-center gap-2">
                                            <ul class="w-fit flex flex-row items-center justify-center gap-2">
                                                <li>
                                                    <!-- لایووایر دیتا را می‌گیرد، Alpine مودال را باز می‌کند -->
                                                    <button wire:click="$dispatch('edit-lesson-event',{lesson_id : {{$lesson->id}} })"
                                                            @click="showEditLesson = true"
                                                            type="button" class="btn btn-primary p-2 font-thin">
                                                        ویرایش
                                                    </button>
                                                </li>
                                                <li>
                                                    <!-- متد حذف به همراه کانفیرم لایووایر ۳ -->
                                                    <button type="button" class="btn btn-danger p-2"
                                                            wire:click="$dispatch('delete-lesson', {lesson_id: {{$lesson->id}} })"
                                                            wire:confirm="آیا از حذف این درس اطمینان دارید؟">
                                                        حذف
                                                    </button>
                                                </li>
                                            </ul>
                                            <ul class="w-fit flex flex-col items-center justify-center gap-2 px-2 ml-2 border-gray-300">
                                                <li>
                                                    <button type="button" wire:click="$dispatch('move-lesson-up',{lesson_id : {{$lesson->id}} })">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                             class="w-5 h-5 text-black hover:text-primary-focus">
                                                            <path d="M19 15L12 8L5 15" stroke="currentColor"
                                                                  stroke-width="1.5" stroke-linecap="round"
                                                                  stroke-linejoin="round"/>
                                                        </svg>
                                                    </button>
                                                </li>
                                                <li>
                                                    <button type="button" wire:click="$dispatch('move-lesson-down',{lesson_id : {{$lesson->id}} })">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                             class="w-5 h-5 text-black hover:text-primary-focus">
                                                            <path d="M19 9L12 16L5 9" stroke="currentColor"
                                                                  stroke-width="1.5" stroke-linecap="round"
                                                                  stroke-linejoin="round"/>
                                                        </svg>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>

                                    </div>
                                @endforeach
                            </div>

                            <!-- دکمه افزودن درس در انتهای هر فصل -->
                            <div class="flex items-center justify-between mt-4">
                                <button class="btn btn-outline-primary" @click="showAddLesson = true" wire:click="$dispatch('openAddLesson', { season_id: {{ $season->id }} })">
                                    افزودن درس به این فصل
                                </button>
                                <button wire:click="$dispatch('event-delete-season',{season_id:{{$season->id}}})"
                                wire:confirm="آیا از حذف فصل {{$season->title}} مطمعن هستید؟">
                                    حذف این فصل
                                </button>
                            </div>

                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </div>
</div>

@assets

<script>
    document.addEventListener("alpine:init", () => {
        Alpine.plugin(collapse);
    });
</script>
@endassets
