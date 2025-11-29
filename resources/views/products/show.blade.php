<h1>{{ $product->name }}</h1>

<p>{{ $product->description }}</p>

<p>Ціна: {{ $product->price }} грн</p>

<p>Категорія: {{ $product->category->NAME }}</p>

<a href="{{ route('categories.index') }}">Назад до категорій</a>
