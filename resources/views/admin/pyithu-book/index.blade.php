@extends('admin-layout.app')
@section('content')

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0 mt-3">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <h4 class="m-0 text-primary fw-bold">
                            <i class="fas fa-newspaper me-2"></i> ပြည်သူ့လက်စွဲ စာစဉ် 
                        </h4>
                        <a href="{{ route('admin.pyithu-book.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> ပို့စ်အသစ်တင်ရန်
                        </a>
                    </div>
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
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-danger text-secondary">
                                    <tr>
                                        <th class="ps-4" style="width: 80px;">#</th>
                                        <th>Image</th>
                                        <th>Book Name</th>
                                        <th>Author</th>
                                        <th>Price</th>
                                        <th>Reference</th>
                                        <th>Created Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($books as $book)
                                    <tr>
                                        <td></td>
                                        <td>
                                            @if($book->image)
                                                <img src="{{ asset('storage/' . $book->image) }}" width="50">
                                            @else
                                                No Image
                                            @endif
                                        </td>
                                        <td class="text-start">{{ Str::limit($book->book_name, 30) }}</td>
                                        <td class="text-start">{{ $book->author }}</td>
                                        <td class="text-start">{{ $book->price }} MMK</td>
                                        <td class="text-start">{{ Str::limit($book->reference, 50) }}</td>
                                        <td>{{ $book->created_date }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.pyithu-book.edit', $book->id) }}" class="btn btn-light btn-sm text-warning">ပြင်ဆင်ရန် </a>
                                                <form action="{{ url('admin/pyithu-book/destroy', $book->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" onclick="return confirm('သေချာပါသလား?')" class="btn btn-light btn-sm text-danger">ဖျတ်ရန် </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{ $books->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection