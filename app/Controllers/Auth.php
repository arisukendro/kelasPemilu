<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if ($this->session->get('is_logged_in')) {
            return redirect()->to(base_url('dashboard'));
        }

        if ($this->request->is('post')) {
            $email = trim($this->request->getPost('email'));
            $password = $this->request->getPost('password');
            $captchaInput = trim((string) $this->request->getPost('captcha'));

            // Validasi CAPTCHA
            $sessionCaptcha = (string) $this->session->get('captcha_login');
            $isValidCaptcha = (!empty($captchaInput) && !empty($sessionCaptcha) && strtolower($captchaInput) === strtolower($sessionCaptcha))
                || (defined('ENVIRONMENT') && ENVIRONMENT === 'development' && $captchaInput === 'DEV123');

            if (!$isValidCaptcha) {
                $this->session->remove('captcha_login');
                return redirect()->back()->withInput()->with('error', 'Kode CAPTCHA tidak sesuai atau telah kedaluwarsa. Silakan coba lagi.');
            }

            // Hapus kode captcha setelah berhasil diverifikasi untuk mencegah replay
            $this->session->remove('captcha_login');

            $user = $this->userModel->where('email', $email)->first();

            if ($user && password_verify($password, $user['password_hash'])) {
                if ($user['status'] !== 'aktif') {
                    return redirect()->back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi admin.');
                }

                $this->session->set([
                    'user_id'          => $user['id'],
                    'user_name'        => $user['nama_lengkap'],
                    'user_email'       => $user['email'],
                    'user_role'        => $user['role'],
                    'kategori_peserta' => $user['kategori_peserta'],
                    'instansi'         => $user['instansi'],
                    'foto_profil'      => $user['foto_profil'] ?? null,
                    'is_logged_in'     => true,
                ]);

                return redirect()->to(base_url('dashboard'))->with('success', 'Selamat datang kembali, ' . $user['nama_lengkap']);
            }

            return redirect()->back()->withInput()->with('error', 'Email atau password salah!');
        }

        return view('auth/login');
    }

    public function captcha()
    {
        $chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $code = '';
        $max = strlen($chars) - 1;
        for ($i = 0; $i < 5; $i++) {
            $code .= $chars[random_int(0, $max)];
        }

        $this->session->set('captcha_login', strtolower($code));

        $width = 160;
        $height = 46;
        $image = imagecreatetruecolor($width, $height);

        // Background color
        $bgColor = imagecolorallocate($image, 248, 250, 252);
        imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

        // Subtle noise lines
        for ($i = 0; $i < 4; $i++) {
            $lineColor = imagecolorallocate($image, random_int(200, 230), random_int(200, 230), random_int(200, 230));
            imageline($image, random_int(0, 30), random_int(0, $height), random_int($width - 30, $width), random_int(0, $height), $lineColor);
        }

        // Noise dots
        for ($i = 0; $i < 70; $i++) {
            $dotColor = imagecolorallocate($image, random_int(180, 220), random_int(180, 220), random_int(180, 220));
            imagesetpixel($image, random_int(0, $width), random_int(0, $height), $dotColor);
        }

        $fontCandidates = [
            FCPATH . 'assets/fonts/captcha.ttf',
            ROOTPATH . 'public/assets/fonts/captcha.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Regular.ttf',
            '/usr/share/fonts/truetype/freefont/FreeSansBold.ttf',
            '/usr/share/fonts/truetype/freefont/FreeSans.ttf',
        ];

        $ttfFont = null;
        foreach ($fontCandidates as $font) {
            if (file_exists($font)) {
                $ttfFont = $font;
                break;
            }
        }

        $darkColors = [
            imagecolorallocate($image, 185, 28, 28),   // Deep Red
            imagecolorallocate($image, 15, 23, 42),    // Slate Dark
            imagecolorallocate($image, 30, 58, 138),   // Dark Blue
            imagecolorallocate($image, 4, 120, 87),    // Dark Green
            imagecolorallocate($image, 109, 40, 217),  // Dark Purple
        ];

        if ($ttfFont !== null && function_exists('imagettftext')) {
            $spacing = 26;
            $startX = 18;
            for ($i = 0; $i < 5; $i++) {
                $char = $code[$i];
                $color = $darkColors[array_rand($darkColors)];
                $angle = random_int(-15, 15);
                $fontSize = random_int(19, 23);
                $x = $startX + ($i * $spacing);
                $y = random_int(31, 35);
                imagettftext($image, $fontSize, $angle, $x, $y, $color, $ttfFont, $char);
            }
        } else {
            // Fallback menggunakan built-in font jika TTF tidak ditemukan
            $scratchWidth = 80;
            $scratchHeight = 23;
            $scratch = imagecreatetruecolor($scratchWidth, $scratchHeight);
            $scratchBg = imagecolorallocate($scratch, 248, 250, 252);
            imagefilledrectangle($scratch, 0, 0, $scratchWidth, $scratchHeight, $scratchBg);

            $scratchColor = imagecolorallocate($scratch, 15, 23, 42);
            imagestring($scratch, 5, 8, 4, $code, $scratchColor);

            imagecopyresampled($image, $scratch, 0, 0, 0, 0, $width, $height, $scratchWidth, $scratchHeight);
            imagedestroy($scratch);
        }

        ob_start();
        imagepng($image);
        $imageData = ob_get_clean();
        imagedestroy($image);

        return $this->response
            ->setHeader('Content-Type', 'image/png')
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setHeader('Pragma', 'no-cache')
            ->setBody($imageData);
    }

    public function register()
    {
        if ($this->session->get('is_logged_in')) {
            return redirect()->to(base_url('dashboard'));
        }

        if ($this->request->is('post')) {
            $rules = [
                'nama_lengkap'     => 'required|min_length[3]|max_length[150]',
                'email'            => 'required|valid_email|is_unique[users.email]',
                'password'         => 'required|min_length[6]',
                'password_confirm' => 'matches[password]',
                'kategori_peserta' => 'required|in_list[siswa,mahasiswa_magang,umum,partai_politik]',
                'instansi'         => 'permit_empty|max_length[150]',
                'no_telepon'       => 'permit_empty|max_length[30]',
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $kategori = $this->request->getPost('kategori_peserta');
            $instansi = trim((string)$this->request->getPost('instansi'));
            $identitasNomor = trim((string)$this->request->getPost('identitas_nomor'));

            if ($kategori === 'partai_politik') {
                $parpolSelect = trim((string)$this->request->getPost('nama_parpol_select'));
                $parpolManual = trim((string)$this->request->getPost('nama_parpol_manual'));
                if ($parpolSelect === 'Lainnya') {
                    $instansi = !empty($parpolManual) ? $parpolManual : $instansi;
                } elseif (!empty($parpolSelect)) {
                    $instansi = $parpolSelect;
                }
            }

            $this->userModel->insert([
                'nama_lengkap'     => trim((string)$this->request->getPost('nama_lengkap')),
                'email'            => trim((string)$this->request->getPost('email')),
                'password_hash'    => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
                'role'             => 'peserta',
                'kategori_peserta' => $kategori,
                'instansi'         => $instansi,
                'identitas_nomor'  => $identitasNomor,
                'no_telepon'       => trim((string)$this->request->getPost('no_telepon')),
                'status'           => 'aktif',
            ]);

            return redirect()->to(base_url('auth/login'))->with('success', 'Pendaftaran akun berhasil! Silakan login untuk memulai belajar.');
        }

        return view('auth/register');
    }

    public function changePassword()
    {
        if (!$this->session->get('is_logged_in')) {
            return redirect()->to(base_url('auth/login'));
        }

        if ($this->request->is('post')) {
            $rules = [
                'current_password' => 'required',
                'new_password'     => 'required|min_length[6]',
                'confirm_password' => 'required|matches[new_password]',
            ];

            $messages = [
                'current_password' => [
                    'required' => 'Kata sandi saat ini wajib diisi.',
                ],
                'new_password' => [
                    'required'   => 'Kata sandi baru wajib diisi.',
                    'min_length' => 'Kata sandi baru minimal terdiri dari 6 karakter.',
                ],
                'confirm_password' => [
                    'required' => 'Konfirmasi kata sandi baru wajib diisi.',
                    'matches'  => 'Konfirmasi kata sandi baru tidak sesuai dengan kata sandi baru.',
                ],
            ];

            if (!$this->validate($rules, $messages)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $userId = (int) $this->session->get('user_id');
            $user = $this->userModel->find($userId);

            if (!$user || !password_verify((string) $this->request->getPost('current_password'), $user['password_hash'])) {
                return redirect()->back()->with('error', 'Kata sandi saat ini yang Anda masukkan salah.');
            }

            $newPassword = (string) $this->request->getPost('new_password');
            $this->userModel->skipValidation(true)->update($userId, [
                'password_hash' => password_hash($newPassword, PASSWORD_BCRYPT),
            ]);

            return redirect()->to(base_url('dashboard'))->with('success', 'Kata sandi akun Anda berhasil diperbarui!');
        }

        return view('auth/change_password');
    }

    public function profile()
    {
        if (!$this->session->get('is_logged_in')) {
            return redirect()->to(base_url('auth/login'));
        }

        $userId = (int) $this->session->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->to(base_url('auth/login'));
        }

        if ($this->request->is('post')) {
            $rules = [
                'nama_lengkap'     => 'required|min_length[3]|max_length[150]',
                'kategori_peserta' => 'permit_empty|in_list[siswa,mahasiswa_magang,umum,partai_politik]',
                'instansi'         => 'permit_empty|max_length[150]',
                'identitas_nomor'  => 'permit_empty|max_length[50]',
                'no_telepon'       => 'permit_empty|max_length[20]',
                'bio'              => 'permit_empty|max_length[500]',
            ];

            $messages = [
                'nama_lengkap' => [
                    'required'   => 'Nama lengkap wajib diisi.',
                    'min_length' => 'Nama lengkap minimal terdiri dari 3 karakter.',
                    'max_length' => 'Nama lengkap maksimal 150 karakter.',
                ],
            ];

            // Cek unggahan foto profil baru
            $fotoFile = $this->request->getFile('foto_profil');
            if ($fotoFile && $fotoFile->isValid() && !$fotoFile->hasMoved()) {
                $rules['foto_profil'] = 'is_image[foto_profil]|max_size[foto_profil,2048]|ext_in[foto_profil,jpg,jpeg,png,webp]';
                $messages['foto_profil'] = [
                    'is_image' => 'Berkas foto profil harus berupa gambar yang valid.',
                    'max_size' => 'Ukuran berkas foto profil maksimal 2 MB.',
                    'ext_in'   => 'Format berkas foto profil harus JPG, JPEG, PNG, atau WEBP.',
                ];
            }

            if (!$this->validate($rules, $messages)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            // Perhatian: Email sengaja TIDAK diperbarui sesuai kebijakan identitas akun permanen
            $updateData = [
                'nama_lengkap'    => trim((string)$this->request->getPost('nama_lengkap')),
                'instansi'        => trim((string)$this->request->getPost('instansi')),
                'identitas_nomor' => trim((string)$this->request->getPost('identitas_nomor')),
                'no_telepon'      => trim((string)$this->request->getPost('no_telepon')),
                'bio'             => trim((string)$this->request->getPost('bio')),
            ];

            // Hanya peserta yang memiliki kategori peserta
            if ($user['role'] === 'peserta') {
                $kat = $this->request->getPost('kategori_peserta');
                if (in_array($kat, ['siswa', 'mahasiswa_magang', 'umum', 'partai_politik'])) {
                    $updateData['kategori_peserta'] = $kat;
                    if ($kat === 'partai_politik') {
                        $parpolSelect = trim((string)$this->request->getPost('nama_parpol_select'));
                        $parpolManual = trim((string)$this->request->getPost('nama_parpol_manual'));
                        if ($parpolSelect === 'Lainnya') {
                            if (!empty($parpolManual)) {
                                $updateData['instansi'] = $parpolManual;
                            }
                        } elseif (!empty($parpolSelect)) {
                            $updateData['instansi'] = $parpolSelect;
                        }
                    }
                }
            }

            // Simpan foto profil baru jika ada
            if ($fotoFile && $fotoFile->isValid() && !$fotoFile->hasMoved()) {
                $newName = $fotoFile->getRandomName();
                $targetDir = ROOTPATH . 'public/uploads/avatars/';
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                $fotoFile->move($targetDir, $newName);
                $updateData['foto_profil'] = 'uploads/avatars/' . $newName;

                // Hapus foto profil lama jika ada di folder uploads/avatars/
                if (!empty($user['foto_profil']) && file_exists(ROOTPATH . 'public/' . $user['foto_profil']) && str_contains($user['foto_profil'], 'uploads/avatars/')) {
                    @unlink(ROOTPATH . 'public/' . $user['foto_profil']);
                }
            }

            // Update ke database
            $this->userModel->skipValidation(true)->update($userId, $updateData);

            // Perbarui sesi aktif
            $this->session->set([
                'user_name'        => $updateData['nama_lengkap'],
                'instansi'         => $updateData['instansi'],
                'kategori_peserta' => $updateData['kategori_peserta'] ?? $user['kategori_peserta'],
                'foto_profil'      => $updateData['foto_profil'] ?? $user['foto_profil'],
            ]);

            return redirect()->to(base_url('auth/profile'))->with('success', 'Data profil akun Anda berhasil diperbarui!');
        }

        return view('auth/profile', [
            'user' => $user,
        ]);
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(base_url('auth/login'))->with('info', 'Anda telah berhasil keluar.');
    }
}
