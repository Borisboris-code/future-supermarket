@extends('layouts.auth')

@section('title', '會員註冊頁面')

@section('custom_style')
    <style>
        body {
            font-family: sans-serif;
            background-color: #f9f9f9;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        form {
            max-width: 400px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }

        button:hover {
            background-color: #45a049;
        }

        .back-link {
            text-align: center;
            margin-top: 15px;
        }

        .back-link a {
            color: #555;
            text-decoration: none;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
@endsection

@section('main_content')
    <h2>新增帳號</h2>

    <form action="{{ route('register') }}" method="POST" onsubmit="return checkPasswordMatch();">
        @csrf

        <label>手機號碼</label>
        <input             type="text" 
            name="phone" 
            value="{{ old('phone') }}" 
            required 
            maxlength="10" 
            placeholder="請輸入手機號碼(10位數)"
            oninput="this.value=this.value.replace(/[^\d]/g,'')">

        <label>密碼</label>
        <input type="password" name="password" id="password" required>

        <label>確認密碼</label>
        <input type="password" name="password_confirmation" id="confirm_password" required >

        <button type="submit">新增帳號</button>

        <div class="back-link">
            <a href="{{ route('login') }}">返回登入頁面</a>
        </div>
    </form>

@endsection

@section('custom_script')
    <script>
        function checkPasswordMatch() {
            var pw = document.getElementById("password").value;
            var confirmPw = document.getElementById("confirm_password").value;
            if (pw !== confirmPw) {
                Swal.fire('錯誤', '兩次輸入的密碼不一致！', 'error'); 
                return false;
            }
            return true;
        }
    </script>
@endsection