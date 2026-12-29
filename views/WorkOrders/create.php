<h1>Work Orders</h1>
<ul class="title-menu">
    <li><a href="<?php echo $this->controller_url; ?>" target="content">Back</a></li>
</ul>

<div class="card">
    <div class="card-header">
        <h2>Create Work Order</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="<?php echo $this->controller_url; ?>/create" id="createWorkOrderForm" target="content">
            <div class="input-group">
                <span class="input-group-text">Client:</span>
                <select name="client_id" id="client_id" class="form-control" required>
                    <option value="">Select</option>
                    <?php foreach ($data['clients'] as $client) : ?>
                        <option value="<?php echo (int)$client['id']; ?>"><?php echo htmlspecialchars($client['name'] . ' ' . $client['last_name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <span class="input-group-text">Order status:</span>
                <select name="order_status_id" id="order_status_id" class="form-control" required>
                    <option value="">Select</option>
                    <?php foreach ($data['order_statuses'] as $status) : ?>
                        <option value="<?php echo (int)$status['id']; ?>"><?php echo htmlspecialchars($status['name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <span class="input-group-text">Payment method:</span>
                <select name="payment_method_id" id="payment_method_id" class="form-control" required>
                    <option value="">Select</option>
                    <?php foreach ($data['payment_methods'] as $method) : ?>
                        <option value="<?php echo (int)$method['id']; ?>"><?php echo htmlspecialchars($method['name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <span class="input-group-text">Payment status:</span>
                <select name="payment_status_id" id="payment_status_id" class="form-control" required>
                    <option value="">Select</option>
                    <?php foreach ($data['payment_statuses'] as $status) : ?>
                        <option value="<?php echo (int)$status['id']; ?>"><?php echo htmlspecialchars($status['name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <span class="input-group-text">Delivery date:</span>
                <input type="date" name="delivery_date" id="delivery_date" class="form-control">
            </div>
            <div class="input-group">
                <span class="input-group-text">Shipping:</span>
                <select name="shipping" id="shipping" class="form-control" required>
                    <option value="">Select</option>
                    <option value="1">Yes</option>
                    <option value="0">No</option>
                </select>
            </div>
            <div class="input-group">
                <span class="input-group-text">Shipping cost:</span>
                <input type="number" name="shipping_cost" id="shipping_cost" class="form-control" min="0" step="0.01" value="0.00" required>
            </div>
            <div class="input-group">
                <span class="input-group-text">Total:</span>
                <input type="number" name="total_price" id="total_price" class="form-control" min="0" step="0.01" required>
            </div>
            <button type="submit" class="btn btn-primary">Create</button>
        </form>
    </div>
</div>
