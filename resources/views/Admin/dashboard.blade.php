@extends('Admin.common')

@section('content')
<section>
    <div class="w-100 d-flex">
        <div class="left">
            @include('Admin.layout')
        </div>
        <div class="right">
            <h1 class="text-center mt-5">Welcome {{ request()->cookie('username') }}</h1>
        </div>
    </div>
</section>
@endsection