@extends('layouts.app')

@section('title', '訂單完成')

@section('custom_style')
<style>
    body {
        font-family: "微軟正黑體", sans-serif !important;
        background: #f8f8f8 !important;
        margin: 0 !important;
        padding: 0 !important;
        font-size: 16px !important;
        line-height: 1.5 !important;
    }

    .card {
        background: white;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 16px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .title {
        font-size: 1.25em;
        font-weight: bold;
        margin-bottom: 8px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 15px;
    }

    th, td {
        padding: 8px;
        text-align: left;
        border-bottom: 1px solid #ddd;
        word-break: break-word;
    }

    .total {
        font-weight: bold;
        font-size: 1.1em;
        margin-top: 12px;
    }

    .btn-style {
        display: inline-block;
        margin-top: 16px;
        padding: 10px 16px;
        background: #4CAF50;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-size: 16px;
        text-align: center;
        width: calc(100% - 32px); /* 扣除 padding 寬度 */
    }

    {{-- 配合app模板中的.app-container容器設定 --}}
    pre {
        white-space: pre-wrap; /* 避免pre文字爆框 */
        font-family: inherit;  /* 使用跟系統一樣的字體，pre會變成等寬字 */
        margin: 0;
    }
</style>
@endsection

@section('main_content')
    {{-- 訂單基本資訊 --}}
    <div class="card">
        <div class="title">訂單已完成</div>
        您的訂單編號：<strong>{{ $order->order_id }}</strong><br>
        下單時間：{{ $order->created_at }}<br>
        桌號：第 <strong>{{ $order->table_id }}</strong> 號桌
    </div>

    {{-- 訂單明細 --}}
    <div class="card">
        <div class="title">訂單明細</div>
        <table>
            <thead>
                <tr>
                    <th>商品名稱</th>
                    <th>備註</th>
                    <th>數量</th>
                    <th>小計</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->details as $item)
                <tr>
                    <td>{{ $item->product->name ?? '未知商品' }}</td>
                    <td><pre>{{ $item->remark }}</pre></td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->price) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">總金額：${{ number_format($order->total) }} 元</div>
    </div>

    <a class="btn-style" href="{{ route('meals.menu') }}">回到首頁</a>
@endsection