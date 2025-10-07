@extends('layouts.app')

@section('title', 'Daftar Seminar Publik')

@section('content')
<div class="container">
    <h1 class="text-center mb-4">Berbagai Macam Seminar</h1>
    <p class="text-center mb-5">Temukan seminar sesuai minat Anda dan filter berdasarkan jenis.</p>

    <!-- Filter -->
    <section class="filters mb-4 text-center">
        <h4>Filter Berdasarkan Jenis:</h4>
        <div class="filter-buttons mt-2">
            <button class="btn btn-pink filter-btn active" data-type="all">Semua</button>
            <button class="btn btn-pink filter-btn" data-type="skripsi">Skripsi</button>
            <button class="btn btn-pink filter-btn" data-type="workshop">Workshop</button>
            <button class="btn btn-pink filter-btn" data-type="umum">Umum</button>
        </div>
    </section>

    <!-- List Seminar -->
    <div class="seminar-list d-flex flex-wrap justify-content-center">
        @forelse($seminars as $seminar)
            <div class="seminar-card card m-3 p-3 shadow" data-type="{{ $seminar->jenis }}" style="width: 300px;">
                @if($seminar->foto)
                    <img src="{{ asset('storage/' . $seminar->foto) }}" 
                         alt="{{ $seminar->judul }}" 
                         class="seminar-image mb-3 rounded" 
                         style="width:100%; height:180px; object-fit:cover;">
                @endif

                <h3 class="card-title">{{ $seminar->judul }}</h3>
                <p><strong>Jenis:</strong> {{ ucfirst($seminar->jenis) }}</p>
                <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($seminar->waktu)->format('d M Y') }}</p>
                <p><strong>Lokasi:</strong> {{ $seminar->lokasi }}</p>

                <!-- Tombol Daftar Sekarang -->
                <form action="{{ route('seminars.daftar') }}" method="POST" class="mt-3 text-center">
                    @csrf
                    <input type="hidden" name="id_seminar" value="{{ $seminar->id_seminar }}">
                    <button type="submit" class="btn btn-pink w-100">Daftar Sekarang</button>
                </form>
            </div>
        @empty
            <p class="text-center">Belum ada seminar tersedia.</p>
        @endforelse
    </div>
</div>

<script>
    // Filter seminar
    document.addEventListener('DOMContentLoaded', function() {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.seminar-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filterType = btn.dataset.type;
                cards.forEach(card => {
                    if (filterType === 'all' || card.dataset.type === filterType) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endsection
