{{-- Selector de cargo: Juez, Fiscal, Asistente en función fiscal, Defensa y Otro. Requiere $inputId. --}}
<input type="hidden" name="position" id="{{ $inputId }}">
<div class="pos-grid" data-pos-for="{{ $inputId }}">
  @foreach(\App\Support\ActivityPrograms::POSITIONS as $pos)
    <button type="button" class="pos-btn" data-position="{{ $pos }}" aria-pressed="false">
      <span class="pi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! \App\Support\ActivityPrograms::positionIcon($pos) !!}</svg></span>
      <span class="pt">{{ $pos }}</span>
    </button>
  @endforeach
</div>
