<?php
session_start();
if ($_SESSION['username'] == null) {
	header('location:../login.php');
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
	<meta charset="UTF-8" />
	<link rel="icon" href="../assets/icon.png" />
	<link rel="stylesheet" href="../css/admin.css" />
	<!-- Boxicons CDN Link -->
	<link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Catshop Admin | Input Categories</title>
	<style>
		.form-categories { max-width: 500px; }
		.form-categories label { display: block; margin-top: 12px; font-weight: 500; }
		.form-categories input,
		.form-categories textarea {
			width: 100%;
			padding: 8px 10px;
			margin-top: 4px;
			border: 1px solid #ccc;
			border-radius: 6px;
			font-family: inherit;
			box-sizing: border-box;
		}
		.form-categories .aksi { margin-top: 18px; display: flex; gap: 10px; align-items: center; }
		.form-categories button {
			padding: 8px 18px;
			border: none;
			border-radius: 6px;
			background: #0a2647;
			color: #fff;
			cursor: pointer;
		}
		.form-categories a { color: #333; text-decoration: none; }
	</style>
</head>

<body>
	<div class="sidebar">
		<div class="logo-details">
			<i class="bx bx-category"></i>
			<span class="logo_name">CatShop</span>
		</div>
		<ul class="nav-links">
			<li>
				<a href="../admin.php">
					<i class="bx bx-grid-alt"></i>
					<span class="links_name">Dashboard</span>
				</a>
			</li>
			<li>
				<a href="../categories/categories.php" class="active">
					<i class="bx bx-box"></i>
					<span class="links_name">Categories</span>
				</a>
			</li>
			<li>
				<a href="../transaction/transaction.php">
					<i class="bx bx-list-ul"></i>
					<span class="links_name">Transaction</span>
				</a>
			</li>
			<li>
				<a href="../logout.php">
					<i class="bx bx-log-out"></i>
					<span class="links_name">Log out</span>
				</a>
			</li>
		</ul>
	</div>

	<section class="home-section">
		<nav>
			<div class="sidebar-button">
				<i class="bx bx-menu sidebarBtn"></i>
			</div>
			<div class="profile-details">
				<span class="admin_name">Catshop Admin</span>
			</div>
		</nav>

		<div class="home-content">
			<h3>Input Categories</h3>

			<form class="form-categories" action="categories-proses.php" method="post" enctype="multipart/form-data">
				<label for="categories">Categories</label>
				<input type="text" id="categories" name="categories" placeholder="Nama kategori">

				<label for="price">Price</label>
				<input type="number" id="price" name="price" placeholder="Contoh: 50000">

				<label for="description">Description</label>
				<textarea id="description" name="description" rows="4" placeholder="Deskripsi kategori"></textarea>

				<label for="photo">Photo</label>
				<input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png">

				<div class="aksi">
					<button type="submit" name="simpan">Simpan</button>
					<a href="categories.php">Batal</a>
				</div>
			</form>
		</div>
	</section>

	<script>
		let sidebar = document.querySelector(".sidebar");
		let sidebarBtn = document.querySelector(".sidebarBtn");
		sidebarBtn.onclick = function() {
			sidebar.classList.toggle("active");
			if (sidebar.classList.contains("active")) {
				sidebarBtn.classList.replace("bx-menu", "bx-menu-alt-right");
			} else sidebarBtn.classList.replace("bx-menu-alt-right", "bx-menu");
		};
	</script>
</body>

</html>