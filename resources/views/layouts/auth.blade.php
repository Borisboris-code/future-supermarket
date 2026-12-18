<!-- 登出入、註冊頁面模版 -->
<!-- 管理者功能模板 -->
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @yield('custom_style')
</head>
<body>

    @yield('main_content')

    @include('alerts')

    @yield('custom_script')

</body>
</html>