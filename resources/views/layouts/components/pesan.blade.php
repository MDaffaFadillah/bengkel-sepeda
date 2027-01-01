@foreach (['success' => 'success', 'error' => 'danger'] as $kunci => $warna)
    @if (session($kunci))
        <div class="alert alert-{{ $warna }}" role="{{ $kunci === 'error' ? 'alert' : 'status' }}">{{ session($kunci) }}</div>
    @endif
@endforeach
@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>
@endif
