@extends('admin-layout.app')
@section('content')

<div class="container mt-5">
        <div class="card shadow-sm max-w-lg mx-auto" >
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Photo News အသစ်တင်ရန်</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.photo-news.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">ခေါင်းစဉ် (Title)</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="ခေါင်းစဉ် ရိုက်ထည့်ပါ">
                        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">ဓာတ်ပုံများ ရွေးချယ်ပါ (Multiple Images)</label>
                        <input type="file" name="image_gallery[]" class="form-control @error('image_gallery') is-invalid @enderror" multiple accept="image/*">
                        <small class="text-muted">ပုံတစ်ပုံထက်ပို၍ ရွေးချယ်နိုင်ပါသည်။</small>
                        @error('image_gallery') <div class="text-danger mt-1"><small>{{ $message }}</small></div> @enderror
                        @error('image_gallery.*') <div class="text-danger mt-1"><small>{{ $message }}</small></div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-20">Upload Photo News</button>
                    <a href="{{ route('admin.photo-news.index') }}" class="btn btn-link w-20 mt-2 text-decoration-none">နောက်သို့</a>
                </form>
            </div>
        </div>
    </div>

@endsection