<table class="table table-striped table-bordered">
    <thead>
    <tr>
        <th style="width:50px;">
            <input type="checkbox" value="" id="checkAll" class="input-checkbox">
        </th>
        <th>Vị trí tuyển dụng</th>
        <th>Loại hình</th>
        <th>Tỉnh/Thành phố</th>
        <th>Ngày hết hạn</th>
        @include('backend.dashboard.component.languageTh')
        <th style="width:80px;" class="text-center">{{ __('messages.tableOrder') }}</th>
        <th class="text-center" style="width:100px;">{{ __('messages.tableStatus') }}</th>
        <th class="text-center" style="width:100px;">{{ __('messages.tableAction') }}</th>
    </tr>
    </thead>
    <tbody>
        @if(isset($recruitments) && is_object($recruitments))
            @foreach($recruitments as $recruitment)
            <tr id="{{ $recruitment->id }}">
                <td>
                    <input type="checkbox" value="{{ $recruitment->id }}" class="input-checkbox checkBoxItem">
                </td>
                <td>
                    <div class="uk-flex uk-flex-middle">
                        <div class="image mr5">
                            <div class="img-cover image-post"><img src="{{ thumb(image($recruitment->image), 80, 50) }}" alt=""></div>
                        </div>
                        <div class="main-info">
                            <div class="name"><span class="maintitle">{{ $recruitment->name }}</span></div>
                        </div>
                    </div>
                </td>
                <td>
                    {{ $recruitment->type }}
                </td>
                <td>
                    {{ $recruitment->province }}
                </td>
                <td>
                    {{ (isset($recruitment->expiry_date) && !empty($recruitment->expiry_date)) ? \Carbon\Carbon::parse($recruitment->expiry_date)->format('d.m.Y') : 'Không giới hạn' }}
                </td>
                @include('backend.dashboard.component.languageTd', ['model' => $recruitment, 'modeling' => 'Recruitment'])
                <td>
                    <input type="text" name="order" value="{{ $recruitment->order }}" class="form-control sort-order text-right" data-id="{{ $recruitment->id }}" data-model="{{ $config['model'] }}">
                </td>
                <td class="text-center js-switch-{{ $recruitment->id }}"> 
                    <input type="checkbox" value="{{ $recruitment->publish }}" class="js-switch status " data-field="publish" data-model="{{ $config['model'] }}" {{ ($recruitment->publish == 2) ? 'checked' : '' }} data-modelId="{{ $recruitment->id }}" />
                </td>
                <td class="text-center"> 
                    <a href="{{ route('recruitment.edit', $recruitment->id) }}" class="btn btn-success"><i class="fa fa-edit"></i></a>
                    <a href="{{ route('recruitment.delete', $recruitment->id) }}" class="btn btn-danger"><i class="fa fa-trash"></i></a>
                </td>
            </tr>
            @endforeach
        @endif
    </tbody>
</table>
{{  $recruitments->links('pagination::bootstrap-4') }}
