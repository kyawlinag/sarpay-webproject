@extends('admin-layout.app')

@section('content')
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="card shadow-sm border-0">
                    <!-- Card Header -->
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <h4 class="m-0 text-warning fw-bold">
                            <i class="fas fa-edit me-2"></i> ပို့စ် ပြင်ဆင်ရန် (Edit Post)
                        </h4>
                        <a href="{{ route('admin.swaeson.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> နောက်သို့ပြန်သွားရန်
                        </a>
                    </div>
                    
                    <div class="card-body p-4">
                        <form action="{{ route('admin.swaeson.update', $swaesonPost->id ) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Title Input -->
                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold text-secondary">ခေါင်းစဉ် (Title) <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="title" 
                                       id="title" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       value="{{ old('title', $swaesonPost->title) }}" 
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Body Input -->
                            <div class="mb-3">
                                <label for="body" class="form-label fw-semibold text-secondary">အကြောင်းအရာ (Body Content) <span class="text-danger">*</span></label>
                                <textarea name="body" 
                                          id="body" 
                                          class="form-control @error('body') is-invalid @enderror" 
                                          rows="6" 
                                          required>{{ old('body', $swaesonPost->body) }}</textarea>
                                @error('body')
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
                                @if($swaesonPost->image)
                                    <div class="mt-3">
                                        <p class="mb-1 small fw-bold text-muted">လက်ရှိတင်ထားသောပုံ -</p>
                                        <img src="{{ asset('storage/' . $swaesonPost->image) }}" 
                                             alt="Current Image" 
                                             class="img-thumbnail rounded shadow-sm" 
                                             style="max-width: 150px; height: auto; object-fit: cover;">
                                    </div>
                                @endif
                            </div>

                            <!-- PDF Upload & Link -->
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
                                @if($swaesonPost->pdf)
                                    <div class="mt-3">
                                        <p class="mb-1 small fw-bold text-muted">လက်ရှိတင်ထားသော PDF -</p>
                                        <a href="{{ asset('storage/' . $swaesonPost->pdf) }}" 
                                           target="_blank" 
                                           class="btn btn-outline-danger btn-sm rounded-pill">
                                            <i class="fas fa-file-pdf me-1"></i> View Current PDF
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <!-- Created Date Input -->
                            <div class="mb-4">
                                <label for="created_date" class="form-label fw-semibold text-secondary">ဖန်တီးသည့်ရက်စွဲ (Created Date)</label>
                                <input type="date" 
                                       name="created_date" 
                                       id="created_date" 
                                       class="form-control @error('created_date') is-invalid @enderror" 
                                       value="{{ old('created_date', $swaesonPost->created_date) }}">
                                       {{ $swaesonPost->created_date }}
                                @error('created_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-3">
                                <a href="{{ route('admin.swaeson.index') }}" class="btn btn-light px-4 me-md-2">မလုပ်တော့ပါ</a>
                                <button type="submit" class="btn btn-warning px-4 text-dark fw-bold">
                                    <i class="fas fa-save me-1"></i> ပြင်ဆင်ချက်များသိမ်းမည်
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection