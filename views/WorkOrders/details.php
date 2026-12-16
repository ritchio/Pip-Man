<h1>Work Order #<?php echo (int)$data['work_order']['id']; ?> Details</h1>
<ul class="title-menu">
    <li><a href="<?php echo $this->controller_url; ?>" target="content">Back to work orders</a></li>
</ul>

<h2>Existing details</h2>
<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Item</th>
            <th>Description</th>
            <th>Quantity</th>
            <th>Price</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($data['details'])) : ?>
            <?php foreach ($data['details'] as $detail) : ?>
                <tr>
                    <td><?php echo (int)$detail['id']; ?></td>
                    <td><?php echo $detail['product_id'] !== null ? 'Product' : 'Material'; ?></td>
                    <td><?php echo htmlspecialchars($detail['product_name'] ?? $detail['material_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($detail['detail'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string)$detail['quantity'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string)$detail['price'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="6">No details have been added to this work order.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<div class="card">
    <div class="card-header">
        <h2>Add detail</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="<?php echo $this->controller_url; ?>/addDetail/<?php echo (int)$data['work_order']['id']; ?>" id="addWorkOrderDetailForm" target="content">
            <div class="input-group">
                <span class="input-group-text">Product (choose one):</span>
                <select name="product_id" id="product_id" class="form-control">
                    <option value="">Select a product</option>
                    <?php foreach ($data['products'] as $product) : ?>
                        <option value="<?php echo (int)$product['id']; ?>"><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <span class="input-group-text">Material (choose one):</span>
                <select name="material_id" id="material_id" class="form-control">
                    <option value="">Select a material</option>
                    <?php foreach ($data['materials'] as $material) : ?>
                        <option value="<?php echo (int)$material['id']; ?>"><?php echo htmlspecialchars($material['name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <span class="input-group-text">Description:</span>
                <input type="text" name="detail" id="detail" class="form-control" required>
            </div>
            <div class="input-group">
                <span class="input-group-text">Quantity:</span>
                <input type="number" name="quantity" id="quantity" class="form-control" min="0.001" step="0.001" required>
            </div>
            <div class="input-group">
                <span class="input-group-text">Price:</span>
                <input type="number" name="price" id="price" class="form-control" min="0" step="0.01" required>
            </div>
            <button type="submit" class="btn btn-primary">Add detail</button>
        </form>
    </div>
</div>

