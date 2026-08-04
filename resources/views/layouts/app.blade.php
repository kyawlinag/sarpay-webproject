<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- <link rel="shortcut icon" href="https://sarpaybeikman-pol.gov.mm/favicon.ico" > -->

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <!-- for font-awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"  crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- for bootstrap -->
        <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous"> -->
        <!-- for slider progress -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
    
        
        <!-- End for bootstrap -->
        <!-- Scripts -->
        @vite([
            'resources/css/custom.css',
            'resources/css/bootstrap.min.css',
            'resources/css/app.css',
            'resources/js/app.js'
        ])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        @if(Auth::check())
        <x-banner />

        <div class="min-h-screen bg-gray-100">
            @livewire('navigation-menu')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            
        </div>

        @stack('modals')

        @livewireScripts
        @else
        <div class="container-fluid main-body">
            <div class="row border-bottom mb-3">
              @include('layouts.top-navigation')  
            </div>
            
            <div class="row">
              @include('layouts.logo')  
            </div>
            <div class="row header-row sticky-top" style="z-index: 1030;">
              @include('layouts.header')  
            </div>
            
            <main>
                @yield('content')
            </main>
            @include('layouts.footer')
        </div>
           
        @endif


        <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"  crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <!-- for slider progress -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            
            document.addEventListener("DOMContentLoaded", function () {
                const slideDuration = 5000; // Time frame per slide (5 seconds)
                const progressBar = document.getElementById("progressBar");
                const carouselEl = document.getElementById("timedCarousel");
                const thumbItems = document.querySelectorAll(".thumb-item");
                const gallerySlider = document.getElementById("thumbGallery");
                
                const carousel = new bootstrap.Carousel(carouselEl, {
                    ride: false,
                    wrap: true
                });

                let slideTimer;

                // Manages the progress bar movement and automated intervals
                function startProgressBar() {
                    progressBar.style.transition = "none";
                    progressBar.style.width = "0%";
                    
                    progressBar.offsetHeight; // Force browser reflow layout check

                    progressBar.style.transition = `width ${slideDuration}ms linear`;
                    progressBar.style.width = "100%";

                    clearTimeout(slideTimer);
                    slideTimer = setTimeout(() => {
                    carousel.next();
                    }, slideDuration);
                }

                // Synchronize the gallery state when the active item shifts
                function updateActiveThumbnail(activeIndex) {
                    thumbItems.forEach((thumb, idx) => {
                    if (idx === activeIndex) {
                        thumb.classList.add("active-thumb");
                        
                        // Auto-scroll the gallery slider container if items exceed horizontal view space
                        gallerySlider.scrollTo({
                        left: thumb.offsetLeft - gallerySlider.offsetWidth / 2 + thumb.offsetWidth / 2,
                        behavior: 'smooth'
                        });
                    } else {
                        thumb.classList.remove("active-thumb");
                    }
                    });
                }

                // Event listener: Activates right when a new slide begins moving
                carouselEl.addEventListener('slide.bs.carousel', function (e) {
                    startProgressBar();
                    updateActiveThumbnail(e.to); // 'e.to' provides the index destination slide
                });

                // Event listener: Click handles on the bottom gallery items to switch main slide
                thumbItems.forEach(thumb => {
                    thumb.addEventListener("click", function () {
                    const targetIndex = parseInt(this.getAttribute("data-slide-index"));
                    carousel.to(targetIndex); // Tells Bootstrap Carousel to jump instantly
                    });
                });

                // Initialize on load
                startProgressBar();
            });

            // Simple Horizontal Scroll Control function for slider navigation arrows
            function scrollSlider(scrollOffset) {
                const track = document.getElementById("galleryTrack");
                track.scrollBy({
                left: scrollOffset,
                behavior: 'smooth'
                });
            }

            // Intercepting initialization hook for handling Bootstrap Modal content injection
            const previewModal = document.getElementById('previewModal');
            if (previewModal) {
                previewModal.addEventListener('show.bs.modal', function (event) {
                // Button/Card element that triggered the modal opening sequences
                const triggeredCard = event.relatedTarget;
                
                // Extract custom dataset values bound directly inside the HTML cards markup
                const imageSrcUrl = triggeredCard.getAttribute('data-img');
                const captionText = triggeredCard.getAttribute('data-caption');
                
                // Select modal inner component destinations 
                const modalImage = document.getElementById('modalTargetImg');
                const modalCaption = document.getElementById('modalTargetCaption');
                
                // Inject source text and URLs directly to refresh view window
                modalImage.src = imageSrcUrl;
                modalCaption.textContent = captionText;
                });
            }
        </script>
    </body>
</html>
