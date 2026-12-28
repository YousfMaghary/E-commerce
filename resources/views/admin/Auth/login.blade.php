@extends('admin.auth.layout')

@section('title', 'تسجيل الدخول')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf
    <input type="email" name="email" class="form-control mb-3" placeholder="الإيميل" value="{{ old('email') }}" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="كلمة المرور" required>
    <button type="submit" class="btn btn-primary w-100">دخول</button>
</form>
<p class="text-center mt-3 mb-0"><a href="{{ route('register') }}">إنشاء حساب جديد</a></p>
@endsection
