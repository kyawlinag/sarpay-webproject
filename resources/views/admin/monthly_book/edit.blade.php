@extends('admin-layout.app')

@section('content')
<div class="container" >
    <div class="row">
        <div class="col-sm-12">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">အချက်အလက် ပြင်ဆင်ရန်</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.monthly_book.update', $monthlyBook->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"> အမည် </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $monthlyBook->name) }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"> စာရေးသူ  </label>
                                <input type="text" class="form-control @error('author') is-invalid @enderror" id="name" name="author" value="{{ old('author', $monthlyBook->author) }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"> တန်ဖိုး  </label>
                                <input type="text" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $monthlyBook->price) }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="reference" class="form-label fw-bold">အညွှန်း </label>
                                <textarea class="form-control @error('reference') is-invalid @enderror" id="reference" name="reference" rows="3">{{ old('reference', $monthlyBook->reference) }}</textarea>
                                @error('reference')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ထုတ်ဝေသည့် ရက်စွဲ</label>
                                <input type="date" name="created_date" class="form-control @error('created_date') is-invalid @enderror" value="{{ old('created_date', $monthlyBook->created_date) }}" required>
                                @error('created_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3"> 
                                <label for="image" class="form-label fw-semibold text-secondary">ဓါတ်ပုံအသစ်လဲရန် (Image)</label>
                                <input type="file" 
                                       name="image" 
                                       id="image" 
                                       class="form-control @error('image') is-invalid @enderror" 
                                       accept="image/*">
                                <small class="text-muted d-block mt-1">ဓါတ်ပုံအသစ်မတင်ပါက ယခင်ပုံဟောင်းအတိုင်း ရှိနေပါမည်။ (Max: 2MB)</small>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <!-- ပြင်ဆင်နေချိန်မှာ လက်ရှိပုံဟောင်းကို ပြသပေးခြင်း -->
                                @if($monthlyBook->image)
                                    <div class="mt-3">
                                        <p class="mb-1 small fw-bold text-muted">လက်ရှိတင်ထားသောပုံ -</p>
                                        <img src="{{ asset('storage/' . $monthlyBook->image) }}" 
                                             alt="Current Image" 
                                             class="img-thumbnail rounded shadow-sm" 
                                             style="max-width: 150px; height: auto; object-fit: cover;">
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning flex-grow-1">ပြင်ဆင်ချက်သိမ်းမည်</button>
                            <a href="{{ route('admin.monthly_book.index') }}" class="btn btn-secondary">နောက်သို့</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection