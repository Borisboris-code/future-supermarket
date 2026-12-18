@extends('layouts.auth')

@section('title', '區間訂單查詢')

@section('custom_style')
<style>
    body {
        font-family: "Microsoft JhengHei", Arial, sans-serif;
        background: #f5f5f5;
        text-align: center;
    }

    /* 搜尋區標題 */
    .title-range {
        margin-top: 30px;
        color: #333;
        text-align: center;
    }

    /* 結果區標題 */
    .title-result {
        text-align: center;
        margin-top: 20px;
    }

    form {
        margin: 20px auto;
    }

    input[type="date"] {
        padding: 6px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .btn-search,
    .btn-print,
    .btn-delete {
        border: none;
        cursor: pointer;
        color: #fff;
    }

    .btn-search {
        padding: 6px 12px;
        border-radius: 4px;
        background: #007bff;
        margin-left: 5px;
    }

    .btn-print,
    .btn-delete {
        padding: 5px 10px;
        border-radius: 3px;
    }

    .btn-print {
        background: #007bff;
    }

    .btn-delete {
        background: #dc3545;
    }

    #order-list {
        width: 95%;
        margin: 20px auto;
    }


    table {
        border-collapse: collapse;
        width: 100%;
        background: #fff;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: left;
    }

    th {
        background: #333;
        color: #fff;
    }

    tr:nth-child(even) {
        background: #f9f9f9;
    }

    pre {
        margin: 0;
        font-family: inherit;
        white-space: pre-wrap;
    }

    .total-row {
        background: #eee;
        font-weight: bold;
        text-align: right;
    }
</style>
@endsection

@section('main_content')
{{-- 搜尋區標題 --}}
<h2 class="title-range">區間訂單查詢</h2>

{{-- 搜尋表單：將表單資料送回原本的路由 --}}
<form action="{{ route('admin.order_search_range') }}" method="GET">
    起始日期：
    <input type="date" name="start" value="{{ request('start') }}" required>
    結束日期：
    <input type="date" name="end" value="{{ request('end') }}" required>

    {{-- 套用 .btn-search --}}
    <button type="submit" class="btn-search">查詢</button>

    {{-- 重置按鈕：同樣套用 .btn-search 的外型，但給予不同的背景色 (Inline Style) --}}
    <button type="button" class="btn-search" style="background:#6c757d;"
        onclick="location.href='{{ route('admin.order_search_range') }}'">重置</button>
</form>

<div id="order-list">
    <br>
    <a href="{{ route('admin.index') }}" class="btn-search"
        style="background:#6c757d; text-decoration:none;">返回管理端首頁</a>

    @if($orders->isNotEmpty())
    {{-- 第一種狀態：有資料，顯示標題與表格 --}}
    <h2 class="title-result">查詢結果</h2>
    <table>
        <thead>
            <tr>
                <th>訂單編號</th>
                <th>餐點明細</th>
                <th>總金額</th>
                <th>時間</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>#{{ $order->order_id }}</td>
                <td>
                    <pre>@foreach($order->details as $detail){{ $detail->product->name }} x {{ $detail->quantity }}{{ $detail->remark ? " ($detail->remark)" : "" }}@endforeach</pre>
                </td>
                <td>${{ number_format($order->total) }}</td>
                <td>{{ $order->created_at }}</td>
                <td>
                    <button class="btn-print"
                        onclick="location.href='{{ route('admin.order_detail', ['order_id' => $order->order_id]) }}'">列印</button>
                    <button type="button" class="btn-delete"
                        onclick="deleteOrder('{{ $order->order_id }}', '{{ route('admin.order.delete', ['id' => $order->order_id]) }}')">
                        刪除
                    </button>
                </td>
            </tr>
            @endforeach

            <tr class="total-row">
                <td colspan="5">本頁訂單總金額：${{ number_format($total_sum) }}</td>
            </tr>
        </tbody>
    </table>
    @elseif(request()->has('start'))
    {{-- 第二種狀態：按了查詢但沒資料 --}}
    <h2 class="title-result">查詢結果</h2>
    <p style="margin-top:20px; color:red;">該時段查無訂單紀錄。</p>
    @else
    {{-- 第三種狀態：剛進網頁，還沒開始查詢 --}}
    <p style="margin-top:20px;">請選擇日期區間進行查詢</p>
    @endif
</div>
@endsection

@section('custom_script')
    <script>
        function deleteOrder(orderId, deleteUrl) {
            Swal.fire({
                title: '確定要刪除這筆訂單嗎？',
                text: "訂單 #" + orderId + " 刪除後將無法恢復",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '確定刪除',
                cancelButtonText: '取消'
            }).then((result) => {
                if (result.isConfirmed) {
                    location.href = deleteUrl;
                }
            });
        }
    </script>
@endsection