@include('backend.dashboard.component.breadcrumb', ['title' => $config['seo'][$config['method']]['title']])
@include('backend.dashboard.component.formError')
@php
    $url =
        $config['method'] == 'create' ? route('distribution.store') : route('distribution.update', $distribution->id);
@endphp
<form action="{{ $url }}" method="post" class="box">
    @csrf
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-9">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5>Thông tin chung</h5>
                    </div>
                    <div class="ibox-content">
                        <div class="row mb15">
                            <div class="col-lg-6">
                                <div class="form-row">
                                    <label for="" class="control-label text-left">Tên Cửa Hàng <span
                                            class="text-danger">(*)</span></label>
                                    <input type="text" name="name"
                                        value="{{ old('name', $distribution->name ?? '') }}" class="form-control"
                                        placeholder="" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-row">
                                    <label for="" class="control-label text-left">Số điện thoại <span
                                            class="text-danger">(*)</span></label>
                                    <input type="text" name="phone"
                                        value="{{ old('phone', $distribution->phone ?? '') }}" class="form-control"
                                        placeholder="" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="row mb15">
                            <div class="col-lg-12">
                                <div class="form-row">
                                    <label for="" class="control-label text-left">Email <span
                                            class="text-info">(Tùy chọn)</span></label>
                                    <input type="email" name="email"
                                        value="{{ old('email', $distribution->email ?? '') }}" class="form-control"
                                        placeholder="" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ibox">
                    <div class="ibox-title">
                        <h5>Vị trí & Địa chỉ</h5>
                    </div>
                    <div class="ibox-content">
                        <div class="row mb15">
                            <div class="col-lg-6">
                                <div class="form-row">
                                    <label for="" class="control-label text-left">Tỉnh/Thành phố <span
                                            class="text-danger">(*)</span></label>
                                    <select name="province_id" class="form-control setupSelect2 province location"
                                        data-target="districts">
                                        <option value="0">[Chọn Tỉnh/Thành phố]</option>
                                        @if (isset($provinces))
                                            @foreach ($provinces as $province)
                                                <option @if (old('province_id', $distribution->province_id ?? '') == $province->code) selected @endif
                                                    value="{{ $province->code }}">{{ $province->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-row">
                                    <label for="" class="control-label text-left">Quận/Huyện <span
                                            class="text-danger">(*)</span></label>
                                    <select name="district_id" class="form-control districts setupSelect2 location"
                                        data-target="wards">
                                        <option value="0">[Chọn Quận/Huyện]</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row mb15">
                            <div class="col-lg-12">
                                <div class="form-row">
                                    <label for="" class="control-label text-left">Địa chỉ chi tiết <span
                                            class="text-danger">(*)</span></label>
                                    <input type="text" name="address"
                                        value="{{ old('address', $distribution->address ?? '') }}"
                                        class="form-control" placeholder="" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="row mb15">
                            <div class="col-lg-6">
                                <div class="form-row">
                                    <label for="" class="control-label text-left">Vĩ độ (Latitude)</label>
                                    <input type="text" name="lat"
                                        value="{{ old('lat', $distribution->lat ?? '') }}" class="form-control"
                                        placeholder="Ví dụ: 21.0285" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-row">
                                    <label for="" class="control-label text-left">Kinh độ (Longitude)</label>
                                    <input type="text" name="lng"
                                        value="{{ old('lng', $distribution->lng ?? '') }}" class="form-control"
                                        placeholder="Ví dụ: 105.8542" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ibox">
                    <div class="ibox-title">
                        <h5>Nhúng bản đồ Google Map (iframe / link tọa độ)</h5>
                    </div>
                    <div class="ibox-content">
                        <div class="row mb15">
                            <div class="col-lg-12">
                                <div class="form-row">
                                    <label for="" class="control-label text-left">Bản đồ (Iframe nhúng hoặc
                                        Tọa độ)</label>
                                    <textarea name="map" class="form-control" rows="5"
                                        placeholder='Ví dụ: <iframe src="https://www.google.com/maps/embed?pb=..." ...></iframe>'>{{ old('map', $distribution->map ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5>Trạng thái hoạt động</h5>
                    </div>
                    <div class="ibox-content">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-row">
                                    <label for="" class="control-label text-left mb10">Tình trạng</label>
                                    <select name="publish" class="form-control setupSelect2">
                                        <option value="2"
                                            {{ old('publish', $distribution->publish ?? 2) == 2 ? 'selected' : '' }}>
                                            Hoạt động</option>
                                        <option value="1"
                                            {{ old('publish', $distribution->publish ?? 2) == 1 ? 'selected' : '' }}>
                                            Không hoạt động</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('backend.dashboard.component.button')
    </div>
</form>

<script>
    var province_id = '{{ isset($distribution->province_id) ? $distribution->province_id : old('province_id') }}'
    var district_id = '{{ isset($distribution->district_id) ? $distribution->district_id : old('district_id') }}'
</script>
