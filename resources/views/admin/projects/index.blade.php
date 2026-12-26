@extends('admin.layout')
@section('title', 'Projects')
@section('content')
<p style="margin-bottom:28px"><a class="btn" href="{{ route('admin.projects.create') }}">Add a project</a></p>
@foreach ($projects as $project)
<a class="row" href="{{ route('admin.projects.edit', $project) }}"><b>{{ $project->name }}</b><span>{{ $project->role }}</span><span>{{ $project->is_published ? 'On the site' : 'Hidden' }}</span></a>
@endforeach
@endsection
