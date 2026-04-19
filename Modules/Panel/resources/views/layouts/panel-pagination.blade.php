@php
    if (! isset($scrollTo)) {
        $scrollTo = 'body';
    }

    $scrollIntoViewJsSnippet = ($scrollTo !== false)
        ? <<<JS
           (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
        JS
        : '';
@endphp

<div class="mt-8">
    @if ($paginator->hasPages())
        <ul class="inline-flex items-center space-x-1 rtl:space-x-reverse m-auto">

            {{-- First Page --}}
            @if (!$paginator->onFirstPage())
                <li>
                    <button type="button"
                            wire:click="gotoPage(1, '{{ $paginator->getPageName() }}')"
                            x-on:click="{{ $scrollIntoViewJsSnippet }}"
                            class="flex justify-center font-semibold px-3.5 py-2 rounded transition bg-white-light text-dark hover:text-white hover:bg-primary dark:text-white-light dark:bg-[#191e3a] dark:hover:bg-primary">
                        «
                    </button>
                </li>
            @endif

            {{-- Previous --}}
            <li>
                @if ($paginator->onFirstPage())
                    <span class="flex justify-center font-semibold px-3.5 py-2 rounded bg-gray-200 text-gray-400 cursor-not-allowed">
                ‹
            </span>
                @else
                    <button type="button"
                            wire:click="previousPage('{{ $paginator->getPageName() }}')"
                            x-on:click="{{ $scrollIntoViewJsSnippet }}"
                            class="flex justify-center font-semibold px-3.5 py-2 rounded transition bg-white-light text-dark hover:text-white hover:bg-primary dark:text-white-light dark:bg-[#191e3a] dark:hover:bg-primary">
                        ‹
                    </button>
                @endif
            </li>

            {{-- Page Numbers --}}
            @foreach ($elements as $element)

                {{-- Three dots --}}
                @if (is_string($element))
                    <li>
                        <span class="px-3 py-2 text-gray-500">{{ $element }}</span>
                    </li>
                @endif

                {{-- Page Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li wire:key="page-{{ $page }}">
                            @if ($page == $paginator->currentPage())
                                <span class="flex justify-center font-semibold px-3.5 py-2 rounded bg-primary text-white dark:text-white-light dark:bg-primary">
                            {{ $page }}
                        </span>
                            @else
                                <button type="button"
                                        wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                        x-on:click="{{ $scrollIntoViewJsSnippet }}"
                                        class="flex justify-center font-semibold px-3.5 py-2 rounded transition bg-white-light text-dark hover:text-white hover:bg-primary dark:text-white-light dark:bg-[#191e3a] dark:hover:bg-primary">
                                    {{ $page }}
                                </button>
                            @endif
                        </li>
                    @endforeach
                @endif

            @endforeach

            {{-- Next --}}
            <li>
                @if ($paginator->hasMorePages())
                    <button type="button"
                            wire:click="nextPage('{{ $paginator->getPageName() }}')"
                            x-on:click="{{ $scrollIntoViewJsSnippet }}"
                            class="flex justify-center font-semibold px-3.5 py-2 rounded transition bg-white-light text-dark hover:text-white hover:bg-primary dark:text-white-light dark:bg-[#191e3a] dark:hover:bg-primary">
                        ›
                    </button>
                @else
                    <span class="flex justify-center font-semibold px-3.5 py-2 rounded bg-gray-200 text-gray-400 cursor-not-allowed">
                ›
            </span>
                @endif
            </li>

            {{-- Last Page --}}
            @if ($paginator->hasMorePages())
                <li>
                    <button type="button"
                            wire:click="gotoPage({{ $paginator->lastPage() }}, '{{ $paginator->getPageName() }}')"
                            x-on:click="{{ $scrollIntoViewJsSnippet }}"
                            class="flex justify-center font-semibold px-3.5 py-2 rounded transition bg-white-light text-dark hover:text-white hover:bg-primary dark:text-white-light dark:bg-[#191e3a] dark:hover:bg-primary">
                        »
                    </button>
                </li>
            @endif

        </ul>
    @endif
</div>
