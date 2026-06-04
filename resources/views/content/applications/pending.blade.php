@extends('layouts/contentNavbarLayout')

@section('title', 'Pending Applications')

@section('content')
@include('content.applications.partials.list', [
  'pageTitle' => 'Pending Applications',
  'pageSubtitle' => 'Applications currently in review or assigned to officers.',
  'emptyMessage' => 'No pending applications found',
])
@endsection
