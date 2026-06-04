@extends('layouts/contentNavbarLayout')

@section('title', 'Rejected Applications')

@section('content')
@include('content.applications.partials.list', [
  'pageTitle' => 'Rejected Applications',
  'pageSubtitle' => 'Applications that were rejected after review.',
  'emptyMessage' => 'No rejected applications found',
])
@endsection
