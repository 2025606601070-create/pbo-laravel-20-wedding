@extends('layouts.app')
@section('content')
<div class="mb-4">
    <div class="gold small fw-bold">DATA MANAGEMENT</div>
    <h2 class="serif">Edit {{ $title }}</h2>
    <p class="muted">Perbarui informasi lalu simpan perubahan.</p>
</div>
<div class="card p-4" style="max-width:760px">
    <form method="POST" action="{{ route('manage.update', [$entity, $item->id]) }}">
        @csrf
        @method('PUT')
        @foreach($fields as $field => $label)
            <div class="mb-3">
                <label class="form-label">{{ $label }}</label>
                @if(in_array($field, ['description', 'notes']))
                    <textarea class="form-control" name="{{ $field }}" rows="3">{{ old($field, $item->$field) }}</textarea>
                @elseif(in_array($field, ['event_date', 'payment_date', 'due_date']))
                    <input class="form-control" type="date" name="{{ $field }}" value="{{ old($field, optional($item->$field)->format('Y-m-d') ?? $item->$field) }}">
                @elseif($field === 'is_completed')
                    <select class="form-select" name="{{ $field }}">
                        <option value="0" @selected(!old($field, $item->$field))>Belum selesai</option>
                        <option value="1" @selected((bool)old($field, $item->$field))>Selesai</option>
                    </select>
                @else
                    <input class="form-control" name="{{ $field }}" value="{{ old($field, $item->$field) }}"
                        @if(in_array($field, ['price','total_price','deposit','amount','guest_count','capacity','couple_id','wedding_package_id','booking_id'])) type="number" step="any" @endif>
                @endif
                @error($field)<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
        @endforeach
        <button class="btn btn-gold">Simpan Perubahan</button>
        <a href="{{ route('manage.index', $entity) }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
