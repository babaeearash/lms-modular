<div class="grid grid-cols-1 gap-6 pt-5" x-data="modal">
    {{--search--}}
    <div class="relative w-full h-12 border rounded-md search-form-overlay border-white-dark/20 input-focused"
         wire:model.live="search"
         @click="focus = true" :class="focus &amp;&amp; 'input-focused'">
        <input type="text" placeholder="جستجو"
               class="hidden h-full bg-white peer form-input placeholder:tracking-wider ltr:pl-12 rtl:pr-12 !block"
               :class="{'!block':focus}">
        <button wire:click="searchData"
                class="absolute inset-y-0 flex items-center justify-center p-0 my-auto h-9 w-9 text-dark/70 peer-focus:text-primary ltr:right-1 rtl:left-1 ltr:!right-auto ltr:left-1 rtl:right-1"
                :class="{'ltr:!right-auto ltr:left-1 rtl:right-1': focus}">
            <svg class="mx-auto" width="20" height="20" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <circle cx="11.5" cy="11.5" r="9.5" stroke="currentColor" stroke-width="1.5" opacity="0.5"></circle>
                <path d="M18.5 18.5L22 22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
            </svg>
        </button>
    </div>
    <!-- modal -->
    <div class="fixed inset-0 bg-[black]/60 z-[999] hidden overflow-y-auto" :class="open && '!block'">
        <div class="flex items-center justify-center min-h-screen px-4" @click.self="open = false">
            <div x-show="open" x-transition x-transition.duration.300
                 class="panel border-0 p-0 rounded-lg overflow-hidden w-full max-w-4xl my-8">
                <div class="flex bg-[#fbfbfb] dark:bg-[#121c2c] items-center justify-between px-5 py-3">
                    <h5 class="font-bold text-lg">زباله‌دان</h5>
                    <button type="button" class="text-white-dark hover:text-dark" @click="toggle">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                             stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <div class="p-5">
                    {{--search--}}
                    <div
                        class="relative w-full h-12 border rounded-md search-form-overlay border-white-dark/20 input-focused"
                        wire:model.live="trashSearch"
                        @click="focus = true" :class="focus &amp;&amp; 'input-focused'">
                        <input type="text" placeholder="جستجو"
                               class="hidden h-full bg-white peer form-input placeholder:tracking-wider ltr:pl-12 rtl:pr-12 !block"
                               :class="{'!block':focus}">
                        <button
                            class="absolute inset-y-0 flex items-center justify-center p-0 my-auto h-9 w-9 text-dark/70 peer-focus:text-primary ltr:right-1 rtl:left-1 ltr:!right-auto ltr:left-1 rtl:right-1"
                            :class="{'ltr:!right-auto ltr:left-1 rtl:right-1': focus}">
                            <svg class="mx-auto" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <circle cx="11.5" cy="11.5" r="9.5" stroke="currentColor" stroke-width="1.5"
                                        opacity="0.5"></circle>
                                <path d="M18.5 18.5L22 22" stroke="currentColor" stroke-width="1.5"
                                      stroke-linecap="round"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="pt-4 dark:text-white-dark/70 text-base font-medium text-[#1f2937]">
                        <div class="mb-5">
                            <div class="table-responsive">
                                <table class="table-hover ">
                                    <thead>
                                    <tr>
                                        <th>ردیف</th>
                                        <th> نام دوره</th>
                                        <th>قیمت</th>
                                        <th>تاریخ حذف</th>
                                        <th class="text-center">عملیات</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($this->trashes as $trash)
                                        <tr>
                                            <td class="whitespace-nowrap">{{$this->trashes->firstItem() + $loop->index}}</td>
                                            <td class="whitespace-nowrap flex justify-start items-center gap-4">
                                                <img class="h-16 w-16 rounded-md" src="{{ asset($trash->image) }}">
                                                {{$trash->title}}
                                            </td>
                                            <td class="whitespace-nowrap">{{$trash->price}}</td>
                                            <td class="whitespace-nowrap">{{jdate($trash->deleted_at)->format('Y/m/d')}}</td>
                                            <td class="text-center">
                                                <div class=" flex flex-row justify-center items-start gap-3">
                                                    <a class="cursor-pointer"

                                                       wire:click="hardDelete({{$trash->id}})">
                                                        <svg width="24" height="24" viewBox="0 0 24 24"
                                                             fill="none" xmlns="http://www.w3.org/2000/svg"
                                                             class="w-5 h-5 text-danger">
                                                            <path d="M20.5001 6H3.5" stroke="currentColor"
                                                                  stroke-width="1.5"
                                                                  stroke-linecap="round"></path>
                                                            <path
                                                                d="M18.8334 8.5L18.3735 15.3991C18.1965 18.054 18.108 19.3815 17.243 20.1907C16.378 21 15.0476 21 12.3868 21H11.6134C8.9526 21 7.6222 21 6.75719 20.1907C5.89218 19.3815 5.80368 18.054 5.62669 15.3991L5.16675 8.5"
                                                                stroke="currentColor" stroke-width="1.5"
                                                                stroke-linecap="round"></path>
                                                            <path opacity="0.5" d="M9.5 11L10 16"
                                                                  stroke="currentColor" stroke-width="1.5"
                                                                  stroke-linecap="round"></path>
                                                            <path opacity="0.5" d="M14.5 11L14 16"
                                                                  stroke="currentColor" stroke-width="1.5"
                                                                  stroke-linecap="round"></path>
                                                            <path opacity="0.5"
                                                                  d="M6.5 6C6.55588 6 6.58382 6 6.60915 5.99936C7.43259 5.97849 8.15902 5.45491 8.43922 4.68032C8.44784 4.65649 8.45667 4.62999 8.47434 4.57697L8.57143 4.28571C8.65431 4.03708 8.69575 3.91276 8.75071 3.8072C8.97001 3.38607 9.37574 3.09364 9.84461 3.01877C9.96213 3 10.0932 3 10.3553 3H13.6447C13.9068 3 14.0379 3 14.1554 3.01877C14.6243 3.09364 15.03 3.38607 15.2493 3.8072C15.3043 3.91276 15.3457 4.03708 15.4286 4.28571L15.5257 4.57697C15.5433 4.62992 15.5522 4.65651 15.5608 4.68032C15.841 5.45491 16.5674 5.97849 17.3909 5.99936C17.4162 6 17.4441 6 17.5 6"
                                                                  stroke="currentColor"
                                                                  stroke-width="1.5"></path>
                                                        </svg>
                                                    </a>
                                                    <a class="cursor-pointer"
                                                       wire:click="restoreFromTrash({{$trash->id}})">
                                                        <svg width="24" height="24" viewBox="0 0 24 24"
                                                             fill="none" xmlns="http://www.w3.org/2000/svg"
                                                             class="h-4.5 w-4.5 text-success">
                                                            <path
                                                                d="M15.2869 3.15178L14.3601 4.07866L5.83882 12.5999L5.83881 12.5999C5.26166 13.1771 4.97308 13.4656 4.7249 13.7838C4.43213 14.1592 4.18114 14.5653 3.97634 14.995C3.80273 15.3593 3.67368 15.7465 3.41556 16.5208L2.32181 19.8021L2.05445 20.6042C1.92743 20.9852 2.0266 21.4053 2.31063 21.6894C2.59466 21.9734 3.01478 22.0726 3.39584 21.9456L4.19792 21.6782L7.47918 20.5844L7.47919 20.5844C8.25353 20.3263 8.6407 20.1973 9.00498 20.0237C9.43469 19.8189 9.84082 19.5679 10.2162 19.2751C10.5344 19.0269 10.8229 18.7383 11.4001 18.1612L11.4001 18.1612L19.9213 9.63993L20.8482 8.71306C22.3839 7.17735 22.3839 4.68748 20.8482 3.15178C19.3125 1.61607 16.8226 1.61607 15.2869 3.15178Z"
                                                                stroke="currentColor" stroke-width="1.5"></path>
                                                            <path opacity="0.5"
                                                                  d="M14.36 4.07812C14.36 4.07812 14.4759 6.04774 16.2138 7.78564C17.9517 9.52354 19.9213 9.6394 19.9213 9.6394M4.19789 21.6777L2.32178 19.8015"
                                                                  stroke="currentColor"
                                                                  stroke-width="1.5"></path>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <div class="flex justify-center align-middle">
                                    {{$this->trashes->links('panel::layouts.panel-pagination')}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--list div--}}
    <div class="panel">
        <div class="flex items-center justify-between mb-5">
            <h5 class="text-lg font-semibold dark:text-white-light">لیست دسته بندی ها</h5>
            {{--trash--}}
            <div class="mb-5">
                <!-- button -->
                <div class="flex flex-row-justify-end items-center gap-2">
                <div class="flex items-center justify-center">

                        <a href="{{route('courses.create')}}"
                                class="btn btn-primary flex justify-between gap-1">
                            افزودن دوره
                        </a>
                    </div>
                <div class="flex items-center justify-center">

                        <button @click="toggle" type="button"
                                class="btn btn-outline-primary flex justify-between gap-1 pr-4">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5 m-auto">
                                <path d="M20.5001 6H3.5" stroke="currentColor" stroke-width="1.5"
                                      stroke-linecap="round"></path>
                                <path
                                    d="M18.8334 8.5L18.3735 15.3991C18.1965 18.054 18.108 19.3815 17.243 20.1907C16.378 21 15.0476 21 12.3868 21H11.6134C8.9526 21 7.6222 21 6.75719 20.1907C5.89218 19.3815 5.80368 18.054 5.62669 15.3991L5.16675 8.5"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                <path opacity="0.5" d="M9.5 11L10 16" stroke="currentColor" stroke-width="1.5"
                                      stroke-linecap="round"></path>
                                <path opacity="0.5" d="M14.5 11L14 16" stroke="currentColor" stroke-width="1.5"
                                      stroke-linecap="round"></path>
                                <path opacity="0.5"
                                      d="M6.5 6C6.55588 6 6.58382 6 6.60915 5.99936C7.43259 5.97849 8.15902 5.45491 8.43922 4.68032C8.44784 4.65649 8.45667 4.62999 8.47434 4.57697L8.57143 4.28571C8.65431 4.03708 8.69575 3.91276 8.75071 3.8072C8.97001 3.38607 9.37574 3.09364 9.84461 3.01877C9.96213 3 10.0932 3 10.3553 3H13.6447C13.9068 3 14.0379 3 14.1554 3.01877C14.6243 3.09364 15.03 3.38607 15.2493 3.8072C15.3043 3.91276 15.3457 4.03708 15.4286 4.28571L15.5257 4.57697C15.5433 4.62992 15.5522 4.65651 15.5608 4.68032C15.841 5.45491 16.5674 5.97849 17.3909 5.99936C17.4162 6 17.4441 6 17.5 6"
                                      stroke="currentColor" stroke-width="1.5"></path>
                            </svg>
                            زباله‌دان
                        </button>
                    </div>
                </div>
            </div>
        </div>
        {{--list table--}}
        <div class="mb-5">
            <div class="table-responsive">
                <table class="table-hover ">
                    <thead>
                    <tr>
                        <th>ردیف</th>
                        <th> نام دوره</th>
                        <th>قیمت</th>
                        <th>تاریخ ایجاد</th>
                        <th>دوره ساز</th>
                        <th class="text-center">عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td class="whitespace-nowrap">{{$items->firstItem() + $loop->index}}</td>
                            <td class="whitespace-nowrap flex justify-start items-center gap-4">
                                <img class="h-14 w-28 rounded-md" src="{{ asset($item->image) }}">
                                {{$item->title}}
                            </td>
                            <td class="whitespace-nowrap">{{$item->price}}</td>
                            <td class="whitespace-nowrap">{{jdate($item->created_at)->format('Y/m/d')}}</td>
                            <td class="whitespace-nowrap">
                                <a href="{{route('course.detail',$item->id)}}"
                                   class="btn btn-outline-info justify-center gap-1">
                                    دوره ساز
                                </a>
                            </td>
                            <td class="text-center">
                                <button wire:click="edit({{$item->id}})">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5 ltr:mr-2 rtl:ml-2">
                                        <path
                                            d="M15.2869 3.15178L14.3601 4.07866L5.83882 12.5999L5.83881 12.5999C5.26166 13.1771 4.97308 13.4656 4.7249 13.7838C4.43213 14.1592 4.18114 14.5653 3.97634 14.995C3.80273 15.3593 3.67368 15.7465 3.41556 16.5208L2.32181 19.8021L2.05445 20.6042C1.92743 20.9852 2.0266 21.4053 2.31063 21.6894C2.59466 21.9734 3.01478 22.0726 3.39584 21.9456L4.19792 21.6782L7.47918 20.5844L7.47919 20.5844C8.25353 20.3263 8.6407 20.1973 9.00498 20.0237C9.43469 19.8189 9.84082 19.5679 10.2162 19.2751C10.5344 19.0269 10.8229 18.7383 11.4001 18.1612L11.4001 18.1612L19.9213 9.63993L20.8482 8.71306C22.3839 7.17735 22.3839 4.68748 20.8482 3.15178C19.3125 1.61607 16.8226 1.61607 15.2869 3.15178Z"
                                            stroke="currentColor" stroke-width="1.5"></path>
                                        <path opacity="0.5"
                                              d="M14.36 4.07812C14.36 4.07812 14.4759 6.04774 16.2138 7.78564C17.9517 9.52354 19.9213 9.6394 19.9213 9.6394M4.19789 21.6777L2.32178 19.8015"
                                              stroke="currentColor" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                                <button wire:click="$dispatch('delete-item', {item_id:{{$item->id}}})">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 m-auto">
                                        <path d="M20.5001 6H3.5" stroke="currentColor" stroke-width="1.5"
                                              stroke-linecap="round"></path>
                                        <path
                                            d="M18.8334 8.5L18.3735 15.3991C18.1965 18.054 18.108 19.3815 17.243 20.1907C16.378 21 15.0476 21 12.3868 21H11.6134C8.9526 21 7.6222 21 6.75719 20.1907C5.89218 19.3815 5.80368 18.054 5.62669 15.3991L5.16675 8.5"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                        <path opacity="0.5" d="M9.5 11L10 16" stroke="currentColor" stroke-width="1.5"
                                              stroke-linecap="round"></path>
                                        <path opacity="0.5" d="M14.5 11L14 16" stroke="currentColor" stroke-width="1.5"
                                              stroke-linecap="round"></path>
                                        <path opacity="0.5"
                                              d="M6.5 6C6.55588 6 6.58382 6 6.60915 5.99936C7.43259 5.97849 8.15902 5.45491 8.43922 4.68032C8.44784 4.65649 8.45667 4.62999 8.47434 4.57697L8.57143 4.28571C8.65431 4.03708 8.69575 3.91276 8.75071 3.8072C8.97001 3.38607 9.37574 3.09364 9.84461 3.01877C9.96213 3 10.0932 3 10.3553 3H13.6447C13.9068 3 14.0379 3 14.1554 3.01877C14.6243 3.09364 15.03 3.38607 15.2493 3.8072C15.3043 3.91276 15.3457 4.03708 15.4286 4.28571L15.5257 4.57697C15.5433 4.62992 15.5522 4.65651 15.5608 4.68032C15.841 5.45491 16.5674 5.97849 17.3909 5.99936C17.4162 6 17.4441 6 17.5 6"
                                              stroke="currentColor" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="flex justify-center align-middle">
                    {{$items->links('panel::layouts.panel-pagination')}}
                </div>
            </div>
        </div>

    </div>
</div>

@script
<script>
    Livewire.on('delete-item', (event) => {
        Swal.fire({
            title: "اطمینان دارید؟",
            text: "برگشت پذیر نمی‌باشد",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "حذف"
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('event-delete-item', {item_id: event.item_id});
                Swal.fire({
                    title: "حذف شد!",
                    text: "Your file has been deleted.",
                    icon: "success"
                });
            }
        });
    })
</script>
<script>
    document.addEventListener("alpine:init", () => {
        Alpine.data("modal", (initialOpenState = false) => ({
            open: initialOpenState,

            toggle() {
                this.open = !this.open;
            },
        }));
    });
</script>
@endscript

