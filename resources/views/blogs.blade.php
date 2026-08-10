@extends('layout')

@section('title')
    บทความ
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="p-3 rounded-circle d-flex align-items-center justify-content-center"
                        style="background: rgba(244, 114, 182, 0.15); width: 60px; height: 60px;">
                        <i class="bi bi-journal-text fs-3" style="color: #ec4899 !important;"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0" style="color: #831843;">บทความทั้งหมด</h2>
                        <p class="mb-0" style="color: #9d4c6e !important;">คลังสาระและเรื่องราวดีๆ ที่เราอยากแบ่งปัน</p>
                    </div>
                </div>
                <a href="/create" class="btn text-white font-semibold px-4 py-2 rounded-pill shadow-sm"
                    style="background: linear-gradient(135deg, #f472b6 0%, #ec4899 100%); border: none;">
                    <i class="bi bi-plus-lg me-1"></i> เพิ่มบทความ
                </a>
            </div>

            <div class="row g-4">
                @foreach ($blogs as $item)
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm"
                            style="background: rgba(255, 255, 255, 0.7); border: 1px solid rgba(244, 114, 182, 0.2) !important; border-radius: 20px; backdrop-filter: blur(12px); transition: transform 0.2s, box-shadow 0.2s;">
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge px-3 py-2"
                                        style="border-radius: 30px; font-size: 0.8rem; 
                                        background: {{ $item['status'] ? 'rgba(16, 185, 129, 0.15)' : 'rgba(244, 63, 94, 0.15)' }};
                                        color: {{ $item['status'] ? '#047857' : '#be123c' }};
                                        border: 1px solid {{ $item['status'] ? 'rgba(16, 185, 129, 0.3)' : 'rgba(244, 63, 94, 0.3)' }};">
                                        <i class="bi {{ $item['status'] ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }} me-1"></i>
                                        {{ $item['status'] ? 'เผยแพร่แล้ว' : 'แบบร่าง' }}
                                    </span>
                                    <span class="small" style="color: #9d4c6e;"><i class="bi bi-clock me-1"></i> 5 mins read</span>
                                </div>

                                <h4 class="fw-bold mb-3" style="color: #831843;">{{ $item['title'] }}</h4>
                                <p class="flex-grow-1" style="color: #701a75; line-height: 1.7; font-size: 0.95rem;">
                                    {{ $item['content'] }}
                                </p>

                                <hr style="border-color: rgba(244, 114, 182, 0.2);">
                                <div class="d-flex align-items-center justify-content-between mt-auto">
                                    <a href="#"
                                        class="btn btn-link p-0 text-decoration-none fw-semibold d-inline-flex align-items-center"
                                        style="color: #db2777;">
                                        อ่านเพิ่มเติม <i class="bi bi-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection