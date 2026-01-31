<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Users</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5 bg-light table-responsive">

    <h2 class="mb-4 text-center">Registered Users</h2>
    <hr>
    <div class="container">
    <div class="mb-3 text-end">
        <a href="{{ route('home') }}" class="btn btn-primary">Back to Home</a>
        <a href="{{ route('regform') }}" class="btn btn-success">Register New User</a>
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
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Image</th>
                <th> Action </th>
            </tr>
        </thead>

        <tbody>
            @if($users->count() > 0)
                @foreach ($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? 'N/A' }}</td>
                    <td>{{ ucfirst($user->role) }}</td>
                    <td>
                        @if($user->image)
                            <img src="{{ asset('storage/'.$user->image) }}" width="60" height="60">
                        @else
                            No Image
                        @endif
                    </td>
                    <td> <a href="{{ route('edituser',$user->id)}}" class="btn btn-warning btn-sm"> Edit</a>
                    
                     <a href="{{ route('deleteuser',$user->id)}}" class="btn btn-danger btn-sm"> Delete</a></td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="6">No users found</td>
                </tr>
            @endif
        </tbody>
    </table>
    </div>  
</div> 

</body>
</html>
