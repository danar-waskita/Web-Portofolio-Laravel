@extends('layouts.main')
@section('title', 'History')

@section('content')
<section class="services-section bg-white py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5">History of the Legend</h2>
        <div class="row justify-content-center service-cards"> 
            
            <!-- Card 1 -->
            <div class="col-lg-4 col-md-4 col-12 mb-4 d-flex justify-content-center">
                <div class="cards">
                    <img src="{{ asset('assets/images/rossi_1.jpeg') }}" class="card-background-image" alt="1996 Grand Prix Debut">
                    
                    <video autoplay loop muted playsinline class="card-background-video">
                        <source src="{{ asset('assets/videos/video_1.mp4') }}" type="video/mp4"> 
                    </video>
                    
                    <div class="card-overlay">
                        <h3>1996 - Grand Prix Debut</h3>
                        <p>The rise of a legend, Rossi made his Grand Prix debut in the 125cc class</p>
                        <a href="#" class="btn btn-warning btn-sm mt-3 btn-custom-card">Read more</a>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-4 col-md-4 col-12 mb-4 d-flex justify-content-center">
                <div class="cards">
                    <img src="{{ asset('assets/images/rossi_2.jpeg') }}" class="card-background-image" alt="2001 World Champion">
                    
                    <video autoplay loop muted playsinline class="card-background-video">
                        <source src="{{ asset('assets/videos/video_2.mp4') }}" type="video/mp4"> 
                    </video>
                    
                    <div class="card-overlay">
                        <h3>2001 (500cc) - World Champion</h3>
                        <p>Won the 500cc world title, starting an era of dominance in the premier class</p>
                        <a href="#" class="btn btn-warning btn-sm mt-3 btn-custom-card">Read more</a>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-4 col-md-4 col-12 mb-4 d-flex justify-content-center">
                <div class="cards">
                    <img src="{{ asset('assets/images/rossi_3.jpeg') }}" class="card-background-image" alt="Yamaha Era">
                    
                    <video autoplay loop muted playsinline class="card-background-video">
                        <source src="{{ asset('assets/videos/video_3.mp4') }}" type="video/mp4"> 
                    </video>
                    
                    <div class="card-overlay">
                        <h3>2004 – 2010 - Yamaha Era</h3>
                        <p>Winning numerous titles, solidifying his reputation as "The Doctor"</p>
                        <a href="#" class="btn btn-warning btn-sm mt-3 btn-custom-card">Read more</a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>
@endsection