<div
    x-data="{
        isUploading: false,
        progress: 0,
        preview: null,
        generatePreview(file) {
            if (!file) return this.preview = null;
            this.preview = URL.createObjectURL(file);
        }
    }"

    x-show="mode === '{{ $mode }}'"

    x-on:livewire-upload-start="isUploading = true"
    x-on:livewire-upload-finish="isUploading = false"
    x-on:livewire-upload-error="isUploading = false"
    x-on:livewire-upload-progress="progress = $event.detail.progress"
>
    @if($label)
        <label @if($id) for="{{ $id }}" @endif>{{ $label }}</label>
    @endif

    <input
        type="file"
        @if($id) id="{{ $id }}" @endif
        accept="{{ $attributes->get('accept', 'video/*') }}"

        x-on:change="
            if(mode !== '{{ $mode }}') {
                $el.value = null
                return
            }
            generatePreview($el.files[0])
        "

        {{ $attributes->merge([
            'class' => 'form-input file:py-2 file:px-4 file:border-0 file:font-semibold p-0
            file:bg-primary/90 ltr:file:mr-5 rtl:file:ml-5 file:text-white file:hover:bg-primary'
        ]) }}
    />

    <!-- Thumbnail Preview -->
    <div x-show="preview" class="mt-3">
        <video x-bind:src="preview" class="w-full rounded" controls></video>
    </div>

    <!-- Progress Bar -->
    <div x-show="isUploading" class="w-full h-4 mt-2 bg-gray-200 rounded-full dark:bg-gray-700">
        <div
            class="h-4 bg-green-600 rounded-full text-xs text-white flex items-center justify-center transition-all"
            x-bind:style="`width: ${progress}%`"
            x-text="`${progress}%`"
        ></div>
    </div>

</div>
