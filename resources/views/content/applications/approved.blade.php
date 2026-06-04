@extends('layouts/contentNavbarLayout')

@section('title', 'Approved Applications')

@section('content')
@include('content.applications.partials.list', [
  'pageTitle' => 'Approved Applications',
  'pageSubtitle' => 'Resolved or closed grievance applications.',
  'emptyMessage' => 'No approved applications found',
])
@endsection
