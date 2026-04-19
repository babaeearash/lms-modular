<div class="flex items-center gap-3">
    @if($label)
        <label for="{{ $id }}" class="cursor-pointer mb-0">{{ $label }}</label>
    @endif

    <label class="relative w-12 h-6 cursor-pointer" for="{{ $id }}">
        <input
            id="{{ $id }}"
            type="checkbox"
            {{ $attributes->merge(['class' => 'absolute z-10 w-full h-full opacity-0 cursor-pointer custom_switch peer']) }}
        >
        <span
            class="outline_checkbox bg-icon block h-full rounded-full border-2 border-[#ebedf2] before:absolute before:left-1 before:bottom-1 before:h-4 before:w-4 before:rounded-full before:bg-[#ebedf2] before:bg-[url('../images/close.svg')] before:bg-center before:bg-no-repeat before:transition-all before:duration-300 peer-checked:border-primary peer-checked:before:left-7 peer-checked:before:bg-primary peer-checked:before:bg-[url('../images/checked.svg')] dark:border-white-dark dark:before:bg-white-dark"
        ></span>
    </label>
</div>
