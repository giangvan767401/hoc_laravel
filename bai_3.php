<?php
$ten = "hihi";
$kieu = gettype($ten);
echo "$kieu";

$a = "5" + 3;          // 8, PHP tự đổi chuỗi "5" thành số
$b = (int) "12abc";    // 12, lấy phần số đầu chuỗi
$c = (string) 15;      // "15"
$d = (bool) "";        // false
$e = intval("7.9");    // 7, cắt phần thập phân

var_dump(5 == "5");     // bool(true)  : chỉ so giá trị, PHP tự ép kiểu
var_dump(5 === "5");    // bool(false) : so cả giá trị lẫn kiểu