@extends('admin.layout')
@section('title', 'Danh mục sản phẩm')
@section('admin_content')
<div class="page-heading heading-row"><div><p class="eyebrow">QUẢN LÝ CATALOG</p><h1>Danh mục sản phẩm</h1></div><a class="btn" href="{{ route('category.create') }}">+ Thêm danh mục</a></div>
<div class="table-card"><div class="table-wrap"><table>
<thead><tr><th>#</th><th>Tên danh mục</th><th>Slug</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
<tbody>
@forelse($categories as $category)
<tr>
<td>{{ $category->category_id }}</td><td><strong>{{ $category->category_name }}</strong></td><td>{{ $category->slug_category_product }}</td>
<td><span class="status {{ $category->category_status ? 'on' : 'off' }}">{{ $category->category_status ? 'Hiển thị' : 'Đang ẩn' }}</span></td>
<td class="actions">
<form method="POST" action="{{ route('category.toggle', $category->category_id) }}">@csrf @method('PATCH')<button class="link-button" type="submit">{{ $category->category_status ? 'Ẩn' : 'Hiện' }}</button></form>
<a href="{{ route('category.edit', $category->category_id) }}">Sửa</a>
<form method="POST" action="{{ route('category.destroy', $category->category_id) }}" onsubmit="return confirm('Bạn có chắc muốn xóa danh mục này?')">@csrf @method('DELETE')<button class="link-button danger" type="submit">Xóa</button></form>
</td></tr>
@empty<tr><td colspan="5" class="empty">Chưa có danh mục sản phẩm.</td></tr>@endforelse
</tbody></table></div>{{ $categories->links() }}</div>
@endsection
