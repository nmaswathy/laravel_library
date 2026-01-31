<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Edit User</h3>

<form action="{{ route('updateuser', $user->id) }}" method="POST">
    @csrf
  
    @method('PUT')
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
        <label>Name</label>
        <input type="text" name="name" value="{{ $user->name }}" class="form-control">
    </div>

    <div class="mb-2">
        <label>Email</label>
        <input type="email" name="email" value="{{ $user->email }}" class="form-control">
    </div>
    <input type ="hidden" name="id" value="{{ $user->id }}">

    <div class="mb-2">
        <label>Phone</label>
        <input type="text" name="phone" value="{{ $user->phone }}" class="form-control">
    </div>

    <div class="mb-2">
        <label>Role</label>
        <select name="role" class="form-control">
            <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
            <option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
        </select>
    </div>

    <!-- <div class="mb-2">
        <label>Password (optional)</label>
        <input type="password" name="password" class="form-control">
    </div> -->

    <button class="btn btn-success">Update</button>
    <a href="{{ route('view.users') }}" class="btn btn-secondary">Cancel</a>
</form>

</body>
</html>
