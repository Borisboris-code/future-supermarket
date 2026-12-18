@extends('layouts.auth')

@section('title', '管理員後台')

@section('custom_style')
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .header {
            background-color: #333;
            color: white;
            padding: 15px;
            text-align: center;
        }

        .container {
            padding: 20px;
        }

        .card {
            background-color: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .card a {
            text-decoration: none;
            color: #333;
            font-size: 18px;
            display: block;
        }

        .logout {
            text-align: center;
            margin-top: 30px;
        }

        .logout button {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            background-color: #f44336;
            color: white;
            cursor: pointer;
            font-size: 16px;
        }

        @media (max-width: 600px) {
            .card a {
                font-size: 16px;
            }
        }
    </style>
@endsection

@section('main_content')
    <div class="header">
        <h2>管理員後台</h2>
    </div>

    <div class="container">
        <div class="card">
            <a href="{{ route('admin.order_search_range') }}">查看訂單紀錄</a>
        </div>

        <div class="card">
            <a href="{{ route('admin.search_customer') }}">會員資料</a>
        </div>

        <div class="card">
            <a href="{{ route('admin.products') }}">商品管理</a>
        </div>

        <div class="logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">登出</button>
            </form>
        </div>
    </div>
@endsection