@extends('layouts.app')

@section('title', '購物車內容')

@section('custom_style')
<style>
    body { background: #f9f9f9; padding: 20px; margin: 0; }
    .cart-container { max-width: 480px; margin: auto; }
    .cart-item { 
        display: flex; gap: 10px; background: #fff; padding: 12px; 
        margin-bottom: 16px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
    }
    .item-image { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; flex-shrink: 0; }
    .item-info { flex: 1; display: flex; flex-direction: column; }
    .item-name { font-weight: bold; font-size: 16px; }
    .item-remark, .item-discount { font-size: 14px; margin-top: 4px; color: #444; }
    .item-subtotal { font-weight: bold; color: #e67e22; margin-top: 4px; }
    .custom-options { margin: 4px 0 0 16px; padding: 0; list-style: disc; font-size: 14px; color: #666; }
    .btn-delete, .btn-checkout { padding: 8px 12px; border: none; border-radius: 6px; font-size: 14px; cursor: pointer; }
    .btn-delete { background-color: #e74c3c; color: white; }
    .empty-container { max-width: 480px; margin: 80px auto; background: #fff; padding: 40px 20px; border-radius: 10px; text-align: center; }
    .empty-container p {color: #666; font-size: 16px; margin-bottom: 24px;}
    .btn-checkout { background-color: #2ecc71; color: white; width: 100%; margin-top: 20px; font-size: 16px; padding: 12px; }
    .btn-back { display: block; text-align: center; margin: 20px auto; padding: 10px; background-color: #3498db; color: white; border-radius: 8px; text-decoration: none; font-weight: bold; width: 120px; }
    .total-price { text-align: right; font-weight: bold; font-size: 18px; margin-top: 10px; }
    .table-info { text-align: center; margin-bottom: 15px; font-size: 16px; color: #333;}
</style>
@endsection

@section('main_content')
<div class="cart-container">
    <h2 style="text-align:center;">購物車內容</h2>  

    <div class="table-info">
        @if($tableNumber > 0)
            目前桌號：第 <strong>{{ $tableNumber }}</strong> 桌
        @else
            未偵測到桌號
        @endif
    </div>

    @if(empty($cart))
        <div class="empty-container">
            <p>購物車是空的，快去點餐吧！</p>
            <a href="{{ route('meals.menu') }}" class="btn-back">繼續點餐</a>
        </div>
    @else
        @foreach ($cart as $index => $item)
            <div class="cart-item">
                <img src="{{ asset($item['image'] ?? 'https://placehold.co/150x150?text=No+Image') }}" alt="商品圖片" class="item-image">
                
                <div class="item-info">
                    <div class="item-name">{{ $item['name'] }} × {{ $item['quantity'] }}</div>
                    
                    @if(!empty($item['remark']))
                        <div class="item-remark">備註：{{ $item['remark'] }}</div>
                    @endif

                    @if(!empty($item['custom_options']))
                        <ul class="custom-options">
                            @php 
                                //為選項建立名稱(翻譯)
                                $labels = [
                                    'egg' => '加蛋', 'flavor' => '口味', 'sauce' => '醬料', 
                                    'drink' => '飲料', 'internal_cup' => '內用杯', 'temperature' => '溫度',
                                    'noodle_size' => '份量', 'noodle_thickness' => '麵條粗細'
                                ];
                            @endphp
                            @foreach ($item['custom_options'] as $key => $val)
                                <li>
                                    <!-- 如果labels沒有配合菜單頁面新增中文翻譯時，使用原始代碼避免畫面空白 -->
                                    {{ $labels[$key] ?? $key }}：
                                    @if($key === 'egg')
                                        {{ ($val === 'on' || $val === '是') ? '是' : '否' }}
                                    @else
                                        {{ $val }}
                                    @endif
                                    {{ ($key === 'internal_cup') ? ' 杯' : '' }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <!-- 內用杯折扣顯示 -->
                    @if(isset($item['custom_options']['internal_cup']))
                        @php $discount = intval($item['custom_options']['internal_cup']) * 5; @endphp
                        @if ($discount > 0)
                            <div class="item-discount" style="color: #27ae60;">內用杯折扣：-${{ $discount }}</div>
                        @endif
                    @endif

                    <div class="item-subtotal">小計：${{ number_format($item['price'], 0) }}</div>
                </div>

                <!-- 移除商品 -->
                <form method="POST" action="{{ route('cart.remove') }}" style="margin:0;" onsubmit="return confirm('確定要刪除嗎？')">
                    @csrf
                    <input type="hidden" name="index" value="{{ $index }}">
                    <button type="submit" class="btn-delete">刪除</button>
                </form>
            </div>
        @endforeach

        <div class="total-price">總計金額：${{ number_format($total, 0) }}</div>

        <!-- 結帳 -->
        <form method="POST" action="{{ route('checkout.index') }}">
            @csrf
            <input type="hidden" name="table_number" value="{{ $tableNumber }}">
            <button type="submit" class="btn-checkout">前往結帳</button>
        </form>

        <a href="{{ route('meals.menu') }}" class="btn-back">返回點餐</a>
    @endif
</div>
@endsection