@extends('admin-layout.app')
@section('content')
    <div class="container mt-5">
        <div class="card shadow-sm mx-auto" >
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Photo News ပြင်ဆင်ရန်</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.photo-news.update', $photoNews->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">ခေါင်းစဉ် (Title)</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $photoNews->title) }}">
                        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">လက်ရှိ ဓာတ်ပုံများ</label>
                        <div class="d-flex flex-wrap gap-2 p-3 bg-light border rounded">
                            @if($photoNews->image_gallery)
                                @foreach($photoNews->image_gallery as $image)
                                    <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;" alt="img">
                                @endforeach
                            @else
                                <span class="text-muted small">ဓာတ်ပုံများ မရှိပါ</span>
                            @endif
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">ဓာတ်ပုံအသစ်များ ပြောင်းတင်ရန် (Optional)</label>
                        <input type="file" name="image_gallery[]" class="form-control @error('image_gallery.*') is-invalid @enderror" multiple accept="image/*">
                        <small class="text-muted text-danger">သတိပြုရန် - ပုံအသစ်ရွေးချယ်ပါက လက်ရှိပုံအဟောင်းများ အားလုံးပျက်သွားပါမည်။ (မပြောင်းလိုပါက အလွတ်ထားခဲ့ပါ)</small>
                        @error('image_gallery.*') <div class="text-danger mt-1"><small>{{ $message }}</small></div> @enderror
                    </div>

                    <button type="submit" class="btn btn-warning w-20 text-dark fw-bold">Update Photo News</button>
                    <a href="{{ route('admin.photo-news.index') }}" class="btn btn-link w-20 mt-2 text-decoration-none">နောက်သို့</a>
                </form>
            </div>
        </div>
    </div>
@endsection