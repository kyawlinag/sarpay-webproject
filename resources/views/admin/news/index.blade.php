@extends('admin-layout.app')
@section('content')
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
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
      
      <!-- end for search -->
      
      <div class="container mt-5">
        
        <div class="card shadow">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold" >သတင်းများ (News & Articles)</h2>
                    <a href="{{ route('admin.news.create') }}" class="btn btn-success">+ သတင်းအသစ်တင်မည်</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.news.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        
                        <div class="col-md-4">
                            <label class="form-label">ခေါင်းစဉ်ဖြင့် ရှာရန်</label>
                            <input type="text" name="title" class="form-control" value="{{ request('title') }}" placeholder="ခေါင်းစဉ် ရိုက်ထည့်ပါ...">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Category ဖြင့် ရွေးရန်</label>
                            <select name="category_id" class="form-select">
                                <option value="">-- အားလုံး --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">ရှာဖွေမည်</button>
                            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 text-center align-middle">
                        <thead class="table-danger">
                            <tr>
                                <th>No</th>
                                <th>Feature Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Published Date</th>
                                <th width="200px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($posts as $post)
                                <tr>
                                    <td>{{ $loop->iteration + $posts->firstItem() - 1 }}</td>
                                    
                                    <td>
                                        @if($post->feature_image)
                                            <img src="{{ asset('storage/' . $post->feature_image) }}" alt="image" width="70" class="rounded">
                                        @else
                                            <span class="badge bg-secondary">No Image</span>
                                        @endif
                                    </td>
                                    
                                    <td class="text-start">{{ Str::limit($post->title, 50) }}</td>
                                    <td><span class="badge bg-info text-dark">{{ $post->category->name ?? 'N/A' }}</span></td>
                                    <td>{{ $post->created_at->format('d-M-Y') }}</td>
                                    
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.news.edit', $post->id) }}" class="btn btn-light btn-sm text-warning"> ပြင်ဆင်ရန် </a>
                                            
                                            <form action="#" method="POST" onsubmit="return confirm('ဒီသတင်းကို တကယ်ဖျက်မှာ သေချာလား?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-light btn-sm text-danger" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">ဖျတ်ရန် </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-danger py-3">သတင်းများ မရှိသေးပါ (သို့မဟုတ်) ရှာဖွေမှု ရလဒ် မတွေ့ပါ။</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <div class="mt-4 d-flex justify-content-center">
            {{ $posts->links() }}
        </div>

    </div>

      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
@endsection