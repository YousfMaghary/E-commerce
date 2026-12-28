@extends('admin.auth.layout')

@section('title', 'إنشاء حساب')

@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf
    <input type="text" name="name" class="form-control mb-3" placeholder="الاسم" value="{{ old('name') }}" required>
    <input type="email" name="email" class="form-control mb-3" placeholder="الإيميل" value="{{ old('email') }}" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="كلمة المرور" required>
    <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="تأكيد كلمة المرور" required>
    <button type="submit" class="btn btn-primary w-100">تسجيل</button>
</form>
<p class="text-center mt-3 mb-0"><a href="{{ route('login') }}">عندي حساب</a></p>
@endsection
