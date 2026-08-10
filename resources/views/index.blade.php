@extends('layout')

@section('title')
    หน้าแรก
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Hero Section -->
            <div class="card p-5 text-center mb-5 border-0 shadow-lg"
                style="background: rgba(255, 255, 255, 0.7); border: 1px solid rgba(244, 114, 182, 0.2) !important; border-radius: 24px; backdrop-filter: blur(12px);">
                <div class="mb-4">
                    <span class="badge px-3 py-2 text-uppercase fw-semibold"
                        style="background: rgba(244, 114, 182, 0.15); color: #db2777; border: 1px solid rgba(244, 114, 182, 0.3); border-radius: 30px;">Welcome
                        to our Space</span>
                </div>
                <h1 class="display-4 fw-bold mb-3"
                    style="background: linear-gradient(135deg, #ec4899 0%, #db2777 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    ยินดีต้อนรับเข้าสู่เว็บไซต์ของฉัน
                </h1>
                <p class="lead mx-auto mb-4" style="max-width: 700px; font-size: 1.15rem; line-height: 1.8; color: #701a75;">
                    เราสร้างสรรค์ประสบการณ์เว็บไซต์ยุคใหม่ที่รวดเร็ว สวยงาม และตอบโจทย์ทุกการใช้งานของคุณอย่างเป็นเลิศ
                    ค้นพบมุมมองใหม่ๆ ไปกับเราได้แล้ววันนี้
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('blogs') }}" class="btn text-white px-4 py-3 fw-semibold shadow-sm"
                        style="background: linear-gradient(135deg, #f472b6 0%, #ec4899 100%); border: none; border-radius: 12px; transition: transform 0.2s;">
                        <i class="bi bi-book me-2"></i> อ่านบทความของเรา
                    </a>
                    <a href="{{ route('abouts') }}" class="btn px-4 py-3 fw-semibold"
                        style="border-radius: 12px; border: 1px solid rgba(244, 114, 182, 0.4); background: rgba(255, 255, 255, 0.8); color: #831843;">
                        <i class="bi bi-info-circle me-2" style="color: #ec4899;"></i> เรียนรู้เกี่ยวกับเรา
                    </a>
                </div>
            </div>

            <!-- Features Grid -->
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 p-4 border-0 shadow-sm"
                        style="background: rgba(255, 255, 255, 0.75); border: 1px solid rgba(244, 114, 182, 0.2) !important; border-radius: 20px; backdrop-filter: blur(10px); transition: all 0.3s ease;">
                        <div class="fs-1 mb-3">
                            <i class="bi bi-lightning-charge-fill" style="color: #ec4899;"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #831843;">รวดเร็ว & ทรงพลัง</h5>
                        <p class="mb-0" style="color: #9d4c6e; line-height: 1.6;">ระบบทำงานอย่างมีประสิทธิภาพด้วยสถาปัตยกรรมที่ทันสมัย
                            โหลดข้อมูลได้ทันใจ
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4 border-0 shadow-sm"
                        style="background: rgba(255, 255, 255, 0.75); border: 1px solid rgba(244, 114, 182, 0.2) !important; border-radius: 20px; backdrop-filter: blur(10px); transition: all 0.3s ease;">
                        <div class="fs-1 mb-3">
                            <i class="bi bi-palette-fill" style="color: #f472b6;"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #831843;">ดีไซน์พรีเมียม</h5>
                        <p class="mb-0" style="color: #9d4c6e; line-height: 1.6;">ตกแต่งหน้าตาผู้ใช้งานด้วยความพิถีพิถัน สบายตา รองรับทุกขนาดหน้าจอ</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4 border-0 shadow-sm"
                        style="background: rgba(255, 255, 255, 0.75); border: 1px solid rgba(244, 114, 182, 0.2) !important; border-radius: 20px; backdrop-filter: blur(10px); transition: all 0.3s ease;">
                        <div class="fs-1 mb-3">
                            <i class="bi bi-shield-check" style="color: #fb7185;"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #831843;">ปลอดภัย & มั่นใจ</h5>
                        <p class="mb-0" style="color: #9d4c6e; line-height: 1.6;">ข้อมูลของคุณได้รับการปกป้องด้วยมาตรฐานความปลอดภัยระดับสูง</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection