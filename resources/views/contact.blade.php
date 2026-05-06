@extends('layouts.main')
@section('title', 'Contact')

@section('content')
<section class="contact-section" id="contact" style="min-height: 100vh; position: relative; display: flex; flex-direction: column; justify-content: center;">
    
    <!-- Video Latar Belakang Dikembalikan -->
    <div class="video-background-wrap">
        <video autoplay loop muted playsinline class="video-background">
            <source src="{{ asset('assets/videos/rossi.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
    
    <h2 class="section-title" style="position: relative; z-index: 2;">Contact</h2>
    
    <!-- Form Custom Asli Dikembalikan -->
    <form class="contact-form" id="formKontak" style="position: relative; z-index: 2;">
        <input type="text" name="nama" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="no_hp" placeholder="Phone Number" required>
        <input type="text" name="alamat" placeholder="Address" required>
        <textarea name="pesan" placeholder="Message" required></textarea>
        <button type="submit" class="submit-btn">Kirim</button>
    </form>
</section>
@endsection

@push('scripts')
<script>
    $(function() {
        $('#formKontak').on('submit', function(e) {
            e.preventDefault(); 
            alert("Pesan berhasil dikirim! (Mode Statis Laravel)");
            $(this)[0].reset(); 
        });
    });
</script>
@endpush