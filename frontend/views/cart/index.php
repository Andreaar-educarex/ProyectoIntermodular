<h1>Carrito</h1>

<table class="table">
    <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Subtotal</th>
        <th></th>
    </tr>

    <?php foreach ($products as $item): ?>
        <tr>
            <td><?= $item['product']->nombre ?></td>
            <td><?= $item['qty'] ?></td>
            <td><?= $item['product']->precio ?> €</td>
            <td><?= $item['subtotal'] ?> €</td>
            <td>
                <a href="/cart/remove?id=<?= $item['product']->id_producto ?>">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Total: <?= $total ?> €</h3>

<a href="/cart/clear" class="btn btn-danger">Vaciar carrito</a>