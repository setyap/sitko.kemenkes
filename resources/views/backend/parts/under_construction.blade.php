@extends('backend.parts.master')

@section('app.title', Str::title('Selamat Datang'))

@section('content')
    <div class="card card-flush shadow-sm">
        <div class="card-body">
            <img src="{{ url('assets/backend/media/under-construction.jpg') }}" width="100%" height />
        </div>
    </div>

@section('js.code.private')
    <script></script>
@endsection

@endsection
