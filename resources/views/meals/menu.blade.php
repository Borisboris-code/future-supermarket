@extends('layouts.app')

@section('title', '點餐系統')

@section('custom_style')
    <style>
    body { 
      font-family: sans-serif; 
      background-color: #f8f8f8; 
      margin: 0; padding: 10px; 
    }
    h2 { 
      text-align: center; 
      margin: 20px 0; 
    }
    .card {
      display: flex; justify-content: space-between;
      padding: 12px; background: white; border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05); margin-bottom: 16px;
      cursor: pointer;
    }
    .card.disabled {
      cursor: not-allowed;
      opacity: 0.6;
    }
    .info { 
      flex: 1; 
      display: flex; 
      flex-direction: column; 
    }
    .info .name { 
      font-weight: bold; 
      font-size: 16px; 
    }
    .info .price { 
      color: #666; 
      font-size: 14px; 
    }
    .card img {
      width: 80px; height: 80px; object-fit: cover;
      border-radius: 8px; margin-left: 10px;
    }
    .modal { 
      display: none; 
      position: fixed; 
      z-index: 999; 
      top: 0; 
      left: 0; 
      right: 0; 
      bottom: 0; 
      overflow: auto; 
      background-color: rgba(0, 0, 0, 0.5); 
      justify-content: center; 
      align-items: center; 
    }
    .modal.show { 
      display: flex; 
    }
    .modal-content { 
      background: #fff; 
      padding: 20px; 
      border-radius: 12px; 
      max-width: 90%; 
      width: 360px; 
      position: relative; 
      max-height: 80%; 
      overflow-y: auto; 
    }
    .close-btn { 
      position: absolute; 
      top: 8px; 
      right: 12px; 
      background: transparent; 
      border: none; 
      font-size: 24px; 
      cursor: pointer; 
    }
    #options label { 
      display: block; 
      margin: 6px 0; 
    }
    .category-container {
      text-align: center;
      margin-bottom: 16px;
      padding: 0 10px;
    }

    button.category-btn {
        margin: 4px 4px;
        padding: 8px 14px;
        border: none;
        border-radius: 6px;
        background-color: #f0f0f0;
        cursor: pointer;
        font-size: 14px;
        transition: background 0.2s;
    }

    button.category-btn:hover {
        background-color: #4CAF50;
        color: white;
    }

    button.category-btn.active {
        background-color: #4CAF50;
        color: white;
    }

    /* 針對商品列表排版的 CSS */
    .product-list {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 80px;
        padding: 0 5px;
    }

    .product-item {
        flex: 0 1 calc(50% - 12px);  
        max-width: 180px; 
        margin: 80px;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 8px;
        text-align: center;
        vertical-align: top;
        transition: transform 0.2s;
        background: white;
    }

    .product-item:hover {
        transform: scale(1.05);
    }

    .product-item img {
        width: 100%;
        max-width: 120px;
        height: auto;
        object-fit: cover;
    }

    .product-item .name {
        font-size: 14px;
        margin: 6px 0 2px 0;
    }

    .product-item .price {
        font-size: 13px;
        color: #333;
    }

    .product-item.disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .cart-button-wrapper {
        text-align: center;
        margin-top: 20px;
    }

    .cart-button {
        padding: 8px 16px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: background 0.3s;
    }

    .cart-button:hover {
        background-color: #45a049;
    }
</style>
@endsection

@section('main_content')

@include('alerts')
<div style="width:100%; background-color:#eee; padding:10px; display:flex; justify-content:flex-end; align-items:center;">
    @if(Auth::guard('customer')->check() || Auth::guard('admin')->check() || session('is_guest'))
        <!-- <a href="{{ url('member/profile') }}"
            style="margin-right:10px; font-weight:bold; color:#333; text-decoration:none;">
            {{ Auth::guard('customer')->user()->name ?? Auth::guard('admin')->user()->name ?? session('login_user') }}
        </a> -->
        <span style="margin-right:10px; font-weight:bold; color:#333;">
            @if(Auth::guard('customer')->check())
                {{ Auth::guard('customer')->user()->name ?? '會員' }}
            @else
                {{ session('login_user', '訪客') }}
            @endif
            歡迎您
        </span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" name="logout" style="padding:5px 10px; border:none; border-radius:5px; background-color:#f44336; color:white; cursor:pointer;">
                登出
            </button>
        </form>
    @endif
</div>

<div class="category-container">
    <button class="category-btn active" onclick="filterCategory('全部', this)">全部</button>
    <button class="category-btn" onclick="filterCategory('單點', this)">單點</button>
    <button class="category-btn" onclick="filterCategory('小農限定', this)">小農限定</button>
    <button class="category-btn" onclick="filterCategory('鮮果汁', this)">鮮果汁</button>
    <button class="category-btn" onclick="filterCategory('套餐', this)">套餐</button>
</div>

<div class="cart-button-wrapper">
  <form action="{{ route('cart.index') }}" method="get" style="display:inline;">
    <button type="submit" class="cart-button">查看購物車</button>
  </form>
</div>

<h2>請選擇商品</h2>

@foreach ($items as $item)
  <div class="card {{ ($item->stock <= 0 ? 'disabled' : '') }}"
    data-category="{{ $item->category }}"
       @if ($item->stock > 0)
         onclick="openModal(
           '{{ $item->product_id }}',
           '{{ $item->name }}',
           '{{ $item->price }}',
           '{{ $item->image }}',
           '{{ $item->category }}',
           '{{ $item->stock }}'
         )"
       @endif>
    <div class="info">
      <div class="name">{{ $item->name }}</div>
      <div class="price">
        ${{ $item->price }}
        @if ($item->stock == 0)
          <span style="color:red;"> 暫停供應 </span>
        @endif       
      </div>
    </div>
    <img src="{{ asset($item->image ?? '') }}" alt="{{ $item->name }}">
  </div>
@endforeach

<div class="modal" id="productModal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeModal()">×</button>
    <h3 id="modalName">商品名稱</h3>
    <img id="modalImage" src="" style="width:100px;margin-bottom:10px"><br>
    <div>價格：$<span id="modalPrice"></span></div>

    <form method="POST" action="{{ route('cart.add') }}">
      @csrf
      <input type="hidden" name="product_id" id="formProductId">
      <input type="hidden" name="name" id="formName">
      <input type="hidden" name="price" id="formPrice">
      <input type="hidden" name="stock" id="formStock">

      <div id="options"></div>

      <label>備註：</label>
      <input type="text" name="remark" maxlength="50" placeholder="新增備註(限50字)"><br>

      <button type="submit" class="add-btn" style="padding: 8px 16px; background-color: #4CAF50; color: white; border: none; border-radius: 6px; cursor: pointer; width: 100%; margin-top: 10px;">加入購物車</button>
    </form>
  </div>
</div>
@endsection

@section('custom_script')
    <script>
        const BASE_URL = "{{ asset('') }}";
    function closeModal() {
        document.getElementById('productModal').classList.remove('show');
    }

function filterCategory(category, btn) {
    let buttons = document.querySelectorAll('.category-btn');
    buttons.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    let items = document.querySelectorAll('.card');
    items.forEach(item => {
        let itemCat = item.getAttribute('data-category').trim();
          if (category === '全部' || itemCat === category) {
              item.style.display = 'flex';
          } else {
              item.style.display = 'none';
          }
    });
}

function openModal(productId, name, price, image, category, stock) {
    let basePrice = parseFloat(price);
    let optionsDiv = document.getElementById('options');

    document.getElementById('modalName').innerText = name;
    document.getElementById('modalImage').src = BASE_URL + image;
    document.getElementById('modalPrice').innerText = basePrice.toFixed(2);
    document.getElementById('formProductId').value = productId;
    document.getElementById('formName').value = name;
    document.getElementById('formPrice').value = basePrice;

  
    optionsDiv.innerHTML = 
        `<div style="margin-bottom:10px;">
            <label>數量：</label>
            <button type="button" id="qtyMinus" style="width:30px;">-</button>
            <input type="text" id="qtyInput" name="quantity" value="1" readonly style="width:40px; text-align:center;">
            <button type="button" id="qtyPlus" style="width:30px;">+</button>
        </div>`;

    if (name.startsWith('A餐') || name.startsWith('C餐') || name.startsWith('D餐') || category === '小農限定' || category === '鮮果汁') {
        optionsDiv.innerHTML += 
            `<div style="margin-bottom:10px;">
                <label>內用杯數量（每杯折5元）：</label>
                <button type="button" id="dineinMinus" style="width:30px;">-</button>
                <input type="text" id="internal_cup" name="internal_cup" value="0" readonly style="width:40px; text-align:center;">
                <button type="button" id="dineinPlus" style="width:30px;">+</button>
            </div>`;
    }

    if (name === '抓餅' || (category.includes('套餐') && name.includes('抓'))) {
        optionsDiv.innerHTML += 
            `<div>
                <label><input type="checkbox" id="addEgg" name="egg"> 加蛋（+15元）</label>
            </div>
            <div>
                <label>口味：</label>
                <label><input type="radio" name="flavor" value="西螺蔥" checked> 西螺蔥</label>
                <label><input type="radio" name="flavor" value="九層塔"> 九層塔</label>
                <label><input type="radio" name="flavor" value="香椿"> 香椿</label>
            </div>`;
    }

        if (name === '麵麵俱到' && category.includes('單點')) {
        optionsDiv.innerHTML += 
            `<div>
                <label>麵口味：</label>
                <label><input type="radio" name="sauce" value="味噌辣醬" checked> 味噌辣醬</label>
                <label><input type="radio" name="sauce" value="芝麻"> 芝麻</label>
                <label><input type="radio" name="sauce" value="羅勒"> 羅勒</label>
                <label><input type="radio" name="sauce" value="薑油"> 薑油</label>
                <label><input type="radio" name="sauce" value="椒麻" data-extra="5"> 椒麻 (冬季限定)(+5元)</label>
            </div>
            <div>
                <label>麵條粗細：</label>
                <label><input type="radio" name="noodle_thickness" value="細麵" checked> 細麵</label>
                <label><input type="radio" name="noodle_thickness" value="粗麵"> 粗麵</label>
            </div>
            <div>
                <label>份量：</label>
                <label><input type="radio" name="noodle_size" value="小碗" checked> 小碗</label>
                <label><input type="radio" name="noodle_size" value="大碗"> 大碗（+20元）</label>
            </div>`;
    }

    if (name.includes('B餐 抓麵套餐') || name.includes('C餐 輕食主義套餐') || name.includes('D餐 麵麵俱到套餐')) {
        optionsDiv.innerHTML += 
            `<div>
                <label>麵條粗細：</label>
                <label><input type="radio" name="noodle_thickness" value="細麵" checked> 細麵</label>
                <label><input type="radio" name="noodle_thickness" value="粗麵"> 粗麵</label>
            </div>
			<div>
                <label>麵口味：</label>
                <label><input type="radio" name="sauce" value="味噌辣醬" checked> 味噌辣醬</label>
                <label><input type="radio" name="sauce" value="芝麻"> 芝麻</label>
                <label><input type="radio" name="sauce" value="羅勒"> 羅勒</label>
                <label><input type="radio" name="sauce" value="薑油"> 薑油</label>
                <label><input type="radio" name="sauce" value="椒麻" data-extra="5"> 椒麻 (冬季限定)(+5元)</label>
            </div>`;
    }

    if (category === '小農限定' && name.includes('紅茶拿鐵')) {
        optionsDiv.innerHTML += 
            `<div>
                <label>溫度：</label>
                <label><input type="radio" name="temperature" value="冰" checked> 冰</label>
                <label><input type="radio" name="temperature" value="熱"> 熱</label>
            </div>`;
    }

    if ((name.startsWith('A餐') || name.startsWith('C餐') || name.startsWith('D餐')) && category.includes('套餐')) {
        optionsDiv.innerHTML += 
            `<div>
                <h4>飲料選擇</h4>
                <label><input type="radio" name="drink" value="紅茶拿鐵" data-extra="0" checked> 紅茶拿鐵</label>
                <label><input type="radio" name="drink" value="肉桂奶茶" data-extra="10"> 肉桂奶茶 (熱)(+10元)</label>
                <label><input type="radio" name="drink" value="香蕉牛奶" data-extra="10"> 香蕉牛奶 (+10元)</label>
                <label><input type="radio" name="drink" value="木瓜牛奶" data-extra="10"> 木瓜牛奶 (+10元)</label>
                <label><input type="radio" name="drink" value="鳳梨香蕉" data-extra="0"> 鳳梨香蕉</label>
                <label><input type="radio" name="drink" value="鳳梨蘋果" data-extra="0"> 鳳梨蘋果</label>
                <label><input type="radio" name="drink" value="芭樂檸檬" data-extra="10"> 芭樂檸檬 (+10元)</label>
                <div id="temperatureDiv" style="margin-top: 5px;">
                    <label>溫度：</label>
                    <label><input type="radio" name="temperature" value="冰" checked> 冰</label>
                    <label><input type="radio" name="temperature" value="熱"> 熱</label>
                </div>
            </div>`;
    }

    setTimeout(() => {
                const qtyInput = document.getElementById('qtyInput');
        const dineinInput = document.getElementById('internal_cup');
        const addEgg = document.getElementById('addEgg');

        document.getElementById('qtyMinus').onclick = () => { changeQty(-1); updatePrice(); }
        document.getElementById('qtyPlus').onclick = () => { changeQty(1); updatePrice(); }

        //內用杯加減設定
        if (dineinInput) {
            document.getElementById('dineinMinus').onclick = () => {
                let val = parseInt(dineinInput.value) || 0;
                if (val > 0) dineinInput.value = val - 1;
                updatePrice();
            };
            document.getElementById('dineinPlus').onclick = () => {
                let qty = parseInt(document.getElementById('qtyInput').value) || 1;    
                let val = parseInt(dineinInput.value) || 0;
                
                if (val < qty) {
                    dineinInput.value = val + 1;
                } else {
                    Swal.fire({
                        title: '折抵上限提示',
                        text: '一杯飲料只能選擇拿一個內用杯進行折扣，如果需要多個杯子請至櫃台說明，感謝您的配合。',
                        icon: 'warning',
                        confirmButtonText: '我知道了'
                    });
            }
                updatePrice();
            };
        }

        if (addEgg) addEgg.onchange = updatePrice;

        let noodleSizeRadios = document.getElementsByName('noodle_size');
        noodleSizeRadios.forEach(r => { r.onchange = updatePrice; });
        
        let sauceRadios = document.getElementsByName('sauce');
        sauceRadios.forEach(r => { r.onchange = updatePrice; });

        let drinkRadios = document.getElementsByName('drink');
        drinkRadios.forEach(r => {
            r.onchange = () => {
                const tempDiv = document.getElementById('temperatureDiv');
                if (tempDiv) {
                    tempDiv.style.display = r.value === '紅茶拿鐵' ? 'block' : 'none';
                }
                updatePrice();
            };
        });

        function updatePrice() {
            let currentPrice = basePrice;
            if (addEgg && addEgg.checked) currentPrice += 15;

            let noodleSize = document.querySelector('input[name="noodle_size"]:checked');
            if (noodleSize && noodleSize.value === '大碗') currentPrice += 20;

            let sauceExtra = 0;
            sauceRadios.forEach(r => {
                if (r.checked) sauceExtra = parseInt(r.getAttribute('data-extra')) || 0;
                });
            currentPrice += sauceExtra;

            let drinkExtra = 0;
            drinkRadios.forEach(r => {
                if (r.checked) drinkExtra = parseInt(r.getAttribute('data-extra')) || 0;
            });
            currentPrice += drinkExtra;

            let qty = parseInt(qtyInput.value) || 1;
            let dinein = dineinInput ? parseInt(dineinInput.value) || 0 : 0;

            let total = currentPrice * qty - dinein * 5;
            if (total < 0) total = 0;

            document.getElementById('modalPrice').innerText = total.toFixed(2);
            document.getElementById('formPrice').value = total;
        }

        updatePrice();
    }, 50);

    document.getElementById('productModal').classList.add('show');
}

function changeQty(amount) {
    let input = document.getElementById("qtyInput");
    let current = parseInt(input.value);
    if (isNaN(current)) current = 1;
    let newQty = current + amount;
    if (newQty < 1) newQty = 1;
    input.value = newQty;
}

function prepareOrderRemark() {
    let remarks = [];
    let addEgg = document.getElementById('addEgg');
    if (addEgg && addEgg.checked) remarks.push('加蛋');

    let flavor = document.querySelector('input[name="flavor"]:checked');
    if (flavor) remarks.push('口味：' + flavor.value);

    let sauce = document.querySelector('input[name="sauce"]:checked');
    if (sauce) remarks.push('麵口味：' + sauce.value);

    let noodleThickness = document.querySelector('input[name="noodle_thickness"]:checked');
    if (noodleThickness) remarks.push('麵條粗細：' + noodleThickness.value);

    let noodleSize = document.querySelector('input[name="noodle_size"]:checked');
    if (noodleSize) remarks.push('份量：' + noodleSize.value);

    let drink = document.querySelector('input[name="drink"]:checked');
    if (drink) remarks.push('飲料：' + drink.value);

    let temp = document.querySelector('input[name="temperature"]:checked');
    if (temp) remarks.push('溫度：' + temp.value);

    let dineinCountInput = document.getElementById('internal_cup');
    if (dineinCountInput && parseInt(dineinCountInput.value) > 0)
        remarks.push('內用杯 ' + dineinCountInput.value + ' 杯');

    let qtyInput = document.getElementById('qtyInput');
    if (qtyInput) remarks.push('數量：' + qtyInput.value);

    return remarks.join(', ');
}
    </script>
@endsection