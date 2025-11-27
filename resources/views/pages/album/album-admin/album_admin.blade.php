@extends('layout.app')

@section('content')

<h1>Album Saya</h1>
<a href="{{ route('articles.create') }}" class="btn btn-primary mb-3">Create</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Title</th>
            <th>Content</th>
            <th>Action</th>
        </tr>
    </thead>            
    <tbody>
     

    </tbody>
</table>

@endsection
