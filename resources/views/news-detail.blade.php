@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="row">
        <div class="col-sm col-md-8">
            <a href="{{ url('/news') }}" class="btn btn-outline-secondary btn-sm mb-3">⬅ နောက်သို့ ပြန်သွားမည်</a>
        
            <div class="card shadow-sm border-0">
                @if($news->feature_image)
                    <img src="{{ asset('storage/' . $news->feature_image) }}" class="card-img-top" alt="Feature Image" style="max-height: 500px; object-fit: cover;">
                @endif
                
                <div class="card-body p-5">
                    <div class="meta-info ">
                        <span><i class="fa-regular fa-clock"></i> {{ $news->created_at->format('d-M-Y') }}</span>
                        <span><i class="fa-regular fa-bookmark"></i> {{ $news->category->name }} </span>
                        <span><i class="fa-solid fa-user"></i> SPBM</span>
                    </div>
                    <h1 class="fw-bold mb-4">{{ $news->title }}</h1>
                    
                    <div class="fs-5 text-justify" style="line-height: 1.8;">
                        {!! nl2br(e($news->body)) !!}
                    </div>

                    @if($news->image_gallery)
                        <h4 class="mt-5 mb-3 fw-bold">ဆက်စပ် ဓာတ်ပုံများ</h4>
                        <div class="row g-2">
                            @foreach($news->image_gallery as $image)
                                <div class="col-md-6">
                                    <img src="{{ asset('storage/' . $image) }}" class="img-fluid rounded shadow-sm" alt="Gallery Image">
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>
            </div>
        </div>

        <div class="col-sm col-md-4">
            @include("sides-bar/sidebar-news")
        </div>
    </div>
        
</div>
@endsection