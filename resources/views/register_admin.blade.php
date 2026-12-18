@extends('layouts.auth')

@section('title', '管理員註冊')

@section('main_content')
    <h2>註冊新管理員</h2>

    <form action="{{ route('register_admin') }}" method="post">
        @csrf

        <div>
            <label>姓名：</label>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>
        <br>

        <div>
            <label>管理員電話 (登入帳號)：</label>
            <input type="text" name="admin_phone" value="{{ old('admin_phone') }}">
        </div>
        <br>

        <div>
            <label>設定密碼(至少 6 碼)：</label>
            <input type="password" name="password">
        </div>
        <br>

        <div>
            <label>確認密碼：</label>
            <input type="password" name="password_confirmation">
        </div>
        <br>

        <button type="submit">確認註冊</button>
    </form>
@endsection