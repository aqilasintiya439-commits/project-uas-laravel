@extends('layouts.app')
@section('content_title', 'Dashboard')
@section('content')
<div>
   <div class="row">
    {{-- Box Total Users --}}
    <div class="col-lg-4 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ \App\Models\User::count() }}</h3>
                <p>Total Pengguna</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="{{ route('users.index') }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    {{-- Box Total Produk --}}
    <div class="col-lg-4 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                {{-- Pastikan nama Model lu bener (Product atau product) --}}
                <h3>{{ \App\Models\product::count() }}</h3>
                <p>Total Produk</p>
            </div>
            <div class="icon"><i class="fas fa-box"></i></div>
            <a href="{{ route('master-data.product.index') }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
    
        </div>
        
    </div>
    {{-- Jam Digital (Biar Dashboard Hidup) --}}
        <div class="col-lg-4 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3 id="clock">{{ date('H:i') }}</h3>
                    <p>Waktu Indonesia (WIB)</p>
                </div>
                <div class="icon"><i class="fas fa-clock"></i></div>
                <div class="small-box-footer">{{ date('d M Y') }}</div>
            </div>
        </div>
        <script>
    function updateClockIndonesia() {
        const optionsTime = {
            timeZone: 'Asia/Jakarta',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        };

        const optionsDate = {
            timeZone: 'Asia/Jakarta',
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        };

        const now = new Date();

        document.getElementById('clock').innerText =
            new Intl.DateTimeFormat('id-ID', optionsTime).format(now);

        document.getElementById('date').innerText =
            new Intl.DateTimeFormat('id-ID', optionsDate).format(now);
    }

    setInterval(updateClockIndonesia, 1000);
    updateClockIndonesia();
</script>

    </div>
</div>
</div>
@endsection