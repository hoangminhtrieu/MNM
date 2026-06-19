<?php
class DefaultController
{
    public function index()
    {
        // Chuyển hướng về trang danh sách sản phẩm
        header('Location: /webbanhang/Product/index');
        exit;
    }
}
