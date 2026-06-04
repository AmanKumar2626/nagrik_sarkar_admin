@extends('layouts/contentNavbarLayout')

@section('title', 'New Applications')

@section('content')
@include('content.applications.partials.list', [
  'pageTitle' => 'New Applications',
  'pageSubtitle' => 'Fresh grievances waiting for first review.',
  'emptyMessage' => 'No new applications found',
])
@endsection
