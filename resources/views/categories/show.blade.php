<h1>{{ $category->NAME }}</h1>
<p>{{ $category->description }}</p>

<h2>Товари:</h2>

<ul>
@foreach($products as $product)
    <li>
        <a href="{{ route('products.show', $product->id) }}">
            {{ $product->NAME }} — {{ $product->price }} грн
        </a>
    </li>
@endforeach
</ul>

<a href="{{ route('categories.index') }}">Назад</a>
