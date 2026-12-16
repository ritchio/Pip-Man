<h1>Work Orders</h1>
<ul class="title-menu">
    <li><a href="<?php echo $this->controller_url; ?>/create" target="content">Create</a></li>
</ul>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Order status</th>
            <th>Payment method</th>
            <th>Payment status</th>
            <th>Created</th>
            <th>Delivery date</th>
            <th>Shipping</th>
            <th>Shipping cost</th>
            <th>Total</th>
            <th>Created by</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($data)) : ?>
            <?php foreach ($data as $workOrder) : ?>
                <tr>
                    <td><?php echo htmlspecialchars((string)$workOrder['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($workOrder['client_name'] . ' ' . $workOrder['client_last_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($workOrder['order_status'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($workOrder['payment_method'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($workOrder['payment_status'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($workOrder['created_at'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($workOrder['delivery_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo ((int)$workOrder['shipping'] === 1) ? 'Yes' : 'No'; ?></td>
                    <td><?php echo htmlspecialchars((string)$workOrder['shipping_cost'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string)$workOrder['total_price'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($workOrder['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <a href="<?php echo $this->controller_url; ?>/details/<?php echo (int)$workOrder['id']; ?>" target="content" class="button">Details</a>
                        <a href="<?php echo $this->controller_url; ?>/edit/<?php echo (int)$workOrder['id']; ?>" target="content" class="button">Edit</a>
                        <a href="<?php echo $this->controller_url; ?>/delete/<?php echo (int)$workOrder['id']; ?>" target="content" class="button" data-confirm="Are you sure you want to delete this work order?">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="12">No work orders found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
