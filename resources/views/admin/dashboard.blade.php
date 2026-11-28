@extends('layouts.main')

@section('container')
<div class="container py-5">
    <h2>Admin Dashboard</h2>
    <p>Welcome, {{ Auth::user()->name }}!</p>

    <p>You are logged in as an administrator.</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
</div>
@endsection

{{-- 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Klinik Prestasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>


</body>
</html> --}}
