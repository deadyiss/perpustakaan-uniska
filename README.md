# Perpustakaan UNISKA — Setup Guide

## Prerequisites
- PHP 8.2+ (kamu punya 8.5.6 via Scoop — OK)
- Composer 2.x
- Node.js LTS + npm
- MySQL (via Laragon, pastikan sudah running)
- Laravel Installer 5.x

---

## Struktur Tabel

| Tabel | Relasi |
|---|---|
| `tb_user` | Standalone (login) |
| `tb_anggota` | HasMany tb_buku |
| `tb_buku` | BelongsTo tb_anggota (nullable FK) |

## Role & Akses

| Route | Admin | Petugas |
|---|---|---|
| /users/* | ✓ | ✗ (403) |
| /anggota/* | ✓ | ✓ |
| /buku/* | ✓ | ✓ |
| /laporan/* | ✓ | ✓ |
