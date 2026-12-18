@extends('layouts.auth')

@section('title', '未來超市消費明細')

@section('custom_style')
    <style>
        body {
            font-family: 'Microsoft JhengHei', sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            padding: 30px;
        }

        .discount-row td {
            padding: 1px 6px;
            line-height: 1;
        }

        .receipt {
            width: 360px;
            background: #fff;
            border: 1px solid #000;
            padding: 12px;
            box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.15);
        }

        .receipt .header,
        .receipt .footer {
            text-align: center;
        }

        .receipt .header {
            font-size: 14px;
            margin-bottom: 6px;
        }

        .receipt h2 {
            text-align: center;
            font-size: 18px;
            margin: 4px 0;
        }

        .receipt .order-id {
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            border: 1px solid #000;
            padding: 4px 0;
            letter-spacing: 2px;
            margin-bottom: 6px;
            width: 95%;
        }

        .remark-row td {
            padding-top: 2px;
            padding-bottom: 2px;
            line-height: 1.1;
        }

        .table {
            width: 95%;
            border: 1px solid #000;
            border-collapse: collapse;
            font-size: 14px;
        }

        .table td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: top;
        }

        .label {
            width: 60px;
            font-weight: bold;
            background-color: #f7f7f7;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 10px;
            font-size: 13px;
        }

        button {
            margin-top: 10px;
        }

        .remark-cell {
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #fff !important;
                margin: 0 !important;
                padding: 0 !important;
                display: block !important;
            }

            .receipt {
                box-shadow: none !important;
                border: none !important;
                width: 90% !important;
                max-width: none !important;
                margin: 0 auto !important;
                padding: 0 8px !important;
            }

            .table td {
                white-space: pre-wrap;
                word-wrap: break-word;
            }
        }
    </style>
@endsection

@section('main_content')
    <div class="receipt">
        <div class="header">
            消費日期：{{ $order->created_at->format('Y-m-d') }}
        </div>
        <h2>未來超市消費明細</h2>

        <div class="order-id">
            訂單編號：{{ $order->order_id }}
        </div>

        <div class="header">
            桌號：{{ $order->table_id ?: '0' }}
        </div>

        <table class="table">
            @foreach($order->details as $item)
                <tr>
                    <td class="label">名稱</td>
                    <td>{{ $item->product->name }}</td>
                    <td class="right">${{ number_format($item->price) }}</td>
                </tr>
                <tr class="remark-row">
                    <td class="label">備註</td>
                    {{-- 內容完全信任，避免備註資料換行失敗 --}}
                    <td colspan="2" class="remark-cell">{!! nl2br(e($item->remark)) !!}</td>
                </tr>
                <tr>
                    <td class="label">數量</td>
                    <td colspan="2">{{ $item->quantity }}</td>
                </tr>
                <tr>
                    <td class="label">小計</td>
                    <td colspan="2" class="right">${{ number_format($item->price * $item->quantity) }}</td>
                </tr>
            @endforeach

            <tr class="discount-row">
                <td class="label">折扣</td>
                <td colspan="2" class="right discount-cell">
                    @if($order->discount > 0)
                        -${{ number_format($order->discount) }} (內用杯 {{ $order->internal_cup }} 個)
                    @else
                        無
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label">總金額</td>
                <td colspan="2" class="right bold">${{ number_format($order->total) }}</td>
            </tr>
        </table>

        <div class="footer no-print">
            <button onclick="window.print(); location.href='{{ route('admin.order_search_range') }}'">列印</button>
            <br><br>
            <a href="{{ route('admin.order_search_range') }}">返回列表</a>
        </div>
    </div>
@endsection