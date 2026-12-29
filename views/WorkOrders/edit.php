<h1>Work Orders</h1>
<ul class="title-menu">
    <li><a href="<?php echo $this->controller_url; ?>" target="content">Back</a></li>
</ul>

<div class="card">
    <div class="card-header">
        <h2>Edit Work Order</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="<?php echo $this->controller_url; ?>/edit/<?php echo (int)$data['work_order']['id']; ?>" id="editWorkOrderForm" target="content">
            <div class="input-group">
                <span class="input-group-text">Client:</span>
                <select name="client_id" id="client_id" class="form-control" required>
                    <?php foreach ($data['clients'] as $client) : ?>
                        <option value="<?php echo (int)$client['id']; ?>" <?php echo ((int)$data['work_order']['client_id'] === (int)$client['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($client['name'] . ' ' . $client['last_name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <span class="input-group-text">Order status:</span>
                <select name="order_status_id" id="order_status_id" class="form-control" required>
                    <?php foreach ($data['order_statuses'] as $status) : ?>
                        <option value="<?php echo (int)$status['id']; ?>" <?php echo ((int)$data['work_order']['order_status_id'] === (int)$status['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($status['name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <span class="input-group-text">Payment method:</span>
                <select name="payment_method_id" id="payment_method_id" class="form-control" required>
                    <?php foreach ($data['payment_methods'] as $method) : ?>
                        <option value="<?php echo (int)$method['id']; ?>" <?php echo ((int)$data['work_order']['payment_method_id'] === (int)$method['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($method['name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <span class="input-group-text">Payment status:</span>
                <select name="payment_status_id" id="payment_status_id" class="form-control" required>
                    <?php foreach ($data['payment_statuses'] as $status) : ?>
                        <option value="<?php echo (int)$status['id']; ?>" <?php echo ((int)$data['work_order']['payment_status_id'] === (int)$status['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($status['name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <span class="input-group-text">Delivery date:</span>
                <input type="date" name="delivery_date" id="delivery_date" class="form-control" value="<?php echo htmlspecialchars(substr((string)($data['work_order']['delivery_date'] ?? ''), 0, 10), ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="input-group">
                <span class="input-group-text">Shipping:</span>
                <select name="shipping" id="shipping" class="form-control" required>
                    <option value="1" <?php echo ((int)$data['work_order']['shipping'] === 1) ? 'selected' : ''; ?>>Yes</option>
                    <option value="0" <?php echo ((int)$data['work_order']['shipping'] === 0) ? 'selected' : ''; ?>>No</option>
                </select>
            </div>
            <div class="input-group">
                <span class="input-group-text">Shipping cost:</span>
                <input type="number" name="shipping_cost" id="shipping_cost" class="form-control" min="0" step="0.01" value="<?php echo htmlspecialchars((string)$data['work_order']['shipping_cost'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="input-group">
                <span class="input-group-text">Total:</span>
                <input type="number" name="total_price" id="total_price" class="form-control" min="0" step="0.01" value="<?php echo htmlspecialchars((string)$data['work_order']['total_price'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
