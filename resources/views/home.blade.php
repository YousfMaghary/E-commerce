@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Dashboard') }}</div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        {{ __('You are logged in!') }}
                        <div class="mt-3">
                            <a href="/products" class="btn btn-primary">المنتجات</a>
                            <a href="/categories" class="btn btn-secondary">الأقسام</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
