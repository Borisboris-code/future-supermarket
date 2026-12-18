@extends('layouts.auth')

@section('title', '登入頁面')

@section('custom_style')
  <style>
    body {
      font-family: 'Helvetica', 'Arial', sans-serif;
      background-color: #fdfdfd;
      padding: 20px;
      margin: 0;
    }

    .container {
      max-width: 400px;
      margin: 0 auto;
      background: #fff;
      border-radius: 12px;
      padding: 24px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    h2 {
      text-align: center;
      margin-bottom: 24px;
    }

    form {
      margin-bottom: 16px;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      margin-top: 8px;
      margin-bottom: 16px;
      border: 1px solid #ccc;
      border-radius: 8px;
      box-sizing: border-box;
    }

    button {
      width: 100%;
      padding: 14px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }

    button[name="login_member"] {
      background-color: #3498db;
      color: white;
      margin-bottom: 10px;
    }

    button[name="guest_order"] {
      background-color: #2ecc71;
      color: white;
    }

    .link {
      text-align: center;
      margin-top: 10px;
    }

    .link a {
      color: #3498db;
      text-decoration: none;
      font-weight: bold;
    }

    .error {
      color: red;
      text-align: center;
      margin-bottom: 12px;
    }
  </style>
@endsection
@section('main_content')
  <div class="container">
    <h2>會員登入</h2>

    @if (session('error'))
      <div class="error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
      <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ route('login') }}">
      @csrf
      <label>手機號碼：</label>
      <input type="text" name="phone" value="{{ old('phone') }}" required maxlength="10" placeholder="請輸入手機號碼(10位數)"
        oninput="this.value=this.value.replace(/[^\d]/g,'')">
      <!-- oninput設定：確保輸入的是數字 -->

      <label>密碼：</label>
      <input type="password" name="password" required minlength="6" placeholder="請輸入密碼(最小6位數)">

      <button type="submit" name="login_member" value="login_member">登入</button>
    </form>

    <div class="link" style="text-align: center;">
      <a href="{{ route('register') }}">點我註冊</a>
    </div>

    <hr style="margin: 20px 0;">

    <form method="post" action="{{ route('login') }}">
      @csrf
      <button type="submit" name="guest_order" value="guest_order">訪客點餐(免登入)</button>
    </form>
  </div>
@endsection