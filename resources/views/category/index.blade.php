@extends('layout.backend')

@section('title', 'Categories')
@section('breadcrumb', 'Categories')

@section('content')
<h1>Category</h1>
<a class="btn btn-primary" href="{{ route('category.create') }}">New</a>
<br><br>

@if (Session::has('category_create'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    <strong>Success!</strong> {{ session('category_create') }}
</div>
@endif

@if (Session::has('category_update'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    <strong>Success!</strong> {{ session('category_update') }}
</div>
@endif

@if (Session::has('category_delete'))
<div class="alert alert-primary alert-dismissible fade show" role="alert">
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    <strong>Deleted!</strong> {{ session('category_delete') }}
</div>
@endif

@if (count($categories) > 0)
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>
            <td>
                <a href="{{ route('category.show', $category->id) }}">{{ $category->name }}</a>
            </td>
            <td>{{ $category->description }}</td>
            <td>
                <a class="btn btn-primary btn-sm" href="{{ route('category.edit', $category->id) }}">Edit</a>
            </td>
            <td>
                <form action="{{ route('category.delete', $category->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm delete">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<script>
    $(".delete").click(function(e) {
        e.preventDefault();
        var form = $(this).closest('form');
        if (typeof $.fn.dialog !== 'function') {
            if (confirm("Are you sure ?")) {
                form.submit();
            }
            return false;
        }
        $('<div></div>').appendTo('body')
            .html('<div><h6>Are you sure ?</h6></div>')
            .dialog({
                modal: true,
                title: 'Delete message',
                zIndex: 10000,
                autoOpen: true,
                width: 'auto',
                resizable: false,
                buttons: {
                    Yes: function() {
                        $(this).dialog('close');
                        form.submit();
                    },
                    No: function() {
                        $(this).dialog('close');
                        return false;
                    }
                },
                close: function() {
                    $(this).remove();
                }
            });
        return false;
    });
</script>
@else
<p class="text-muted">No categories found. Click <strong>New</strong> to create one.</p>
@endif
@endsection
