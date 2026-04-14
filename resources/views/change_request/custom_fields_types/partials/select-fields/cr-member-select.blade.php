{{-- partials/select-fields/cr-member-select.blade.php --}}
@php
    $effectiveValue = $custom_field_value;
    if (!$effectiveValue && auth()->check()) {
        $effectiveValue = auth()->id();
    }
    $isDisabled = (!auth()->user()->can('Set Time For Another User')) || (isset($item->enable) && ($item->enable != 1));
@endphp
@if($isDisabled && $effectiveValue)
    <input type="hidden" name="{{ $item->CustomField->name }}" value="{{ $effectiveValue }}">
@endif
<select name="{{ $item->CustomField->name }}" class="form-control form-control-lg"
    {{ $isDisabled ? 'disabled' : '' }}>
    <option value="">Select</option>
    @foreach($item->CustomField->getCustomFieldValue() as $value)
        @if($value->defualt_group && $value->defualt_group->title === 'CR Team Admin')
            <option value="{{ $value->id }}" {{ $effectiveValue == $value->id ? 'selected' : '' }}>
                {{ $value->name }}
            </option>
        @endif
    @endforeach
</select>