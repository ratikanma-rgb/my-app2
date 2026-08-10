@extends('layout')

@section('title')
เกี่ยวกับเรา
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-lg mb-4" style="background: rgba(255, 255, 255, 0.7); border: 1px solid rgba(244, 114, 182, 0.2) !important; border-radius: 24px; backdrop-filter: blur(12px);">
            <div class="card-body p-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="p-3 rounded-circle d-flex align-items-center justify-content-center" style="background: rgba(244, 114, 182, 0.15); width: 60px; height: 60px;">
                        <i class="bi bi-info-circle-fill fs-3" style="color: #ec4899 !important;"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0" style="color: #831843;">เกี่ยวกับเรา</h2>
                        <p class="mb-0" style="color: #9d4c6e;">ข้อมูลเกี่ยวกับระบบและผู้พัฒนาโปรเจกต์นี้</p>
                    </div>
                </div>
                
                <hr style="border-color: rgba(244, 114, 182, 0.2);">

                <div class="row g-4 my-2">
                    <div class="col-sm-6">
                        <div class="p-4 rounded-4" style="background: rgba(255, 255, 255, 0.8); border: 1px solid rgba(244, 114, 182, 0.15);">
                            <span class="d-block small mb-1" style="color: #9d4c6e;">ผู้พัฒนาระบบ</span>
                            <span class="fs-5 fw-bold" style="color: #831843;"><i class="bi bi-person-fill me-2" style="color: #ec4899;"></i>{{ $name }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-4 rounded-4" style="background: rgba(255, 255, 255, 0.8); border: 1px solid rgba(244, 114, 182, 0.15);">
                            <span class="d-block small mb-1" style="color: #9d4c6e;">วันที่อัปเดต</span>
                            <span class="fs-5 fw-bold" style="color: #831843;"><i class="bi bi-calendar3 me-2" style="color: #f472b6;"></i>{{ $date }}</span>
                        </div>
                    </div>
                </div>

                <hr style="border-color: rgba(244, 114, 182, 0.2);">

                <p class="lead mt-4" style="color: #701a75; line-height: 1.8;">
                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Voluptatem eveniet, quis odit architecto illum
                    dicta earum totam aliquam id, corrupti consectetur delectus corporis sapiente minus. Amet optio inventore ipsa ut!
                </p>
            </div>
        </div>
    </div>
</div>
@endsection