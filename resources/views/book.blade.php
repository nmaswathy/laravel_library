<!DOCTYPE html>
<html>

<head>
    <title>Add Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>



    <div class="container col-md-12 mt-5 ">
        <div class="row justify-content-center">
            <div class="col-md-6 mt-3">

                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h4>Add New Book</h4>
                        <hr>
                        <a href="{{ route('home') }}" class="btn btn-light btn-sm float-start">Back</a>
                        <a href="{{ route('bookview') }}" class="btn btn-light btn-sm float-end">View Books</a>
                         <hr>

                    </div>
                  

                    < @if(session('success')) <div class="alert alert-success">{{ session('success') }}
                </div>
                @endif

                <form action="{{ route('add.book') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="mb-2">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Author</label>
                        <input type="text" name="author" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>ISBN</label>
                        <input type="text" name="isbn" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Category</label>
                        <input type="text" name="category" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Language</label>
                        <input type="text" name="language" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="1">
                    </div>

                    <div class="mb-2">
                        <label>Book Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                        <button class="btn btn-primary btn-sm  ">Save Book</button>

                   
                </form>
            </div>
        </div>      

    

</body>

</html>