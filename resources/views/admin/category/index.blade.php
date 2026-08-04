@extends('admin-layout.app')
@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3 p-4">
            <h4 class="card-title text-danger">Category List</h4>
            <a href="{{ url('/admin/category/create') }}" class="btn btn-primary">Add Category</a>
        </div>

        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <p>{{ $message }}</p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Description</th>
                <th width="250px">Action</th>
            </tr>
            @foreach ($categories as $category)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description }}</td>
                <td>
                    <a class="btn btn-primary btn-sm" href="{{ url('admin/category/'.$category->id.'/edit') }}">Edit</a>

                    <form action="{{ url('admin/category/'.$category->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('တကယ်ဖျက်မှာ သေချာလား?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
        <div class="d-flex justify-content-center mt-3">
            {{ $categories->links() }}
        </div>
    </div>

@endsection