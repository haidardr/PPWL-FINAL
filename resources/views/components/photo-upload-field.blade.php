@props([
    'name',
    'id' => null,
    'label' => 'Bukti Foto',
    'multiple' => false,
    'maxFiles' => 10,
    'maxSizeMb' => 2,
    'minWidth' => 0,
    'minHeight' => 0,
    'required' => false,
    'currentUrl' => null,
    'currentName' => 'Foto Tersimpan',
    'removeInputName' => null,
    'helperText' => null,
    'errorKey' => null,
])

@php
  $inputId = $id ?? str_replace(['[', ']'], '', $name);
  $resolvedErrorKey = $errorKey ?? str_replace(['[', ']'], '', $name);
  $serverError = $errors->first($resolvedErrorKey) ?: ($multiple ? $errors->first($resolvedErrorKey . '.*') : null);
@endphp

<div
  class="form-group photo-upload-field"
  data-photo-upload
  data-multiple="{{ $multiple ? 'true' : 'false' }}"
  data-max-files="{{ $maxFiles }}"
  data-max-size-mb="{{ $maxSizeMb }}"
  data-min-width="{{ $minWidth }}"
  data-min-height="{{ $minHeight }}"
  data-required="{{ $required && !$currentUrl ? 'true' : 'false' }}"
  data-current-url="{{ $currentUrl ?? '' }}"
  data-current-name="{{ $currentName }}"
>
  <div class="photo-upload-header">
    <label for="{{ $inputId }}">
      {{ $label }}
      @if ($required)
        <span class="photo-required">*</span>
      @endif
    </label>
  </div>

  <input
    type="file"
    id="{{ $inputId }}"
    name="{{ $name }}"
    accept="image/jpeg,image/png,image/jpg,image/webp"
    class="photo-upload-input"
    @if ($multiple) multiple @endif
  >

  @if ($removeInputName)
    <input type="hidden" name="{{ $removeInputName }}" value="0" data-remove-flag>
  @endif

  <div class="photo-preview-list" data-preview-list></div>

  <div class="photo-dropzone {{ $serverError ? 'has-error' : '' }}" data-dropzone tabindex="0" role="button">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
      <circle cx="8.5" cy="8.5" r="1.5"></circle>
      <polyline points="21 15 16 10 5 21"></polyline>
    </svg>
    <span class="photo-dropzone-title" data-dropzone-title>Pilih atau Unggah Foto</span>
    <span class="photo-dropzone-hint">Format JPG, PNG, atau WebP (Maks {{ $maxSizeMb }} MB)</span>
  </div>

  <div class="photo-replace-bar" data-replace-bar style="display: none;">
    <span>Foto siap disimpan atau diubah.</span>
    <button type="button" class="photo-replace-btn" data-replace-btn>Ganti foto</button>
  </div>

  @if ($helperText)
    <p class="photo-upload-helper">{{ $helperText }}</p>
  @endif

  <div class="form-error" data-client-error style="display: none;"></div>

  @if ($serverError)
    <p class="form-error">{{ $serverError }}</p>
  @endif
</div>
