<h1>Teste do Create</h1>
<form method="POST" action="{{ route('products.store') }}">
    @csrf

    <label for="name">Nome do Produto:</label>
    <input type="text" id="name" name="name"><br><br>

    <label for="description">Descrição do Produto:</label>
    <textarea id="description" name="description"></textarea><br><br>

    <label for="price">Preço do Produto:</label>
    <input type="text" id="price" name="price"><br><br>

    <label for="category_id">Categoria do Produto:</label>
    <select name="category_id" id="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>

    <input type="submit" value="Criar Produto">
</form>

