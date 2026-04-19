<div class="flex flex-col md:flex-row w-full h-screen"  x-data="{ activeSeason: null }" >
    <!-- بخش 1: یک‌چهارم -->
    <div class="w-full md:w-1/4 h-1/4 md:h-full bg-blue-300 p-6">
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
                <div wire:ignore x-cloak x-show="activeSeason === {{ $season->id }}" x-collapse>
                    <div
                        class="space-y-2 border-t border-[#d3d3d3] p-4 text-[13px] text-white-dark dark:border-[#1b2e4b]">

                        <div class="mb-4">
                            @foreach($this->getLessons[$season->id] ?? [] as $lesson)
                                <!-- استفاده از wire:key برای هر درس -->
                                <div wire:key="lesson-{{ $lesson->id }}"
                                     wire:click="selectLesson({{$lesson->id}})"
                                     class="flex mb-4 p-3 rounded-xl border divide-gray-500 shadow-sm cursor-pointer">
                                    <div class="flex-1 flex justify-start items-center gap-1">
                                        <div class="px-3 text-base">
                                            {{$lesson->title}}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        @endforeach
    </div>
    <!-- بخش 2: سه‌چهارم -->
    <div class="w-full md:w-3/4 h-3/4 md:h-full bg-red-300 p-6" >
        <div class="video-player-container mb-6">
            <!-- زمانی که درسی انتخاب نشده این باکس نمایش داده می‌شود -->
            <div id="video-placeholder" class="w-full h-96 bg-gray-800 text-white flex items-center justify-center rounded-xl">
                لطفا یک درس را برای تماشا انتخاب کنید
            </div>

            <!-- تگ ویدیو که در ابتدا مخفی است -->
            <video id="course-video-player" controls class="w-full rounded-xl shadow-lg" style="display: none;"></video>
        </div>
    </div>
</div>

@assets
<script>
    document.addEventListener('livewire:initialized', () => {
        let video = document.getElementById('course-video-player');
        let placeholder = document.getElementById('video-placeholder');
        let hls = null;

        Livewire.on('play-lesson-video', (event) => {
            // چاپ کردن رویداد در کنسول برای خطایابی
            console.log('Event received:', event);

            // در لایووایر 3 معمولا پارامترها به صورت مستقیم در آبجکت در دسترس هستند
            // اگر event آرایه بود خانه اول را می‌گیریم، در غیر این صورت خود آبجکت
            let url = Array.isArray(event) ? event[0].url : event.url;

            if (!url) {
                console.error("URL پیدا نشد! ساختار رویداد:", event);
                return;
            }

            video.style.display = 'block';
            placeholder.style.display = 'none';

            if (Hls.isSupported()) {
                if (hls) {
                    hls.destroy();
                }

                hls = new Hls();
                hls.loadSource(url);
                hls.attachMedia(video);

                hls.on(Hls.Events.MANIFEST_PARSED, function() {
                    video.play();
                });
            } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                video.src = url;
                video.addEventListener('loadedmetadata', function() {
                    video.play();
                });
            }
        });
    });
</script>



<script>
    document.addEventListener("alpine:init", () => {
        Alpine.plugin(collapse);
    });
</script>
@endassets
