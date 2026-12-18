<!-- 執行成功畫面 -->
@if (session('success'))
    <script>
        Swal.fire({
            title: '成功!',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: 'OK'
        });
    </script>
@endif

<!-- 適用於邏輯錯誤，如：客人畫面操作錯誤，沒點餐就想去結帳所以顯示的警告訊息 -->
@if (session('error'))
    <script>
        Swal.fire({
            title: '失敗!',
            text: "{{ session('error') }}",
            icon: 'error',
            confirmButtonText: 'OK'
        });
    </script>
@endif

<!-- 顯示最先發生的錯誤，錯誤一定要解決才可以進行下一個步驟(如果一個行動不只有一個錯誤，錯誤會接續出現) -->
@if ($errors->any())
    <script>
        Swal.fire({
            title: '驗證失敗!',
            text: "{{ $errors->first() }}",
            icon: 'warning',
            confirmButtonText: 'OK'
        });
    </script>
@endif

@if (session('warning'))
    <script>
        Swal.fire({
            title: '提醒!',
            text: "{{ session('warning') }}",
            icon: 'warning',
            confirmButtonText: 'OK'
        });
    </script>
@endif