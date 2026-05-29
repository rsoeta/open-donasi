<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DonasiPostModel;
use App\Models\DonasiItemModel;

class Donasi extends BaseController
{
    protected $donasiModel;
    protected $itemModel;

    public function __construct()
    {
        $this->donasiModel = new DonasiPostModel();
        $this->itemModel   = new DonasiItemModel();
    }

    public function index()
    {
        $data = [
            'page_title' => 'Kelola Program Donasi',
            'donasi'     => $this->donasiModel->orderBy('id', 'DESC')->findAll()
        ];
        return view('admin/donasi/index', $data);
    }

    public function status($id, $aksi)
    {
        $status = ($aksi === 'close') ? 'ditutup' : 'aktif';
        $tanggal_ditutup = ($aksi === 'close') ? date('Y-m-d H:i:s') : null;

        $this->donasiModel->update($id, [
            'status_donasi'   => $status,
            'tanggal_ditutup' => $tanggal_ditutup
        ]);

        $pesan = ($aksi === 'close') ? 'Program donasi telah ditutup.' : 'Program donasi telah dibuka kembali.';
        return redirect()->to(base_url('admin/donasi'))->with('success', $pesan);
    }

    public function delete($id)
    {
        $donasi = $this->donasiModel->find($id);
        if ($donasi) {
            if (!empty($donasi['gambar']) && file_exists(FCPATH . 'uploads/' . $donasi['gambar'])) {
                unlink(FCPATH . 'uploads/' . $donasi['gambar']);
            }
            $this->donasiModel->delete($id);
            return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil dihapus']);
        }
        return $this->response->setJSON(['success' => false, 'message' => 'Data tidak ditemukan']);
    }

    // --- BAGIAN BARU: FORM TAMBAH ---
    public function create()
    {
        return view('admin/donasi/create', ['page_title' => 'Tambah Artikel Donasi']);
    }

    public function store()
    {
        $target = floatval(str_replace('.', '', $this->request->getPost('target_donasi')));
        $accepts_goods = $this->request->getPost('accepts_goods') ? 1 : 0;

        $gambar = null;
        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $gambar = time() . '_' . $fileGambar->getRandomName();
            $fileGambar->move(FCPATH . 'uploads', $gambar);
        }

        $dataPost = [
            'judul'         => $this->request->getPost('judul'),
            'gambar'        => $gambar,
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'target_donasi' => $target,
            'status'        => $this->request->getPost('status'),
            'status_donasi' => $this->request->getPost('status'),
            'accepts_goods' => $accepts_goods,
            'goods_note'    => $this->request->getPost('goods_note'),
        ];

        $this->donasiModel->insert($dataPost);
        $postId = $this->donasiModel->getInsertID();

        // Simpan Barang (Jika Ada)
        if ($accepts_goods) {
            $items = json_decode($this->request->getPost('items_json'), true);
            if (is_array($items)) {
                foreach ($items as $it) {
                    if (trim($it['name']) !== '') {
                        $this->itemModel->insert([
                            'donasi_post_id' => $postId,
                            'name'           => trim($it['name']),
                            'unit'           => trim($it['unit'] ?? 'pcs'),
                            'is_active'      => 1
                        ]);
                    }
                }
            }
        }

        return redirect()->to(base_url('admin/donasi'))->with('success', 'Program donasi berhasil ditambahkan!');
    }

    // --- BAGIAN BARU: FORM EDIT ---
    public function edit($id)
    {
        $donasi = $this->donasiModel->find($id);
        if (!$donasi) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $data = [
            'page_title' => 'Edit Artikel Donasi',
            'donasi'     => $donasi,
            'items'      => $this->itemModel->where('donasi_post_id', $id)->where('is_active', 1)->findAll()
        ];
        return view('admin/donasi/edit', $data);
    }

    public function update($id)
    {
        $donasi = $this->donasiModel->find($id);
        $target = floatval(str_replace('.', '', $this->request->getPost('target_donasi')));
        $accepts_goods = $this->request->getPost('accepts_goods') ? 1 : 0;

        $gambar = $donasi['gambar'];
        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            // Hapus gambar lama
            if (!empty($gambar) && file_exists(FCPATH . 'uploads/' . $gambar)) {
                unlink(FCPATH . 'uploads/' . $gambar);
            }
            $gambar = time() . '_' . $fileGambar->getRandomName();
            $fileGambar->move(FCPATH . 'uploads', $gambar);
        }

        $this->donasiModel->update($id, [
            'judul'         => $this->request->getPost('judul'),
            'gambar'        => $gambar,
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'target_donasi' => $target,
            'status'        => $this->request->getPost('status'),
            'status_donasi' => $this->request->getPost('status'),
            'accepts_goods' => $accepts_goods,
            'goods_note'    => $this->request->getPost('goods_note'),
        ]);

        // Logika Update Barang (Upsert & Deactivate)
        if ($accepts_goods) {
            $oldItemsData = $this->itemModel->where('donasi_post_id', $id)->where('is_active', 1)->findAll();
            $oldItems = [];
            foreach ($oldItemsData as $oi) {
                $oldItems[$oi['id']] = $oi;
            }

            $updatedIds = [];
            $itemsNew = json_decode($this->request->getPost('items_json'), true);

            if (is_array($itemsNew)) {
                foreach ($itemsNew as $it) {
                    $name = trim($it['name']);
                    $unit = trim($it['unit'] ?? 'pcs');
                    if ($name === '') continue;

                    $foundId = null;
                    foreach ($oldItems as $oid => $old) {
                        if ($old['name'] === $name && $old['unit'] === $unit) {
                            $foundId = $oid;
                            break;
                        }
                    }

                    if ($foundId) {
                        $updatedIds[] = $foundId; // Tetap aktif
                    } else {
                        $this->itemModel->insert([
                            'donasi_post_id' => $id,
                            'name'           => $name,
                            'unit'           => $unit,
                            'is_active'      => 1
                        ]);
                        $updatedIds[] = $this->itemModel->getInsertID();
                    }
                }
            }

            // Nonaktifkan yang tidak ada di list baru
            foreach ($oldItems as $oid => $old) {
                if (!in_array($oid, $updatedIds)) {
                    $this->itemModel->update($oid, ['is_active' => 0]);
                }
            }
        } else {
            // Jika checkbox barang dimatikan, nonaktifkan semua barang terkait
            $this->itemModel->where('donasi_post_id', $id)->set(['is_active' => 0])->update();
        }

        return redirect()->to(base_url('admin/donasi'))->with('success', 'Perubahan program donasi berhasil disimpan!');
    }

    // --- PENGGANTI UPLOAD_IMAGE.PHP UNTUK TINYMCE ---
    public function uploadImage()
    {
        $file = $this->request->getFile('file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = time() . '_' . $file->getRandomName();
            $file->move(FCPATH . 'uploads', $newName);

            return $this->response->setJSON([
                'location' => base_url('uploads/' . $newName)
            ]);
        }
        return $this->response->setStatusCode(400)->setJSON(['error' => 'Gagal mengupload file.']);
    }
}
