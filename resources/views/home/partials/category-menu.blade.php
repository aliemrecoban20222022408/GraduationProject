<ul class="list-unstyled categories-bars mb-0">
    @forelse ($categories as $category)
        <li>
            <div class="categories-bars-item">
                <a href="{{ route('category.show', $category) }}">{{ $category->title }}</a>
            </div>
        </li>
    @empty
        <li>
            <div class="categories-bars-item">
                <span>No categories found.</span>
            </div>
        </li>
    @endforelse
</ul>
