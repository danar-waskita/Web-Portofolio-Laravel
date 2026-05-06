@extends('layouts.main')
@section('title', 'Home')

@section('content')
<div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel"> 
    <ol class="carousel-indicators">
        <li data-target="#carouselExampleCaptions" data-slide-to="0" class="active"></li>
        <li data-target="#carouselExampleCaptions" data-slide-to="1"></li>
        <li data-target="#carouselExampleCaptions" data-slide-to="2"></li>
    </ol>
    <div class="carousel-inner">
        <div class="carousel-item active"><img src="{{ asset('assets/images/wajahrossi.jpeg') }}" class="d-block w-100" alt="Rossi 1">
            <div class="carousel-caption"><h5>VALENTINO ROSSI</h5><p>The Doctor : 9 Times World Champion</p></div>
        </div>
        <div class="carousel-item"><img src="{{ asset('assets/images/rossihonda.jpeg') }}" class="d-block w-100" alt="Rossi 2">
            <div class="carousel-caption"><h5>A LEGENDARY CAREER</h5><p>Dominating three classes : 125cc, 250cc, and 500cc/MotoGP</p></div>
        </div>
        <div class="carousel-item"><img src="{{ asset('assets/images/rossi last.jpeg') }}" class="d-block w-100" alt="Rossi 3">
            <div class="carousel-caption"><h5>The Greatest of All Time</h5><p>More than a racer, a global icon</p></div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-target="#carouselExampleCaptions" data-slide="prev"><span class="carousel-control-prev-icon"></span></button>
    <button class="carousel-control-next" type="button" data-target="#carouselExampleCaptions" data-slide="next"><span class="carousel-control-next-icon"></span></button>
</div>
@endsection

@push('scripts')
<script>
    $(function() {
        // Menjalankan animasi slider
        $('#carouselExampleCaptions').carousel({ interval: 3000, pause: 'hover' });
    });
</script>
@endpush