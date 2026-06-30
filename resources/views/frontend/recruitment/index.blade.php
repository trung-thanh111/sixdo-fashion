@extends('frontend.homepage.layout')

@section('content')
    <main id="main" class="row-content c-box_root main-content">
        <div class="container row-item">
            <div class="c-box_list--career">
                <div class="container">
                    <div class="title-section">
                        <h1 class="c-title_module">TUYỂN DỤNG</h1>
                        <h2 class="hide">TUYỂN DỤNG</h2>
                        <p class="c-summary">Vui lòng xem các danh mục bên dưới để biết thêm thông tin về các vị trí đang
                            tuyển dụng và cách thức ứng tuyển.</p>
                    </div>

                    <div class="table-area">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>VỊ TRÍ TUYỂN DỤNG</th>
                                    <th>LOẠI HÌNH</th>
                                    <th>TỈNH/THÀNH PHỐ</th>
                                    <th>NGÀY HẾT HẠN</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($recruitments) > 0)
                                    @foreach ($recruitments as $rec)
                                        @php
                                            $lang = $rec->languages->first()->pivot;
                                            $url = write_url($lang->canonical);
                                        @endphp
                                        <tr>
                                            <td data-title="Vị trí tuyển dụng">
                                                <h3 class="c-name">
                                                    <a class="name" href="{{ $url }}"
                                                        title="{{ $lang->name }}">
                                                        {{ $lang->name }}
                                                    </a>
                                                </h3>
                                            </td>
                                            <td data-title="Loại hình">{{ $lang->type }}</td>
                                            <td data-title="Tỉnh/Thành phố">{{ $lang->province }}</td>
                                            <td data-title="Ngày hết hạn">
                                                {{ isset($rec->expiry_date) && !empty($rec->expiry_date) ? \Carbon\Carbon::parse($rec->expiry_date)->format('d.m.Y') : 'Không giới hạn' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4"
                                            style="text-align: center; padding: 40px 10px; color: #888; font-size: 15px;">
                                            Không tìm thấy vị trí tuyển dụng nào.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    @include('frontend.component.pagination-2', ['model' => $recruitments])
                </div>
            </div>
        </div>
    </main>
@endsection
