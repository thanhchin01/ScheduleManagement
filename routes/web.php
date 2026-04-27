<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Dự án được cấu trúc theo phong cách Senior (Clean Architecture):
| - routes/client.php: Dành cho người dùng cuối
| - routes/partner.php: Dành cho chủ sân
| - routes/admin.php: Dành cho quản trị viên hệ thống
|
*/

require __DIR__.'/client.php';
require __DIR__.'/partner.php';
require __DIR__.'/admin.php';
