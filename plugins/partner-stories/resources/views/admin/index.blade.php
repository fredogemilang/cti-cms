@extends('layouts.admin')

@section('title', 'Partner Success Stories')
@section('page-title', 'Partner Success Stories')
@section('page-subtitle', 'Manage YouTube-backed Partner Success Stories with automatic thumbnail import and direct video links')

@section('content')
    <div class="space-y-6">
        @livewire('partner-stories.manager')
    </div>
@endsection
