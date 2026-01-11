<?php 
include 'koneksi.php'; 
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$edit_mode = false;
$id_edit = "";
$judul_edit = "";
$deskripsi_edit = "";
$spek_edit = "";
$link_edit = "";

// 1. LOGIKA HAPUS
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    $query_gambar = mysqli_query($conn, "SELECT cover FROM games WHERE id = '$id'");
    $data = mysqli_fetch_assoc($query_gambar);
    if ($data['cover'] && file_exists("uploads/".$data['cover'])) unlink("uploads/".$data['cover']);
    mysqli_query($conn, "DELETE FROM games WHERE id = '$id'");
    header("Location: admin.php");
    exit();
}

// 2. LOGIKA EDIT (Ambil Data)
if (isset($_GET['aksi']) && $_GET['aksi'] == 'edit') {
    $edit_mode = true;
    $id_edit = $_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM games WHERE id = '$id_edit'");
    $data_edit = mysqli_fetch_assoc($res);
    if ($data_edit) {
        $judul_edit = $data_edit['judul'];
        $deskripsi_edit = $data_edit['deskripsi'];
        $spek_edit = $data_edit['spesifikasi'];
        $link_edit = $data_edit['link_download'];
    }
}

// 3. LOGIKA SIMPAN & UPDATE
if (isset($_POST['simpan'])) {
    $id = $_POST['id_game'];
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $spesifikasi = $_POST['spesifikasi'];
    $link = $_POST['link'];

    if ($id == "") {
        // TAMBAH BARU
        $nama_file = $_FILES['cover']['name'];
        move_uploaded_file($_FILES['cover']['tmp_name'], "uploads/" . $nama_file);
        mysqli_query($conn, "INSERT INTO games (judul, cover, deskripsi, spesifikasi, link_download) 
                             VALUES ('$judul', '$nama_file', '$deskripsi', '$spesifikasi', '$link')");
    } else {
        // UPDATE
        $update_gambar = "";
        if (!empty($_FILES['cover']['name'])) {
            $nama_file = $_FILES['cover']['name'];
            move_uploaded_file($_FILES['cover']['tmp_name'], "uploads/" . $nama_file);
            $update_gambar = ", cover='$nama_file'";
        }
        mysqli_query($conn, "UPDATE games SET judul='$judul', deskripsi='$deskripsi', spesifikasi='$spesifikasi', link_download='$link' $update_gambar WHERE id='$id'");
    }
    header("Location: admin.php");
    exit();   
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - GameCounter</title>
    <style>
    .header-admin {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 10px;
        border-bottom: 1px solid #334155;
    }
.btn-logout {
        background: #f87171;
        color: white;
        padding: 8px 16px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
    }
.btn-logout:hover {
    background: #dc2626;
}
* { 
        box-sizing: border-box; 
    }

       body { 
        font-family: 'Inter', sans-serif; 
        background: #0f172a; 
        color: white; 
        padding: 20px; 
        margin: 0;
    }
        .container { 
        max-width: 900px; /* Batasi lebar maksimal form */
        margin: 0 auto; 
        background: #1e293b; 
        padding: 30px; 
        border-radius: 16px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }
    /* Memastikan semua input & textarea patuh pada batas kotak */
    input[type="text"], 
    input[type="file"],
        textarea { 
        width: 100%; /* Memaksa lebar mengikuti container */
        padding: 12px; 
        margin: 10px 0 20px 0; 
        border-radius: 8px; 
        border: 1px solid #334155; 
        background: #0f172a; 
        color: white; 
        display: block; /* Memastikan elemen mengambil baris sendiri */
        font-family: inherit;
        resize: vertical; /* User hanya bisa tarik ke bawah, bukan ke samping */
    }
        /* Tombol Pilih Gambar Custom */
        .btn-pilih { background: #64748b; color: white; padding: 10px 20px; display: inline-block; cursor: pointer; border-radius: 8px; font-weight: bold; margin-bottom: 10px; }
        .btn-pilih:hover { background: #475569; }
        #file-upload { display: none; }
        #file-name { margin-left: 10px; font-style: italic; color: #94a3b8; }

       .btn-simpan {
        background: #38bdf8;
        color: #000;
        border: none;
        padding: 15px;
        width: 100%;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        font-size: 1rem;
    }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { border: 1px solid #334155; padding: 12px; text-align: left; }
        th { background: #0f172a; }
        .btn-action { text-decoration: none; font-weight: bold; margin-right: 10px; }
        .edit { color: #38bdf8; }
        .hapus { color: #f87171; }
    </style>
</head>
<body>

<div class="container">

<div class="header-admin">
        <h2 style="margin:0;"><?php echo $edit_mode ? "Edit Game" : "Tambah Game Baru"; ?></h2>
        <a href="logout.php" class="btn-logout" onclick="return confirm('Keluar dari Admin?')">LOGOUT</a>
    </div>

    <form action="admin.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_game" value="<?php echo $id_edit; ?>">
        
        <input type="text" name="judul" placeholder="Judul Game" value="<?php echo $judul_edit; ?>" required>


        <label for="file-upload" class="btn-pilih">Pilih Gambar Cover</label>
        <input id="file-upload" type="file" name="cover" accept="image/*" <?php echo $edit_mode ? "" : "required"; ?>>
        <span id="file-name">Belum ada file dipilih</span>
        
        <textarea name="deskripsi" placeholder="Deskripsi Singkat" rows="3"><?php echo $deskripsi_edit; ?></textarea>
        
        <textarea name="spesifikasi" placeholder="Spesifikasi Game (RAM, CPU, GPU)" rows="5"><?php echo $spek_edit; ?></textarea>

        <input type="text" name="link" placeholder="Link Download" value="<?php echo $link_edit; ?>" required>
        
        <button type="submit" name="simpan" class="btn-simpan">
            <?php echo $edit_mode ? "Update Game" : "Simpan Game"; ?>
        </button>
        <?php if($edit_mode) echo "<br><br><a href='admin.php' style='color:white;'>Batal Edit</a>"; ?>
    </form>

    <table>
        <thead>
            <tr>
                <th>Cover</th>
                <th>Judul</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM games ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($res)) {
                echo "<tr>
                        <td><img src='uploads/".$row['cover']."' width='50' style='border-radius:4px;'></td>
                        <td>".$row['judul']."</td>
                        <td>
                            <a href='admin.php?aksi=edit&id=".$row['id']."' class='btn-action edit'>Edit</a>
                            <a href='admin.php?aksi=hapus&id=".$row['id']."' class='btn-action hapus' onclick='return confirm(\"Hapus game ini?\")'>Hapus</a>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script>
    // Script agar nama file muncul saat dipilih
    const fileInput = document.getElementById('file-upload');
    const fileName = document.getElementById('file-name');

    fileInput.addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
            fileName.textContent = this.files[0].name;
        }
    });
</script>

</body>
</html>