<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function blogs()
    {
        $blogs = [
            [
                'title' => 'บทความที่ 1',
                'content' => 'เนื้อหาบทความที่ 1',
                'status' => true,
            ],
            [
                'title' => 'บทความที่ 2',
                'content' => 'เนื้อหาบทความที่ 2',
                'status' => true,
            ],
            [
                'title' => 'บทความที่ 3',
                'content' => 'เนื้อหาบทความที่ 3',
                'status' => false,
            ],
            [
                'title' => 'บทความที่ 4',
                'content' => 'เนื้อหาบทความที่ 4',
                'status' => true,
            ],
            [
                'title' => 'บทความที่ 5',
                'content' => 'เนื้อหาบทความที่ 5',
                'status' => false,
            ],
        ];

        return view('blogs', compact('blogs'));
    }

    public function abouts()
    {
        $name = "Ratikan";
        $date = "12 กรกฎาคม 2026";
        return view("abouts", compact('name', 'date'));
    }   

    public function form()
    {    
        // เปลี่ยนเป็น 'create' หากลบไฟล์ form.blade.php แล้วใช้ create.blade.php
        return view("create"); 
    }

    public function insert(Request $request) 
    {
        // 1. ตรวจสอบข้อมูล Validation
        $request->validate(
            [
                'title' => 'required|max:30',
                'content' => 'required',
            ],
            [
                'title.required' => 'กรุณากรอกชื่อบทความ',
                'title.max' => 'ชื่อบทความต้องไม่เกิน 30 ตัวอักษร',
                'content.required' => 'กรุณากรอกเนื้อหาบทความ',
            ]
        );

        // 2. (ในอนาคต) โค้ดสำหรับบันทึกข้อมูลลง Database จะอยู่ตรงนี้

        // 3. ย้ายหน้ากลับไปยังหน้ารายการบทความเมื่อบันทึกเสร็จสิ้น
        return redirect()->route('blogs')->with('success', 'บันทึกบทความเรียบร้อยแล้ว');
    }
}