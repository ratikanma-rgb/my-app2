@extends('layout')

@section('title', 'เขียนบทความ')

@section('content')
    <h2 class="my-4">เขียนบทความใหม่</h2>
    <hr>

    <div class="card p-4 shadow-sm bg-dark text-light border-secondary">
        <!-- 1. เปลี่ยน action ให้ส่งไปที่ route('insert') -->
        <form action="{{ route('insert') }}" method="POST">
            <!-- 2. เพิ่ม @csrf ป้องกัน Error 419 -->
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">ชื่อบทความ</label>
                <!-- 3. เพิ่ม name="title", value="{{ old('title') }}" และแสดงข้อความแจ้งเตือนเมื่อ Validation ไม่ผ่าน -->
                <input type="text" 
                       name="title" 
                       id="title" 
                       class="form-style form-control text-light border-0 @error('title') is-invalid @enderror" 
                       placeholder="กรอกชื่อบทความ"
                       value="{{ old('title') }}">
                
                @error('title')
                    <div class="invalid-feedback text-danger d-block mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>
           
            <div class="mb-3">
                <label for="content" class="form-label">เนื้อหาบทความ</label>
                <!-- 4. เพิ่ม name="content" และ {{ old('content') }} -->
                <textarea name="content" 
                          id="content" 
                          rows="5" 
                          class="form-control text-light border-0 @error('content') is-invalid @enderror" 
                          placeholder="พิมพ์เนื้อหาที่นี่...">{{ old('content') }}</textarea>
                
                @error('content')
                    <div class="invalid-feedback text-danger d-block mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>
          
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">บันทึกบทความ</button>
                <a href="{{ route('blogs') }}" class="btn btn-outline-light">ยกเลิก</a>
            </div>
        </form>
    </div>
@endsection