@extends('layouts.home')
@section('title', $page->title)

@section('content')
    {!! cleanHtml($page->content) !!}
@endsection