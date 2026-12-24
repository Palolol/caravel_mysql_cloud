@extends('layout.backend')

@section('title', 'Category Details')
@section('breadcrumb', 'Category Details')

@section('content')
    <h1>Category Details</h1>

    <table class="table table-bordered mt-3">
        <tr>
            <th style="width: 180px;">ID</th>
            <td>{{ $category->id }}</td>
        </tr>
        <tr>
            <th>Name</th>
            <td>{{ $category->name }}</td>
        </tr>
        <tr>
            <th>Description</th>
            <td>{{ $category->description }}</td>
        </tr>
        <tr>
            <th>Created At</th>
            <td>{{ $category->created_at }}</td>
        </tr>
        <tr>
            <th>Updated At</th>
            <td>{{ $category->updated_at }}</td>
        </tr>
    </table>

    <a class="btn btn-primary" href="{{ route('category.edit', $category->id) }}">Edit</a>
    <a class="btn btn-secondary" href="{{ route('category.list') }}">Back</a>
@endsection
