@extends('admin.layout')
@section('title', 'Thương hiệu sản phẩm')
@section('admin_content')
<div class="page-heading heading-row"><div><p class="eyebrow">QUẢN LÝ CATALOG</p><h1>Thương hiệu sản phẩm</h1></div><a class="btn" href="{{ route('brand.create') }}">+ Thêm thương hiệu</a></div>
<div class="table-card"><div class="table-wrap"><table>
<thead><tr><th>#</th><th>Tên thương hiệu</th><th>Slug</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
<tbody>
@forelse($brands as $brand)
<tr>
<td>{{ $brand->brand_id }}</td><td><strong>{{ $brand->brand_name }}</strong></td><td>{{ $brand->brand_slug }}</td>
<td><span class="status {{ $brand->brand_status ? 'on' : 'off' }}">{{ $brand->brand_status ? 'Hiển thị' : 'Đang ẩn' }}</span></td>
<td class="actions">
<form method="POST" action="{{ route('brand.toggle', $brand->brand_id) }}">@csrf @method('PATCH')<button class="link-button" type="submit">{{ $brand->brand_status ? 'Ẩn' : 'Hiện' }}</button></form>
<a href="{{ route('brand.edit', $brand->brand_id) }}">Sửa</a>
<form method="POST" action="{{ route('brand.destroy', $brand->brand_id) }}" onsubmit="return confirm('Bạn có chắc muốn xóa thương hiệu này?')">@csrf @method('DELETE')<button class="link-button danger" type="submit">Xóa</button></form>
</td></tr>
@empty<tr><td colspan="5" class="empty">Chưa có thương hiệu sản phẩm.</td></tr>@endforelse
</tbody></table></div>{{ $brands->links() }}</div>
@endsection
