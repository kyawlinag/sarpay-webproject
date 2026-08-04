@extends('admin-layout.app')

@section('content')

<div class="container my-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"> လစဉ်ပေးပို့သော စာအုပ်  အသစ်ထည့်သွင်းရန်</h5>
                <a href="{{ route('admin.monthly_book.index') }}" class="btn btn-sm btn-light">နောက်သို့ပြန်သွားရန်</a>
            </div>
            <div class="card-body">
                
                {{-- Error validation alerts --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.monthly_book.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">စာအုပ်အမည်</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">စာရေးသူ </label>
                            <input type="text" name="author" class="form-control @error('name') is-invalid @enderror" value="{{ old('author') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="row">

                        
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"> အညွှန်း </label>
                            <textarea name="reference" class="form-control @error('reference') is-invalid @enderror" rows="5">{{ old('reference') }}</textarea>
                                @error('reference') <small class="text-danger">{{ $message }}</small> @enderror
                            
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">ထုတ်ဝေသည့် ရက်စွဲ</label>
                            <input type="date" name="created_date" class="form-control @error('created_date') is-invalid @enderror" value="{{ old('created_date') }}" required>
                            @error('created_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ဈေးနှုန်း (MMK)</label>
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" required>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">မျက်နှာဖုံး ဓာတ်ပုံ (Image)</label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success px-4">သိမ်းဆည်းမည်</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection