<h1>Meus produtos</h1>
@forelse ($products as $product)
<div>{{ $product->name }} - R$ {{ $product->price }}</div>
@empty
<p>Nenhum produto ainda</p>
@endforelse