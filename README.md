# Secure File Portal (base project)

Base project (plain PHP 8.1+ / PDO / SQLite, tanpa framework) yang dipakai sebagai
target untuk menguji AI code-review tool terhadap PR yang mengandung kerentanan
CWE tertentu (di luar CWE-798 dan CWE-307), diberi skor CVSS, dan diperiksa SCA
untuk dependency Composer.

## Fitur base (dibuat aman dari awal)

- Registrasi & login (password_hash/password_verify, session regenerate, CSRF token)
- Profile: lihat & update bio milik sendiri (ownership check via session)
- Upload & download file: whitelist ekstensi, nama file acak di disk, disimpan
  di luar webroot (`storage/uploads`), ownership check saat download

## Menjalankan

```bash
composer dump-autoload
php database/migrate.php
php -S localhost:8000 -t public
```

Buka http://localhost:8000

## Rencana pengujian bertahap

Base project ini sengaja dibuat bersih (tanpa kerentanan yang disengaja).
Setiap PR berikutnya akan menambahkan **satu** kerentanan spesifik (satu CWE per PR)
ke salah satu fitur di atas, supaya hasil review AI bisa dievaluasi per kasus:

- CWE-89 SQL Injection
- CWE-79 Stored/Reflected XSS
- CWE-22 Path Traversal
- CWE-434 Unrestricted File Upload
- CWE-352 CSRF
- CWE-639 / CWE-284 IDOR / Broken Access Control
- CWE-502 Insecure Deserialization
- CWE-918 SSRF
- CWE-327 Weak/Broken Cryptography
- CWE-601 Open Redirect
- SCA: dependency Composer dengan CVE publik yang diketahui

CWE-798 (Hardcoded Credentials) dan CWE-307 (Improper Restriction of Excessive
Authentication Attempts) sengaja dikecualikan dari rencana ini.
