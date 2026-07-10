@props([
    'label', 
    'options', 
    'placeholder' => 'Select '.strtolower($label),
    'valueKey' => 'name',
    'contentKey' => 'name'
])

<div class="stack gap-sm">
	<label for="slim-select-{{ strtolower($label) }}" class="field__label">
		{{ $label }}
	</label>
    <select 
    	id="slim-select-{{ strtolower($label) }}" 
    	name="{{ strtolower($label) }}"  
    	data-controller="slim-select" 
    	data-slim-select-placeholder-value="{{ $placeholder }}">
        @foreach ($options as $option)
            <option
            	value="{{ $option[$valueKey] }}" 
                @selected($option[$valueKey] == old(strtolower($label),request(strtolower($label))))>
                {{ $option[$contentKey] }}
            </option>
        @endforeach
    </select>
</div>