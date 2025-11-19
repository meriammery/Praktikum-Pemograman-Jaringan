<?php
$contracts = [
  [
    'Method' => 'GET',
    'Endpoint' => '/api/v1/version',
    'Description' => 'Menampilkan versi API yang sedang digunakan.',
    'ParamsBody' => '-',
    'Response' => '{ "version": "1.0.0" }'
  ],
  [
    'Method' => 'GET',
    'Endpoint' => '/api/v1/contract',
    'Description' => 'Menampilkan dokumentasi kontrak seluruh endpoint API.',
    'ParamsBody' => '-',
    'Response' => '{ "message": "Daftar kontrak API v1" }'
  ],
  [
    'Method' => 'GET',
    'Endpoint' => '/api/v1/health',
    'Description' => 'Memeriksa status server API apakah berjalan normal.',
    'ParamsBody' => '-',
    'Response' => '{ "status": "ok", "time": "2025-11-12T10:00:00+08:00" }'
  ],
  [
    'Method' => 'POST',
    'Endpoint' => '/api/v1/auth/login',
    'Description' => 'Melakukan autentikasi pengguna dan menghasilkan token JWT.',
    'ParamsBody' => '{ "email": "flamueryy@gmail.com", "password": "223611016" }',
    'Response' => '{ "token": "<JWT_TOKEN>" }'
  ],
  [
    'Method' => 'GET',
    'Endpoint' => '/api/v1/users',
    'Description' => 'Mengambil daftar semua pengguna (dengan paginasi).',
    'ParamsBody' => '?page=1&per_page=10',
    'Response' => '{ "data": [{ "id":1, "name":"Admin" }], "meta": { "page":1, "per_page":10 } }'
  ],
  [
    'Method' => 'GET',
    'Endpoint' => '/api/v1/users/{id}',
    'Description' => 'Menampilkan data detail pengguna berdasarkan ID.',
    'ParamsBody' => '-',
    'Response' => '{ "id":1, "name":"Admin", "email":"admin@gmail.com" }'
  ],
  [
    'Method' => 'POST',
    'Endpoint' => '/api/v1/users',
    'Description' => 'Menambahkan pengguna baru ke dalam sistem.',
    'ParamsBody' => '{ "name":"Meriam",
     "email":"flamueryy@gmail.com",
      "password":"223611016", 
      "role":"user" }',
    'Response' => '{ "success":true, "message":"User berhasil ditambahkan" }'
  ],
  [
    'Method' => 'PUT',
    'Endpoint' => '/api/v1/users/{id}',
    'Description' => 'Memperbarui data pengguna berdasarkan ID tertentu.',
    'ParamsBody' => '{ "name":"Meriam Update",
     "email":"flamueryy@gmail.com",
      "role":"admin" }',
    'Response' => '{ "success":true, "message":"User berhasil diupdate" }'
  ],
  [
    'Method' => 'DELETE',
    'Endpoint' => '/api/v1/users/{id}',
    'Description' => 'Menghapus pengguna berdasarkan ID tertentu.',
    'ParamsBody' => '-',
    'Response' => '{ "deleted": true }'
  ],
  [
    'Method' => 'POST',
    'Endpoint' => '/api/v1/upload',
    'Description' => 'Mengunggah file ke server (misalnya gambar atau dokumen).',
    'ParamsBody' => 'Form-Data: { "file": [pilih file dari komputer] }',
    'Response' => '{ "success": true, "file_url": "http://localhost/uploads/nama_file.jpg" }'
  ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>API Contract v1 - PHP Native</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f7fa;
      color: #333;
      margin: 0;
      padding: 20px;
    }

    h2 {
      text-align: center;
      color: #000000ff;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    th {
      background: #001affff;
      color: white;
      text-align: left;
      padding: 12px;
      font-size: 15px;
    }

    td {
      border-bottom: 1px solid #ddd;
      padding: 10px;
      vertical-align: top;
    }

    tr:hover {
      background-color: #f1e8ff;
    }

    pre {
      margin: 0;
      white-space: pre-wrap;
      word-wrap: break-word;
      font-size: 13px;
      background: #f8f8f8;
      border-radius: 5px;
      padding: 6px;
    }

    p {
      text-align: center;
      margin-top: 25px;
      font-size: 14px;
      color: #555;
    }

    /* Responsif */
    @media (max-width: 768px) {
      table, thead, tbody, th, td, tr { display: block; }
      th { display: none; }
      td {
        border: none;
        position: relative;
        padding-left: 50%;
      }
      td::before {
        position: absolute;
        top: 10px;
        left: 10px;
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
        font-weight: bold;
        color: #4A148C;
      }
      td:nth-of-type(1)::before { content: "Method"; }
      td:nth-of-type(2)::before { content: "Endpoint"; }
      td:nth-of-type(3)::before { content: "Deskripsi"; }
      td:nth-of-type(4)::before { content: "Params/Body"; }
      td:nth-of-type(5)::before { content: "Respon"; }
    }
  </style>
</head>
<body>
  <h2>API Contract v1 – PHP Native</h2>
  <table>
    <thead>
      <tr>
        <th>Method</th>
        <th>Endpoint</th>
        <th>Deskripsi</th>
        <th>Params/Body</th>
        <th>Respon</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($contracts as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['Method']) ?></td>
        <td><?= htmlspecialchars($c['Endpoint']) ?></td>
        <td><?= htmlspecialchars($c['Description']) ?></td>
        <td><pre><?= htmlspecialchars($c['ParamsBody']) ?></pre></td>
        <td><pre><?= htmlspecialchars($c['Response']) ?></pre></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p>Versi API: v1.0.0 | Dibuat oleh <strong>Meriam</strong> © <?= date('Y') ?> | Praktikum Jaringan</p>
</body>
</html>
