@include('backend.dashboard.component.breadcrumb', ['title' => $config['seo']['destroy']['title'] ?? 'Xóa Tuyển dụng'])
@include('backend.dashboard.component.formError')
<form action="{{ route('recruitment.destroy', $recruitment->id) }}" method="post" class="box">
    @csrf
    @method('DELETE')
    @include('backend.dashboard.component.destroy', ['model' => $recruitment])
</form>
