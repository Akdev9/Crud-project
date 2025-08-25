@extends("layouts.layout")

@section("title", "Dashboard Page")

@section("content")

    <h2>Hi {{ Auth::user()->name }}, Welcome to the Dashboard</h2>
    <!-- <p>This is the body content of your dashboard. You can add your own content here.</p> -->

@endsection