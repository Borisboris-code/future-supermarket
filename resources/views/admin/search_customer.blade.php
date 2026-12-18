@extends('layouts.auth')

@section('title', '會員資料管理')

@section('custom_style')
<style>
        body {
            font-family: "微軟正黑體", sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        h2 {
            margin-bottom: 10px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #eee;
        }
        .card {
            background: white;
            padding: 15px;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
</style>
@endsection

@section('main_content')
<div class="container">
    <h2>會員資料管理</h2>
    
    <a href="{{ route('admin.index') }}" class="btn-back">返回管理端首頁</a>

    @if($customers->isEmpty())
        <p>目前沒有任何會員資料。</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>姓名</th>
                    <th>性別</th>
                    <th>電話</th>
                    <th>Email</th>
                    <th>點數</th>
                    <th>註冊時間</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                    {{-- 會員基本資料列 --}}
                    <tr>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->name }}</td>
                        {{-- 沿用你舊版的性別判斷邏輯 --}}
                        <td>{{ ($customer->gender == 'M' || $customer->gender == '男') ? '男' : '女' }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->points }}</td>
                        <td>{{ $customer->created_at }}</td>
                    </tr>

                    {{-- 會員訂單紀錄區域 (colspan="7" 讓它橫跨所有欄位) --}}
                    <tr>
                        <td colspan="7" style="background:#f9f9f9; padding: 15px;">
                            <div class="card">
                                <strong>{{ $customer->name }} 的訂單紀錄：</strong><br>
                                
                                {{-- 判斷這個會員有沒有訂單 --}}
                                @if($customer->orders->isNotEmpty())
                                    <table class="order-table" style="margin-top: 10px; margin-bottom: 0;">
                                        <tr>
                                            <th>訂單編號</th>
                                            <th>日期</th>
                                            <th>金額</th>
                                        </tr>
                                        @foreach($customer->orders as $order)
                                            <tr>
                                                <td>#{{ $order->order_id }}</td>
                                                <td>{{ $order->created_at }}</td>
                                                <td>${{ number_format($order->total) }}</td>
                                            </tr>
                                        @endforeach
                                    </table>
                                @else
                                    <p style="color: #888; margin-top: 10px;">目前尚無消費紀錄。</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection