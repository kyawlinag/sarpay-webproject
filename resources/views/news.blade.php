@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center news-header">
            <div class="main-title">သတင်းကဏ္ဍ</div>
            <div class="breadcrumb-custom">
                <a href="#">ပင်မစာမျက်နှာ</a> &gt; <span class="active">သတင်းကဏ္ဍ</span>
            </div>
        </div>
        <!-- <div class="row mt-5 mb-3" >
                <div class="col-12 col-sm-12 col-md-4 logo">
                    <h4> သတင်းကဏ္ဍ </h4>
                </div>
                <nav class="col-12 col-sm-12 col-md-8 breadcrumb-nav">
                    <ul>
                        <li><a href="#">ပင်မစာမျက်နှာ</a></li>
                        <li><i class="bi bi-chevron-right"></i></li>
                        <li><a href="#" class="current-page"> သတင်းကဏ္ဍ </a></li>
                    </ul>
                </nav>
        </div> -->
        <div class="row g-4">
        
            <div class="col-md-8">
                <div class="news-container">
                    @forelse($latestNews as $news)
                    <div class="row g-3">
                        <div class="col-md-5">
                            <img src="{{ asset('storage/' . $news->feature_image) }}" alt="Meeting Image" class="img-fluid rounded w-100" style="height: 200px; object-fit: cover;">
                        </div>
                        
                        <div class="col-md-7 d-flex flex-column justify-content-between">
                            <div>
                                <a href="{{ route('news.detail', $news->id) }}" class="text-decoration-none">
                                    <h2 class="news-heading"> {{ $news->title }} </h2>
                                </a>
                                
                                <div class="meta-info ">
                                    <span><i class="fa-regular fa-clock"></i> {{ $news->created_at->format('d-M-Y') }}</span>
                                    <span><i class="fa-regular fa-bookmark"></i> {{ $news->category->name }} </span>
                                    <span><i class="fa-solid fa-user"></i> SPBM</span>
                                </div>
                                
                                <p class="news-body">
                                    {{ Str::limit($news->body, 150) }}
                                </p>
                            </div>
                        </div>
                    </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-warning">လက်ရှိတွင် သတင်းများ မရှိသေးပါ။</div>
                        </div>
                    @endforelse
                    <div class="d-flex justify-content-center">
                        {{ $latestNews->links() }}
                    </div>
                </div>
            </div>

            <!-- for side bar -->
                <div class="col-md-4">
                    @include("sides-bar/sidebar-news")
                </div>

        </div>


    </div>

@endsection
