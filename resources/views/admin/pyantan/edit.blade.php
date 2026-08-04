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
                    <form action="{{ route('admin.pyantan.update', $pyantan->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">အမည် <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $pyantan->name) }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="reference" class="form-label fw-bold">ကိုးကား</label>
                            <textarea class="form-control @error('reference') is-invalid @enderror" id="reference" name="reference" rows="3">{{ old('reference', $pyantan->reference) }}</textarea>
                            @error('reference')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Image Upload & Preview -->
                            <div class="mb-4 bg-light p-3 rounded border">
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
                                @if($pyantan->image)
                                    <div class="mt-3">
                                        <p class="mb-1 small fw-bold text-muted">လက်ရှိတင်ထားသောပုံ -</p>
                                        <img src="{{ asset('storage/' . $pyantan->image) }}" 
                                             alt="Current Image" 
                                             class="img-thumbnail rounded shadow-sm" 
                                             style="max-width: 150px; height: auto; object-fit: cover;">
                                    </div>
                                @endif
                            </div>

                        <div class="mb-4 bg-light p-3 rounded border">
                                <label for="pdf" class="form-label fw-semibold text-secondary">PDF ဖိုင်အသစ်လဲရန် (PDF File)</label>
                                <input type="file" 
                                       name="pdf" 
                                       id="pdf" 
                                       class="form-control @error('pdf') is-invalid @enderror" 
                                       accept=".pdf">
                                <small class="text-muted d-block mt-1">ဖိုင်အသစ်မပြောင်းပါက ယခင်ဖိုင်ဟောင်းအတိုင်း ရှိနေပါမည်။ (Max: 10MB)</small>
                                @error('pdf')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <!-- ပြင်ဆင်နေချိန်မှာ လက်ရှိ PDF ဖိုင်ဟောင်းကို ပြသပေးခြင်း -->
                                @if($pyantan->pdf)
                                    <div class="mt-3">
                                        <p class="mb-1 small fw-bold text-muted">လက်ရှိတင်ထားသော PDF -</p>
                                        <a href="{{ asset('storage/' . $pyantan->pdf) }}" 
                                           target="_blank" 
                                           class="btn btn-outline-danger btn-sm rounded-pill">
                                            <i class="fas fa-file-pdf me-1"></i> View Current PDF
                                        </a>
                                    </div>
                                @endif
                            </div>

                        <div class="mb-4">
                            <label for="created_date" class="form-label fw-bold">ရက်စွဲ <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('created_date') is-invalid @enderror" id="created_date" name="created_date" value="{{ old('created_date', $pyantan->created_date) }}">
                            @error('created_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning flex-grow-1">ပြင်ဆင်ချက်သိမ်းမည်</button>
                            <a href="{{ route('admin.pyantan.index') }}" class="btn btn-secondary">နောက်သို့</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection