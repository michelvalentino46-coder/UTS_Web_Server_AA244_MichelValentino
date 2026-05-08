<?php
require_once 'koneksi.php';

class Produk extends Database {
    
    public function tambahProduk($nama, $jenis, $stok) {
        if ($stok < 0) {
            return "<script>alert('Gagal: Stok tidak boleh minus!');</script>";
        }
        $stmt = $this->conn->prepare("INSERT INTO products (nama_produk, jenis, stok) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $nama, $jenis, $stok);
        return $stmt->execute() ? "<script>alert('Produk ditambahkan');</script>" : "<script>alert('Error sistem');</script>";
    }

    public function getSemuaProduk() {
        $result = $this->conn->query("SELECT * FROM products ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function cekStatusStok($stok) {
        return ($stok < 5) ? "<b style='color: red;'>Stok Menipis</b>" : "<span style='color: green;'>Aman</span>";
    }

    public function prosesTransaksi($id_produk, $jumlah_beli) {
        if ($jumlah_beli <= 0) return "<script>alert('Jumlah minimal 1');</script>";

        $stmtCek = $this->conn->prepare("SELECT stok FROM products WHERE id = ?");
        $stmtCek->bind_param("i", $id_produk);
        $stmtCek->execute();
        $data = $stmtCek->get_result()->fetch_assoc();

        if ($data['stok'] < $jumlah_beli) {
            return "<script>alert('Gagal: Stok kurang!');</script>";
        }

        $stok_baru = $data['stok'] - $jumlah_beli;
        $stmtUpdate = $this->conn->prepare("UPDATE products SET stok = ? WHERE id = ?");
        $stmtUpdate->bind_param("ii", $stok_baru, $id_produk);
        $stmtUpdate->execute();

        $stmtTrans = $this->conn->prepare("INSERT INTO transactions (product_id, jumlah) VALUES (?, ?)");
        $stmtTrans->bind_param("ii", $id_produk, $jumlah_beli);
        $stmtTrans->execute();

        return "<script>alert('Transaksi sukses');</script>";
    }

    public function getRekapTransaksi() {
        $query = "SELECT t.id, p.nama_produk, p.jenis, t.jumlah, t.tanggal 
                  FROM transactions t JOIN products p ON t.product_id = p.id ORDER BY t.tanggal DESC";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>