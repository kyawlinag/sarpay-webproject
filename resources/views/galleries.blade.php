@extends('layouts.app')

@section('content')
    <div class="container mt-3">
    <div class="d-flex justify-content-between align-items-center news-header">
        <div class="main-title">ဓာတ်ပုံကဏ္ဍ </div>
        <div class="breadcrumb-custom">
            <a href="#">ပင်မစာမျက်နှာ</a> &gt; <span class="active"> ဓာတ်ပုံကဏ္ဍ </span>
        </div>
    </div>
    <hr>

    <main class="container">
        <section class="gallery-section">
            @forelse($photoNews as $pNews)
                <h2 class="gallery-title p-0 mt-4">{{ $pNews->title }}</h2>
                
                <div class="row">
                    @if($pNews->image_gallery)
                        @foreach($pNews->image_gallery as $index => $image)
                        <div class="col-sm-6 col-md-4 col-lg-3 mt-3">
                            <div class="gallery-card">
                                
                                <div class="img-container" 
                                     data-bs-toggle="modal" 
                                     data-bs-target="#galleryModal{{ $pNews->id }}" 
                                     data-slide-index="{{ $index }}" 
                                     data-carousel-id="carousel{{ $pNews->id }}"
                                     style="cursor: pointer;">
                                    
                                    <div class="row g-2">
                                        <div class="col-md-12">
                                            <img src="{{ asset('storage/' . $image) }}" class="img-fluid rounded shadow-sm" alt="Gallery Image" style="object-fit: cover; height: 200px; width: 100%;">
                                        </div>
                                    </div>
                                    
                                    <div class="hover-overlay"><span>🔍 View</span></div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>

                <div class="modal fade" id="galleryModal{{ $pNews->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content bg-dark border-0">
                            <div class="modal-header border-0 position-absolute top-0 end-0 z-3">
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                
                                <div id="carousel{{ $pNews->id }}" class="carousel slide" data-bs-ride="false">
                                    <div class="carousel-inner">
                                        @if($pNews->image_gallery)
                                            @foreach($pNews->image_gallery as $idx => $img)
                                                <div class="carousel-item {{ $idx == 0 ? 'active' : '' }}">
                                                    <img src="{{ asset('storage/' . $img) }}" class="d-block w-100" alt="Image {{ $idx }}">
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>

                                    <button class="carousel-control-prev" type="button" data-bs-target="#carousel{{ $pNews->id }}" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#carousel{{ $pNews->id }}" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="alert alert-warning">လက်ရှိတွင် သတင်းများ မရှိသေးပါ။</div>
                </div>
            @endforelse
        </section>
    </main>

    <hr class="mt-5">
    
    <div class="d-flex justify-content-center mt-5 mb-5">
        {{ $photoNews->links() }}
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var galleryModals = document.querySelectorAll('.modal');
        
        galleryModals.forEach(function(modal) {
            modal.addEventListener('show.bs.modal', function (event) {
                // Modal ကို Trigger လုပ်လိုက်သော (နှိပ်လိုက်သော) Element
                var button = event.relatedTarget; 
                
                // Element မှ index နှင့် carousel ID များကို ယူခြင်း
                var slideIndex = button.getAttribute('data-slide-index');
                var carouselId = button.getAttribute('data-carousel-id');
                
                if(slideIndex !== null && carouselId) {
                    var myCarousel = document.getElementById(carouselId);
                    
                    // Bootstrap API ကို သုံး၍ သက်ဆိုင်ရာပုံသို့ တိုက်ရိုက် Slide လုပ်ခြင်း
                    var carousel = bootstrap.Carousel.getOrCreateInstance(myCarousel);
                    carousel.to(parseInt(slideIndex));
                }
            });
        });
    });
</script>

@endsection
