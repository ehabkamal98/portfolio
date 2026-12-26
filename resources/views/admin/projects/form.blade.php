@extends('admin.layout')
@section('title', $project->exists ? $project->name : 'Add a project')
@section('content')
<form class="f" method="post" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}">
@csrf
@if ($project->exists) @method('put') @endif
@foreach (['name' => 'Name', 'role' => 'Your role', 'stack' => 'Built with, separated by commas', 'url' => 'Website (optional)'] as $field => $label)
<label>{{ $label }}<input name="{{ $field }}" value="{{ old($field, $project->$field) }}" @required($field !== 'url')>@error($field)<span class="err">{{ $message }}</span>@enderror</label>
@endforeach
@foreach (['summary' => 'What it is', 'inside' => 'What happens inside'] as $field => $label)
<label>{{ $label }}<textarea name="{{ $field }}" required>{{ old($field, $project->$field) }}</textarea>@error($field)<span class="err">{{ $message }}</span>@enderror</label>
@endforeach
<div class="pair">
<label>Listed under<select name="kind">@foreach (App\Models\Project::KINDS as $kind => $label)<option value="{{ $kind }}" @selected(old('kind', $project->kind) === $kind)>{{ $label }}</option>@endforeach</select></label>
<label>Building in the city<select name="building">@foreach (config('portfolio.buildings') as $key => $label)<option value="{{ $key }}" @selected(old('building', $project->building) === $key)>{{ $label }}</option>@endforeach</select></label>
<label>Colour when picked<input type="color" name="color" value="{{ old('color', $project->color) }}">@error('color')<span class="err">{{ $message }}</span>@enderror</label>
<label>Order in the list<input type="number" name="sort" min="0" max="999" value="{{ old('sort', $project->sort) }}" required>@error('sort')<span class="err">{{ $message }}</span>@enderror</label>
</div>
<label class="chk"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published))>Show it on the site</label>
<button class="btn">Save</button>
</form>
@if ($project->exists)
<form method="post" action="{{ route('admin.projects.destroy', $project) }}" style="margin-top:40px">@csrf @method('delete')<button class="del">Delete this project</button></form>
@endif
@endsection
