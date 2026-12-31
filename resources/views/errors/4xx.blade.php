@extends('errors::minimal')

@section('title', __('Request Error'))
@section('code', isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : '400')
@section('message', __('The request could not be processed.'))
