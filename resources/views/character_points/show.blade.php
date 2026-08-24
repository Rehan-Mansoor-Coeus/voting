@extends('layout.main') @section('content')
    <div class="container-fluid p-5">
        <div class="card">
            <div class="card-header">
                <h3>{{ trans('file.Grading') }} #{{ $character_point->id }}</h3>
            </div>
            <div class="card-body">
                <p><strong>{{ trans('file.Character') }}:</strong> {{ $character_point->character->name }}</p>
                <p><strong>Candidate:</strong> {{ $character_point->contestant->name }}</p>
                <ul>
                    <li>{{ trans('file.Punctuality') }}: {{ $character_point->punctuality }}</li>
                    <li>{{ trans('file.Respecting the instructions and program') }}: {{ $character_point->respect_instructions }}</li>
                    <li>{{ trans('file.Team work') }}: {{ $character_point->teamwork }}</li>
                    <li>{{ trans('file.Tidiness / good management of resources and space') }}: {{ $character_point->tidiness }}</li>
                    <li>{{ trans('file.Initiative and leadership') }}: {{ $character_point->initiative_leadership }}</li>
                </ul>
                <p><strong>Total:</strong> {{ $character_point->total }}</p>
                <a href="{{ route('character_points.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $("ul#character-point").siblings('a').attr('aria-expanded','true');
        $("ul#character-point").addClass("show");
        $("ul#character-point #character-point-menu-list").addClass("active");
    </script>
@endsection
