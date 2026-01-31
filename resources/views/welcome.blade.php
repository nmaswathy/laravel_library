<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Welcome</title>
</head>
<body>

    <h1> Welcome to this Page </h1>

         <a href="{{ route('regform') }}" class="btn btn-primary">Register</a>
         <a href="{{ route('book') }}" class="btn btn btn danger"> Add Book </a>

         <a href="{{route('loginform')}}"   class="btn btn-primary">Login</a>

         <a href="{{route('dashboard')}}" class="btn btn-primary">Dashboard</a>
  
</body>
</html>