<table class="table table-striped table-bordered">
    <thead>
    <tr>
        <th>
            <input type="checkbox" value="" id="checkAll" class="input-checkbox">
        </th>
        <th>Tên Cửa Hàng</th>
        <th>Số điện thoại</th>
        <th>Địa chỉ</th>
        <th class="text-center">Tình Trạng</th>
        <th class="text-center">Thao tác</th>
    </tr>
    </thead>
    <tbody>
        @if(isset($distributions) && is_object($distributions))
            @foreach($distributions as $item)
            <tr>
                <td>
                    <input type="checkbox" value="{{ $item->id }}" class="input-checkbox checkBoxItem">
                </td>
                <td>
                    <span class="text-success">{{ $item->name }}</span>
                </td>
                <td>
                    {{ $item->phone }}
                </td>
                <td>
                    {{ $item->address }}
                </td>
                <td class="text-center js-switch-{{ $item->id }}"> 
                    <input type="checkbox" value="{{ $item->publish }}" class="js-switch status " data-field="publish" data-model="{{ $config['model'] }}" {{ ($item->publish == 2) ? 'checked' : '' }} data-modelId="{{ $item->id }}" />
                </td>
                <td class="text-center"> 
                    <a href="{{ route('distribution.edit', $item->id) }}" class="btn btn-success"><i class="fa fa-edit"></i></a>
                    <a href="{{ route('distribution.delete', $item->id) }}" class="btn btn-danger"><i class="fa fa-trash"></i></a>
                </td>
            </tr>
            @endforeach
        @endif
    </tbody>
</table>
{{ $distributions->links('pagination::bootstrap-4') }}
