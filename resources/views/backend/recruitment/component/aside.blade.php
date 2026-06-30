<div class="ibox w">
    <div class="ibox-title">
        <h5>Thông tin tuyển dụng</h5>
    </div>
    <div class="ibox-content">
        <div class="row mb15">
            <div class="col-lg-12">
                <div class="form-row">
                    <label class="control-label">Loại hình <span class="text-danger">(*)</span></label>
                    <input 
                        type="text" 
                        name="type" 
                        value="{{ old('type', ($recruitment->type) ?? '') }}" 
                        placeholder="Ví dụ: Toàn thời gian" 
                        class="form-control"
                        autocomplete="off"
                    >
                </div>
            </div>
        </div>
        <div class="row mb15">
            <div class="col-lg-12">
                <div class="form-row">
                    <label class="control-label">Tỉnh/Thành phố <span class="text-danger">(*)</span></label>
                    <input 
                        type="text" 
                        name="province" 
                        value="{{ old('province', ($recruitment->province) ?? '') }}" 
                        placeholder="Ví dụ: Hà Nội" 
                        class="form-control"
                        autocomplete="off"
                    >
                </div>
            </div>
        </div>
        <div class="row mb15">
            <div class="col-lg-12">
                <div class="form-row">
                    <label class="control-label">Ngày hết hạn</label>
                    <input 
                        type="date" 
                        name="expiry_date" 
                        value="{{ old('expiry_date', (isset($recruitment->expiry_date) && !empty($recruitment->expiry_date)) ? \Carbon\Carbon::parse($recruitment->expiry_date)->format('Y-m-d') : '') }}" 
                        class="form-control"
                    >
                </div>
            </div>
        </div>
        <div class="row mb15">
            <div class="col-lg-12">
                <div class="form-row">
                    <label class="control-label">Sắp xếp</label>
                    <input 
                        type="number" 
                        name="order" 
                        value="{{ old('order', ($recruitment->order) ?? 0) }}" 
                        class="form-control text-right"
                    >
                </div>
            </div>
        </div>
    </div>
</div>

<div class="ibox w">
    <div class="ibox-title">
        <h5>{{ __('messages.image') }}</h5>
    </div>
    <div class="ibox-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-row">
                    <span class="image img-cover image-target"><img src="{{ (old('image', ($recruitment->image) ?? '' ) ? old('image', ($recruitment->image) ?? '')   :  'backend/img/not-found.jpg') }}" alt=""></span>
                    <input type="hidden" name="image" value="{{ old('image', ($recruitment->image) ?? '' ) }}">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="ibox w">
    <div class="ibox-title">
        <h5>{{ __('messages.advange') }}</h5>
    </div>
    <div class="ibox-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-row">
                    <div class="mb15">
                        <select name="publish" class="form-control setupSelect2" id="">
                            @foreach(__('messages.publish') as $key => $val)
                            <option {{ $key == old('publish', (isset($recruitment->publish)) ? $recruitment->publish : '2') ? 'selected' : '' }} value="{{ $key }}">{{ $val }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
