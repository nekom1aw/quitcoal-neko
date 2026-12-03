@extends('layouts.admin')
@section('content')
    <livewire:cms.page-form-artikel :id="$id ?? null" />
@endsection
