<table class="table table-striped table-bordered">
    <thead>
    <tr>
        <th style="width:50px;">
            <input type="checkbox" value="" id="checkAll" class="input-checkbox">
        </th>
        <th>{{ __('messages.tableName') }}</th>
        @include('backend.dashboard.component.languageTh')
        <th style="width:80px;" class="text-center">{{ __('messages.tableOrder') }}</th>
        <th class="text-center" style="width:100px;">{{ __('messages.tableStatus') }}</th>
        <th class="text-center" style="width:100px;">{{ __('messages.tableAction') }}</th>
    </tr>
    </thead>
    <tbody>
        @if(isset($galleries) && is_object($galleries))
            @foreach($galleries as $gallery)
            <tr id="{{ $gallery->id }}">
                <td>
                    <input type="checkbox" value="{{ $gallery->id }}" class="input-checkbox checkBoxItem">
                </td>
                <td>
                    <div class="uk-flex uk-flex-middle">
                        <div class="image mr5">
                            <div class="img-cover image-post"><img src="{{ thumb(image($gallery->image), 80, 50) }}" alt=""></div>
                        </div>
                        <div class="main-info">
                            <div class="name"><span class="maintitle">{{ $gallery->name }} ({{ $gallery->viewed ?? 0 }})</span></div>
                            <div class="catalogue">
                                <span class="text-danger">{{ __('messages.tableGroup') }} </span>
                                @foreach($gallery->gallery_catalogues as $val)
                                @foreach($val->gallery_catalogue_language as $cat)
                                <a href="{{ route('gallery.index', ['gallery_catalogue_id' => $val->id]) }}" title="">{{ $cat->name }}</a>
                                @endforeach
                                @endforeach
                            </div>
                        </div>
                    </div>
                </td>
                @include('backend.dashboard.component.languageTd', ['model' => $gallery, 'modeling' => 'Gallery'])
                <td>
                    <input type="text" name="order" value="{{ $gallery->order }}" class="form-control sort-order text-right" data-id="{{ $gallery->id }}" data-model="{{ $config['model'] }}">
                </td>
                <td class="text-center js-switch-{{ $gallery->id }}"> 
                    <input type="checkbox" value="{{ $gallery->publish }}" class="js-switch status " data-field="publish" data-model="{{ $config['model'] }}" {{ ($gallery->publish == 2) ? 'checked' : '' }} data-modelId="{{ $gallery->id }}" />
                </td>
                <td class="text-center"> 
                    <a href="{{ route('gallery.edit', $gallery->id) }}" class="btn btn-success"><i class="fa fa-edit"></i></a>
                    <a href="{{ route('gallery.delete', $gallery->id) }}" class="btn btn-danger"><i class="fa fa-trash"></i></a>
                </td>
            </tr>
            @endforeach
        @endif
    </tbody>
</table>
{{  $galleries->links('pagination::bootstrap-4') }}
