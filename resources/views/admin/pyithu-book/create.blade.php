@extends('admin-layout.app')

@section('content')
<div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm max-w-lg mx-auto" >
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"> ပြည်သူ့လက်စွဲစာစဉ် အသစ်တင်ရန်</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.pyithu-book.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label>Book Name:</label>
                                <input type="text" name="book_name" required class="form-control @error('book_name') is-invalid @enderror" value="{{ old('book_name') }}" >
                                @error('book_name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="form-group">
                                <label>Author:</label>
                                <input type="text" name="author" required class="form-control @error('author') is-invalid @enderror" value="{{ old('author') }}">
                                @error('author') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="form-group">
                                <label>Price:</label>
                                <input type="number" step="0.01" name="price" required class="form-control @error('number') is-invalid @enderror" value="{{ old('number') }}">
                                @error('price') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="form-group">
                                <label>Reference Link/Text:</label>
                                
                                <textarea name="reference" class="form-control @error('reference') is-invalid @enderror" rows="5">{{ old('reference') }}</textarea>
                                @error('reference') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="form-group">
                                <label>Book Cover Image:</label>
                                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" value="{{ old('image') }}">
                                @error('image') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="form-group">
                                <label>Created Date:</label>
                                <input type="date" name="created_date" required class="form-control @error('created_date') is-invalid @enderror" value="{{ old('created_date') }}">
                                @error('created_date') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-20">Upload </button>
                            <a href="{{ route('admin.pyithu-book.index') }}" class="btn btn-link w-20 mt-2 text-decoration-none">နောက်သို့</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection