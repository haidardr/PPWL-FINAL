@props(['label', 'value', 'color' => 'stat-blue'])

<div class="stat-card">
  <span class="stat-label">{{ $label }}</span>
  <strong class="stat-value {{ $color }}">{{ $value }}</strong>
</div>
