@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <div class="gold small fw-bold">DATA MANAGEMENT</div>
        <h2 class="serif mb-1">{{ $title }}</h2>
        <div class="muted small">Kelola data {{ strtolower($title) }} pada sistem NURFIF.W.O.</div>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
</div>

{{-- Form Tambah Data --}}
<div class="card p-4 mb-4" style="max-width: 900px">
    <h5 class="serif mb-3">Tambah {{ $title }}</h5>
    <form method="POST" action="{{ route('manage.store', $entity) }}">
        @csrf
        <div class="row g-3">
            @foreach($fields as $field => $label)
                @php
                    $inputType = match(true) {
                        str_contains($field, 'email') => 'email',
                        str_contains($field, 'date') => 'date',
                        in_array($field, ['price', 'total_price', 'deposit', 'amount', 'guest_count', 'capacity', 'couple_id', 'wedding_package_id', 'booking_id']) => 'number',
                        default => 'text',
                    };
                    $stepAttr = in_array($field, ['price', 'total_price', 'deposit', 'amount']) ? 'step="any"' : '';
                @endphp
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">{{ $label }}</label>
                    @if(in_array($field, ['description', 'notes']))
                        <textarea name="{{ $field }}" rows="2" class="form-control @error($field) is-invalid @enderror" placeholder="{{ $label }}">{{ old($field) }}</textarea>
                    @else
                        <input
                            type="{{ $inputType }}"
                            {!! $stepAttr !!}
                            name="{{ $field }}"
                            value="{{ old($field) }}"
                            class="form-control @error($field) is-invalid @enderror"
                            placeholder="{{ $label }}"
                        >
                    @endif
                    @error($field)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach
        </div>
        <div class="mt-3">
            <button type="submit" class="btn btn-gold">Simpan {{ $title }}</button>
        </div>
    </form>
</div>

{{-- Tabel Daftar Data --}}
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
        <h5 class="serif mb-0">Daftar {{ $title }}</h5>
        <form method="GET" action="{{ route('manage.index', $entity) }}" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari {{ strtolower($title) }}...">
            <button type="submit" class="btn btn-sm btn-dark">Cari</button>
            @if(request('q'))
                <a href="{{ route('manage.index', $entity) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    @foreach($fields as $field => $label)
                        <th>{{ $label }}</th>
                    @endforeach
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $row)
                    <tr>
                        <td>{{ method_exists($items, 'firstItem') ? ($items->firstItem() + $loop->index) : $loop->iteration }}</td>
                        @foreach($fields as $field => $label)
                            @php $val = $row->{$field} ?? null; @endphp
                            <td>
                                @if(is_null($val) || $val === '')
                                    -
                                @elseif(in_array($field, ['price', 'total_price', 'deposit', 'amount']))
                                    Rp {{ number_format((float) $val, 0, ',', '.') }}
                                @elseif($field === 'is_completed')
                                    <span class="badge {{ $val ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ $val ? 'Selesai' : 'Belum' }}
                                    </span>
                                @else
                                    {{ $val }}
                                @endif
                            </td>
                        @endforeach
                        <td class="text-end text-nowrap">
                            <a href="{{ route('manage.edit', [$entity, $row->id]) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('manage.destroy', [$entity, $row->id]) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($fields) + 2 }}" class="text-center muted">Belum ada data {{ strtolower($title) }}.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($items, 'links'))
        <div class="mt-3">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection