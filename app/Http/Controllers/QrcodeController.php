<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode; // 引入 QR Code 工具
use Illuminate\Support\Facades\File; // 引入檔案管理工具

class QrcodeController extends Controller
{
    public function generateTables()
    {
        // 圖片存取路徑
        $path = public_path('qr/');

        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        for ($i = 1; $i < 10; $i++) {
            // qrcode路徑
            $url = url('table/order/' . $i);
            // qrcode圖檔名稱
            $filename = $path . "table_{$i}.svg";

            // 圖片產生(預設格式：svg)
            QrCode::size(500)->margin(1)->errorCorrection('H')->generate($url, $filename);
        }

        return "qrcode已產生，位於public/qr 資料夾中";
    }
}