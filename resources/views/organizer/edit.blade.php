@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <div class="gold small fw-bold">DATA MANAGEMENT</div>
        <h2 class="serif mb-1">Edit {{ $title }}</h2>
        <div class="muted small">Perbarui informasi lalu simpan perubahan.</div>
    </div>
    <a href="{{ route('manage.index', $entity) }}" class="btn btn-outline-secondary btn-sm">Kembali ke Daftar</a>
</div>

<div class="card p-4" style="max-width: 760px">
    <form method="POST" action="{{ route('manage.update', [$entity, $item->id]) }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            @foreach($fields as $field => $label)
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">{{ $label }}</label>
                    <input
                        type="text"
                        name="{{ $field }}"
                        value="{{ old($field, $item->{$field}) }}"
                        class="form-control @error($field) is-invalid @enderror"
                    >
                    @error($field)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach
        </div>
        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-gold">Simpan Perubahan</button>
            <a href="{{ route('manage.index', $entity) }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection