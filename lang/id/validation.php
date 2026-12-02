<?php

return [
    'required' => 'Kolom :attribute wajib diisi.',
    'email' => 'Kolom :attribute harus berupa alamat email yang valid.',
    'min' => [
        'string' => 'Kolom :attribute minimal harus :min karakter.',
        'numeric' => 'Kolom :attribute minimal harus :min.',
    ],
    'max' => [
        'string' => 'Kolom :attribute maksimal :max karakter.',
        'numeric' => 'Kolom :attribute maksimal :max.',
    ],
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'unique' => ':attribute sudah terdaftar.',
    'in' => 'Pilihan :attribute tidak valid.',
    'integer' => 'Kolom :attribute harus berupa angka.',
    'exists' => ':attribute yang dipilih tidak ditemukan.',
    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'kata sandi',
        'title' => 'judul',
        'description' => 'deskripsi',
        'comment' => 'komentar',
        'subject' => 'subjek',
        'message' => 'pesan',
    ],
];
