<?php

return [
    'required' => 'Kolom :attribute wajib diisi.',
    'string' => 'Kolom :attribute harus berupa teks.',
    'email' => 'Kolom :attribute harus berupa alamat email yang valid.',
    'integer' => 'Kolom :attribute harus berupa angka bulat.',
    'exists' => ':attribute tidak ditemukan.',
    'unique' => ':attribute sudah digunakan.',
    'date' => 'Kolom :attribute harus berupa tanggal yang valid.',
    'date_format' => 'Kolom :attribute harus berformat :format.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Password saat ini salah.',
    'min' => [
        'string' => 'Kolom :attribute minimal :min karakter.',
    ],
    'max' => [
        'string' => 'Kolom :attribute maksimal :max karakter.',
    ],
    'password' => [
        'letters' => 'Password harus mengandung setidaknya satu huruf.',
        'mixed' => 'Password harus mengandung huruf besar dan kecil.',
        'numbers' => 'Password harus mengandung setidaknya satu angka.',
        'symbols' => 'Password harus mengandung setidaknya satu simbol.',
        'uncompromised' => 'Password ini pernah muncul dalam kebocoran data. Pilih password lain.',
    ],
    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'title' => 'judul',
        'description' => 'deskripsi',
        'deadline' => 'tenggat',
        'body' => 'komentar',
        'position' => 'posisi',
        'column_id' => 'kolom',
    ],
];
