<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Menu Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        /* Biar gambar nggak kegedean di HP */
        .img-menu {
            width: 50px;
            height: 50px;
            object-fit: cover;
        }
        @media (max-width: 768px) {
            .container { margin-top: 20px !important; }
            h5 { font-size: 1.1rem; }
            .btn-sm { padding: 0.4rem 0.6rem; }
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5 mb-5">
    <div class="row g-4"> <div class="col-12 col-lg-4">
            <div class="card mb-4 shadow-sm border-primary">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Tambah Kategori</h5>
                    <form action="<?= base_url('menu/add_category') ?>" method="post">
                        <input type="text" name="name" class="form-control mb-2" placeholder="Contoh: Food, Drink" required>
                        <button class="btn btn-primary w-100">Simpan Kategori</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Tambah Menu</h5>
                    <form action="<?= base_url('menu/add_menu') ?>" method="post" enctype="multipart/form-data">
                        <select name="id_category" class="form-select mb-2" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="text" name="name" class="form-control mb-2" placeholder="Nama Menu" required>
                        <input type="number" name="price" class="form-control mb-2" placeholder="Harga" required>
                        <input type="number" name="stock" class="form-control mb-2" placeholder="Stok" required>
                        <input type="text" name="image_link" class="form-control mb-2" placeholder="Link Gambar (Opsional)">
                        <button class="btn btn-success w-100">Simpan Menu</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white p-0">
                    <ul class="nav nav-tabs nav-fill card-header-tabs m-0" id="myTab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active fw-bold" id="menu-tab" data-bs-toggle="tab" data-bs-target="#menu-pane" type="button">Menu</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link fw-bold" id="cat-tab" data-bs-toggle="tab" data-bs-target="#cat-pane" type="button">Kategori</button>
                        </li>
                    </ul>
                </div>
                <div class="card-body tab-content p-0"> <div class="tab-pane fade show active" id="menu-pane">
                        <div class="table-responsive"> <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga/Stok</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
									<?php foreach($menus as $m): ?>
									<tr>
										<td style="min-width: 150px;">
											<div class="d-flex align-items-center">
												<img src="<?= $m['link_image'] ?>" class="rounded img-menu me-2" onerror="this.src='https://via.placeholder.com/50'">
												<div>
													<div class="fw-bold text-dark"><?= $m['name'] ?></div>
													<div class="text-muted" style="font-size: 0.75rem;">
														<span class="badge bg-secondary">ID: <?= $m['id'] ?></span> 
														<span class="ms-1"><?= $m['category_name'] ?></span>
													</div>
												</div>
											</div>
										</td>
										<td>
											<div class="text-primary fw-bold">Rp<?= number_format($m['price'], 0, ',', '.') ?></div>
											<small class="badge bg-light text-dark border">Stok: <?= $m['stock'] ?></small>
										</td>
										<td class="text-center" style="min-width: 120px;">
											<button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editMenu<?= $m['id'] ?>">
												<i class="fas fa-pencil"></i>
											</button>
											<a href="<?= base_url('menu/delete_menu/'.$m['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus menu?')">
												<i class="fas fa-trash"></i>
											</a>
										</td>
									</tr>
									<div class="modal fade" id="editMenu<?= $m['id'] ?>" tabindex="-1" aria-hidden="true">
										<div class="modal-dialog">
											<div class="modal-content">
												<form action="<?= base_url('menu/update_menu/'.$m['id']) ?>" method="post">
													<div class="modal-header">
														<h5 class="modal-title">Edit Menu: <?= $m['name'] ?></h5>
														<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
													</div>
													<div class="modal-body">
														<p class="mb-1 text-muted small">Kategori</p>
														<select name="id_category" class="form-select mb-2" required>
															<?php foreach($categories as $cat): ?>
																<option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $m['id_category']) ? 'selected' : '' ?>>
																	<?= $cat['name'] ?>
																</option>
															<?php endforeach; ?>
														</select>

														<p class="mb-1 text-muted small">Nama Product</p>
														<input type="text" name="name" class="form-control mb-2" value="<?= $m['name'] ?>" required>
														
														<p class="mb-1 text-muted small">Harga</p>
														<input type="number" name="price" class="form-control mb-2" value="<?= $m['price'] ?>" required>
														
														<p class="mb-1 text-muted small">Stock</p>
														<input type="number" name="stock" class="form-control mb-2" value="<?= $m['stock'] ?>" required>

														<p class="mb-1 text-muted small">Link Gambar</p>
														<input type="text" name="image_link" class="form-control mb-2" value="<?= $m['link_image'] ?>">
													</div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
														<button type="submit" class="btn btn-primary">Simpan Perubahan</button>
													</div>
												</form>
											</div>
										</div>
									</div>
									<?php endforeach; ?>
								</tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade p-3" id="cat-pane">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Nama Kategori</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($categories as $cat): if($cat["id"] == 1){ continue; } ?>
                                    <tr>
                                        <td><?= $cat['name'] ?></td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editCat<?= $cat['id'] ?>">Edit</button>
                                            <a href="<?= base_url('menu/delete_category/'.$cat['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
