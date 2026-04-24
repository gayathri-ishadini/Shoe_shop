<?php
if(isset($_GET['edit_id'])){
    $edit_id = $_GET['edit_id'];
    $edit_stmt = $db->prepare("SELECT s.*, isup.item_id FROM supplier s LEFT JOIN item_supplier isup ON s.supplier_id=isup.supplier_id WHERE s.supplier_id=?");
    $edit_stmt->execute([$edit_id]);
    $edit_supplier = $edit_stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<form method="POST">
    <input type="hidden" name="supplier_id" value="<?= $edit_supplier['supplier_id'] ?? '' ?>">
    <select name="item_id" class="form-select" required>
        <option value="">Select Item</option>
        <?php foreach($items as $item): ?>
        <option value="<?= $item['id'] ?>" <?= ($edit_supplier['item_id'] ?? '')==$item['id']?'selected':'' ?>>
            <?= $item['item_code'].' - '.$item['description'] ?>
        </option>
        <?php endforeach; ?>
    </select>

    <input type="text" name="supplier_name" class="form-control" required value="<?= $edit_supplier['supplier_name'] ?? '' ?>">
    <input type="text" name="contact" class="form-control" value="<?= $edit_supplier['contact'] ?? '' ?>">
    <input type="email" name="email" class="form-control" value="<?= $edit_supplier['email'] ?? '' ?>">
    <input type="text" name="address" class="form-control" value="<?= $edit_supplier['address'] ?? '' ?>">
    <input type="text" name="account_no" class="form-control" value="<?= $edit_supplier['account_no'] ?? '' ?>">

    <button type="submit" name="assign" class="btn btn-success"><?= isset($edit_supplier)?'Update Supplier':'Assign Supplier' ?></button>
</form>