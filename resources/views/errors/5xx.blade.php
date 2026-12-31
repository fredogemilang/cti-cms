@extends('errors::minimal')

@section('title', __('Server Error'))
@section('code', isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : '500')
@section('message', __('Server Error'))
