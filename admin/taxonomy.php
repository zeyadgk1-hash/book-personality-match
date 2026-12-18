<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

$type = req_str($_GET, 'type', 10);
$meta = taxonomy_meta($type);
if (!$meta) {
    $type = 'genres';
    $meta = taxonomy_meta($type);
}

$errors = [];
$newName = '';

if (is_post()) {
    csrf_verify();
    $action = req_str($_POST, 'action', 10);
    $id     = (int) req_str($_POST, 'id', 10);
    $name   = req_str($_POST, 'name', $meta['max'] + 10);

    if ($action === 'add' || $action === 'rename') {
        $newName = $name;
        if ($name === '') {
            $errors['name'] = $meta['label'] . ' name is required.';
        } elseif (str_len($name) > $meta['max']) {
            $errors['name'] = 'Name must be ' . $meta['max'] . ' characters or fewer.';
        }
        if (!$errors) {
            try {
                if ($action === 'add') {
                    taxonomy_create($type, $name);
                    flash('success', $meta['label'] . ' "' . $name . '" added.');
                } else {
                    taxonomy_rename($type, $id, $name);
                    flash('success', $meta['label'] . ' renamed.');
                }
                redirect('admin/taxonomy.php?type=' . $type);
            } catch (PDOException $e) {
                if (!is_duplicate_error($e)) {
                    throw $e;
                }
                $errors['name'] = 'That name already exists.';
            }
        }
        if ($action === 'rename' && $errors) {
            flash('error', $errors['name']);
            redirect('admin/taxonomy.php?type=' . $type);
        }
    } elseif ($action === 'delete') {
        taxonomy_delete($type, $id);
        flash('success', $meta['label'] . ' deleted.');
        redirect('admin/taxonomy.php?type=' . $type);
    }
}

render('admin/taxonomy', [
    'pageTitle' => 'Manage ' . $type,
    'active'    => 'admin',
    'adminTab'  => $type,
    'type'      => $type,
    'meta'      => $meta,
    'items'     => taxonomy_list($type),
    'errors'    => $errors,
    'newName'   => $newName,
]);
