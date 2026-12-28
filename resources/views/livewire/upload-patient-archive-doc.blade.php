<div>
    <p>Data Archive for <b>{{ $patient->pname }}</b></p>

    <form wire:submit="save">
        {{-- <div wire:loading wire:target="file">Uploading...</div> --}}
        <div x-data="{ uploading: false, progress: 0 }" x-on:livewire-upload-start="uploading = true"
            x-on:livewire-upload-finish="uploading = false" x-on:livewire-upload-cancel="uploading = false"
            x-on:livewire-upload-error="uploading = false"
            x-on:livewire-upload-progress="progress = $event.detail.progress" class="form-group grid gap-y-2">

            <!-- File Input -->
            <input type="file" class="form-control" wire:model="file" accept=".pdf" required />

            <!-- Progress Bar -->
            <div x-show="uploading">
                <progress max="100" x-bind:value="progress"></progress>
            </div>

            @error('file')
                <span class="text-red-400">File must be a pdf file</span>
            @enderror
            <span x-data="{ text_length: 0 }">
                <textarea required wire:model="description" @keyup="text_length = $event.target.value.length" name="description"
                    max="255" placeholder="Enter a short description" class="form-control"></textarea>
                <small x-text="`${text_length}/255`"></small>
                @error('description')
                    <span class="text-red-400">Description must not be longer than 255 characters</span>
                @enderror
            </span>

            <button type='submit' class='btn justify-self-start bg-primary'>Submit</button>
        </div>
    </form>

    <div class="grid gap-y-2">
        <div class="font-semibold text-lg">Saved Documents</div>
        <p class="italic">No saved documents</p>
    </div>
</div>
