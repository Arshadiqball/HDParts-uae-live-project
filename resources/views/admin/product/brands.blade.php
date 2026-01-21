<option value="">Select Brand</option>
@foreach ($brand as $cnt)
    @php
        $isSelected = false;
        if(!empty($brands)) {
            // $brands is already decoded array from controller
            $isSelected = in_array($cnt->id, array_map('strval', $brands));
        }
    @endphp
    <option value="{{ $cnt->id }}" {{ $isSelected ? 'selected' : '' }}>
        {{ $cnt->name }}@if(!empty($cnt->name_ar)) ({{ $cnt->name_ar }})@endif
    </option>
@endforeach