@extends('admin-layout.app')
@section('content')
    <div class="container mt-2">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>အောင်မြင်ပါသည်!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                မှားယွင်းမှုများ ရှိနေပါသည်။ ကျေးဇူးပြု၍ ပြန်လည်စစ်ဆေးပါ။
            </div>
        @endif 

        <div class="card shadow-sm">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">Photo News စာရင်း</h2>
                    <a href="{{ route('admin.photo-news.create') }}" class="btn btn-success">+ အသစ်တင်မည်</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered mb-0 text-center align-middle">
                    <thead class="table-danger">
                        <tr>
                            <th>No</th>
                            <th>Title</th>
                            <th>Photos Count</th>
                            <th>Preview</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($photoNews as $news)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-start">{{ $news->title }}</td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $news->image_gallery ? count($news->image_gallery) : 0 }} ပုံ
                                    </span>
                                </td>
                                <td>
                                    @if($news->image_gallery && count($news->image_gallery) > 0)
                                        <img src="{{ asset('storage/' . $news->image_gallery[0]) }}" class="rounded" width="60" height="40" style="object-fit: cover;" alt="preview">
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.photo-news.edit', $news->id) }}" class="btn btn-light btn-sm text-warning">ပြင်ဆင်ရန် </a>
                                    <form action="{{ url('admin/photo-news/destroy', $news->id) }}" method="POST" class="d-inline" onsubmit="return confirm('တကယ်ဖျက်မှာလား?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light btn-sm text-danger">ဖျတ်ရန် </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Data မရှိသေးပါ။</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-3 d-flex justify-content-center">
            {{ $photoNews->links() }}
        </div>
    </div>

@endsection