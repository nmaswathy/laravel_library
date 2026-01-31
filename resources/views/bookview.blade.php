<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Users</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5 bg-light table-responsive">

    <h2 class="mb-4 text-center">Books List</h2>
    <hr>
    <div class="container">
    <div class="mb-3 text-end">
        <a href="{{ route('home') }}" class="btn btn-primary">Back to Home</a>
        <a href="{{ route('regform'
        ) }}" class="btn btn-success">Add New Book</a>
        <hr> 
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>title</th>
                <th>author</th>
                <th>isbn</th>
                <th>category</th>
                <th>language</th>
                <th> image </th>
                <th> quantity </th> 
                 <th>Available Quantity</th>
                <th> Action </th>
            </tr>
        </thead>

        <tbody>
            @if($books->count() > 0)
                @foreach ($books as $book)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->isbn }}</td>
                    <td>{{ ucfirst($book->category) }}</td>
                    <td>
                        @if($book->image)
                            <img src="{{ asset('storage/'.$book->image) }}" width="60" height="60">
                        @else
                            No Image
                        @endif
                    </td>
                    <!-- <td> <a href="{{ route('bookedit',$book->id)}}" class="btn btn-warning btn-sm"> Edit</a>
                    
                     <a href="{{ route('bookdelete',$book->id)}}" class="btn btn-danger btn-sm"> Delete</a></td> -->
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="6">No books found</td>
                </tr>
            @endif
        </tbody>
    </table>
    </div>  
</div> 

</body>
</html>


