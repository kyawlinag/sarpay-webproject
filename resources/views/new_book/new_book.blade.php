@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center news-header">
            <div class="main-title"> အသစ်ထွက်ရှိသော စာအုပ်များ </div>
            <div class="breadcrumb-custom">
                <a href="#">ပင်မစာမျက်နှာ</a> 
                &gt; <span class="active"> အသစ်ထွက်ရှိသော စာအုပ်များ </span>
            </div>
        </div>
        <hr>

        <div class="row mt-2">
            <div class="col-md-8">
                <div class="news-container">
                @forelse($newBook as $book)
                    <div class="row mt-4">
                        <div class="col col-md-4">
                            @if($book->image)
                                <img src="{{ asset('storage/' . $book->image) }}" alt="Meeting Image" class="img-fluid rounded w-100" style="height: 200px; object-fit: cover;">
                            @else
                                <span class="text-muted">ပုံမရှိပါ</span>
                            @endif
                        </div>
                        <div class="col col-md-8">
                            <h4 class="photo-news-title">{{ $book->name }}</h4>
                            <p class="article-text mt-3">
                                စာရေးသူ  - {{ $book->author }}
                            </p>
                            <p class="article-text mt-3">
                                တန်ဖိုး - {{ $book->price }} ကျပ်
                            </p>
                            <p class="article-text mt-3 text-justify">
                                {{ Str::limit($book->reference, 150) }}
                            </p>
                            <a href="{{ route('new_book.detail', $book->id) }}" type="button" class="detail-read float-end mt-3">အသေးစိတ်ကြည့်ရှူရန် <i class="bi bi-chevron-double-right"></i></a>
                        </div>
                        <hr class="mt-4">
                    </div> 
                @empty
                <div class="col-8">
                    <div class="alert alert-warning">လက်ရှိတွင် သတင်းများ မရှိသေးပါ။</div>
                </div>
                @endforelse

                <div class="d-flex justify-content-center">
                    {{ $newBook->links() }}
                </div>

                </div>
                
                
                
            </div>

            <!-- for side bar -->
            <div class="col-md-4">
                @include("sides-bar/sidebar-home")
            </div>
        </div>



    </div>

@endsection
