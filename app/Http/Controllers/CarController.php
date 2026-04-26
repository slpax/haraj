<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarController extends Controller
{
    // 1. دالة الـ Index: المسؤولة عن عرض الماركات في صفحة (land_page)
    public function index() {
        // فئات السيارات المطلوبة في المشروع
        $brands = ['Mazda', 'Kia', 'Hyundai', 'Toyota'];
        
        return view('land_page', compact('brands'));
    }

    // 2. دالة الـ ListCar: المسؤولة عن عرض السيارات وتفاصيلها وفلترتها
    public function ListCar($brand = null) {
        
        // مصفوفة السيارات (المستودع) تحتوي على: الرقم، الاسم، الماركة، السعر، الصورة، والمواصفات
        $allCars = [
            [
                'id' => 1, 
                'name' => 'Mazda 6', 
                'brand' => 'Mazda', 
                'price' => 95000, 
                'image' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?q=80&w=400',
                'specs' => 'محرك 2.5 لتر، 188 حصان، فتحة سقف'
            ],
            [
                'id' => 2, 
                'name' => 'Kia K5', 
                'brand' => 'Kia', 
                'price' => 88000, 
                'image' => 'https://images.unsplash.com/photo-1619767886558-efdc259cde1a?q=80&w=400',
                'specs' => 'محرك تيربو، شاشة 10.25 بوصة'
            ],
            [
                'id' => 3, 
                'name' => 'Hyundai Sonata', 
                'brand' => 'Hyundai', 
                'price' => 105000, 
                'image' => 'img/image copy.png',
                'specs' => 'نظام قيادة ذكي، مقاعد جلد'
            ],
            [
                'id' => 4, 
                'name' => 'Toyota Camry', 
                'brand' => 'Toyota', 
                'price' => 112000, 
                'image' => 'img/image.png',
                'specs' => 'نظام هايبرد، توفير وقود ممتاز'
            ],
        ];

        // منطق الفلترة (تمرين رقم 21)
        if ($brand) {
            // إذا اختار المستخدم ماركة معينة، نقوم بتصفية المصفوفة
            $Car = array_filter($allCars, function($item) use ($brand) {
                return $item['brand'] == $brand;
            });
        } else {
            // إذا لم يختار، نعرض جميع السيارات
            $Car = $allCars;
        }

        // إرسال البيانات لصفحة car.blade.php
        return view('car', compact('Car', 'brand'));
    }
}