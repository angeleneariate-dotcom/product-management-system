<h1>Add Product</h1>

<form action="{{ route('products.store') }}" method="POST">
    @csrf

    Name: <input type="text" name="name"><br>
    Description: <input type="text" name="description"><br>
    Price: <input type="number" name="price"><br>
    Stock: <input type="number" name="stock"><br>

    <button type="submit">Save</button>
</form>