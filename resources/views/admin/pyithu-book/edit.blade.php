@extends('admin-layout.app')
@section('content')
<div class="container mt-5">
        
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between ">
                <h4 class="mb-0"> ပြည်သူ့လက်စွဲ စာစဉ် ပြင်ဆင်ရန်  (Edit Post)</h4>
                <a href="{{ route('admin.pyithu-book.index') }}" class="btn btn-light btn-sm">နောက်သို့</a>
                    
            </div>
            
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        အောက်ပါအချက်အလက်များကို မှန်ကန်စွာ ပြန်လည်ဖြည့်စွက်ပေးပါ။
                    </div>
                @endif

                <form action="{{ route('admin.pyithu-book.update', $pyithuBook->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Book Name: </label>
                        <input type="text" name="book_name" class="form-control @error('title') is-invalid @enderror" value="{{ old('book_name', $pyithuBook->book_name) }}">
                        @error('book_name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Author:</label>
                        <input type="text" name="author" required class="form-control @error('author') is-invalid @enderror" value="{{ old('author' , $pyithuBook->author ) }}">
                        @error('author') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="form-group">
                        <label>Price:</label>
                        <input type="number" step="0.01" name="price" required class="form-control @error('number') is-invalid @enderror" value="{{ old('price', $pyithuBook->price ) }}">
                        @error('price') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="form-group">
                        <label>Reference Link/Text:</label>
                        
                        <textarea name="reference" class="form-control @error('reference') is-invalid @enderror" rows="5">{{ old('reference' , $pyithuBook->reference) }}</textarea>
                        @error('reference') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="form-group">
                        <label>Book Cover Image:</label>
                        
                        @if($pyithuBook->image)
                            <img src="{{ asset('storage/' . $pyithuBook->image) }}" width="100"><br>
                        @endif
                        <input type="file" name="image">
                        <small class="text-muted text-danger">သတိပြုရန် - ပုံအသစ်ရွေးချယ်ပါက လက်ရှိပုံအဟောင်းများ အားလုံးပျက်သွားပါမည်။ (မပြောင်းလိုပါက အလွတ်ထားခဲ့ပါ)</small>
                        @error('image') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="form-group">
                        <label>Created Date:</label>
                        <input type="date" name="created_date" required class="form-control @error('created_date') is-invalid @enderror" value="{{ old('created_date',$pyithuBook->created_date) }}">
                        @error('created_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-20">Update </button>
                    <a href="{{ route('admin.pyithu-book.index') }}" class="btn btn-link w-20 mt-2 text-decoration-none">နောက်သို့</a>
                    
                </form>
            </div>
        </div>
    </div>
@endsection