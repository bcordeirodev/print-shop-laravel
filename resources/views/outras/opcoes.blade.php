@extends('layouts.default')
@section('content')
    <div>
        <ul>
            <li><a class="warning" href="{{ route('opcoes', 1) }}">warning</a></li>
            <li><a class="info" href="{{ route('opcoes', 2) }}"></a>info</li>
            <li><a class="success" href="{{ route('opcoes', 3) }}">success</a></li>
            <li><a class="error" href="{{ route('opcoes', 4) }}">error</a></li>
        </ul>
    </div>
@endsection