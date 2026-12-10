<aside class="sidebar">
    <section class="panel">
        <h3>Danh mục sản phẩm</h3>
        @forelse($categories as $category)
            <a class="side-link" href="{{ route('category.show', $category->slug_category_product) }}">
                {{ $category->category_name }}
            </a>
        @empty
            <p class="muted">Chưa có danh mục.</p>
        @endforelse
    </section>
    <section class="panel">
        <h3>Thương hiệu</h3>
        @forelse($brands as $brand)
            <a class="side-link" href="{{ route('brand.show', $brand->brand_slug) }}">
                {{ $brand->brand_name }}
            </a>
        @empty
            <p class="muted">Chưa có thương hiệu.</p>
        @endforelse
    </section>
</aside>
