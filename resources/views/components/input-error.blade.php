@props(['field'])

    @error($field)
        <p class="invalid-feedback d-block">{{ $message }}</p>
    @enderror
