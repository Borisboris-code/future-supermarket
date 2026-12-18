<!-- 點餐頁面模版 -->
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - 未來超市</title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { 
            font-family: 'Microsoft JhengHei', "微軟正黑體", sans-serif; 
            background-color: #f8f8f8; 
            margin: 0; 
            padding: 0; 
            color: #333;
        }
        .app-container {
            max-width: 600px; 
            margin: 0 auto;
            padding: 20px 10px;
        }
        .btn-base {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; }
        }
    </style>

    @yield('custom_style')
</head>
<body>

    <div class="app-container">

        @yield('main_content')
    </div>

    @include('alerts')

    @yield('custom_script')
</body>
</html>