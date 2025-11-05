<?php

namespace App\Http\Controllers;

// 1. TAMBAHKAN IMPORT INI
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

// 2. PASTIKAN 'extends BaseController'
abstract class Controller extends BaseController
{
    // 3. TAMBAHKAN TRAIT INI
    use AuthorizesRequests, ValidatesRequests;
}
