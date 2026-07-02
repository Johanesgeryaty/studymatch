# Swipe & Match Module

StudyMatch

---

# Overview

Swipe & Match merupakan fitur utama aplikasi StudyMatch.

Fitur ini memungkinkan mahasiswa menemukan partner belajar berdasarkan kecocokan skill yang dimiliki. Konsepnya terinspirasi dari aplikasi seperti Tinder, namun digunakan untuk mencocokkan partner belajar berdasarkan kemampuan akademik.

Semua data berasal dari database MySQL menggunakan Laravel Eloquent Relationship.

---

# User Interface

## Discover Page (Matches)

Halaman utama tempat mahasiswa melihat rekomendasi partner belajar.

![](images/discover-page(matches).png)

Pada halaman ini tersedia:

- Card rekomendasi mahasiswa
- Sidebar Mutual Matches
- Tombol Like
- Tombol Skip
- Tombol Detail Profile

Setiap card menampilkan:

- Foto mahasiswa
- Nama
- Compatibility Score
- Universitas
- Jurusan
- Semester

---

## Discover Page (Requests)

Tab Request digunakan untuk melihat mahasiswa yang sebelumnya memberikan Like kepada user.

![](images/discover-page(request).png)

Setiap item request memiliki tombol:

- Like
- Pass
- Detail

Jika user memilih Like maka akan dibuat Match.

Jika memilih Pass maka request akan ditolak.

---

## Detail Profile

Halaman detail profil mahasiswa.

![](images/detail-profile-page.png)

Informasi yang ditampilkan:

- Foto
- Nama
- Compatibility Score
- Universitas
- Jurusan
- Semester
- Bio
- Skill Mastery
- Skill Beginner

Pada halaman ini user masih dapat melakukan:

- Like
- Skip

---

# Database

Modul ini menggunakan tabel berikut.

## users

Menyimpan akun login.

## mahasiswa

Menyimpan informasi profil mahasiswa.

## skill_categories

Master kategori skill.

## user_skill

Relasi skill yang dimiliki mahasiswa.

Setiap skill memiliki level:

- mastery
- beginner

## match_recommendations

Berisi hasil rekomendasi beserta nilai compatibility.

Field penting:

- user_id
- recommended_user_id
- compatibility_score
- status

## swipes

Menyimpan aktivitas swipe.

Field:

- swiper_id
- target_id
- action
- created_at

Nilai action:

- like
- pass

## matches

Menyimpan pasangan mahasiswa yang berhasil Match.

Field:

- user1_id
- user2_id
- status
- created_at

---

# Entity Relationship Diagram

Implementasi database mengikuti ERD berikut.

![](images/erd.png)

---

# Business Flow

## Discover

1. User login.
2. Sistem mengambil data dari tabel **match_recommendations**.
3. Data diurutkan berdasarkan **compatibility_score DESC**.
4. Card ditampilkan satu per satu.

---

## Like

Saat tombol Like ditekan.

Simpan data ke tabel:

```
swipes
```

action

```
like
```

---

## Pass

Saat tombol Skip ditekan.

Simpan data ke tabel:

```
swipes
```

action

```
pass
```

---

## Match

Jika

User A Like User B

dan

User B sudah pernah Like User A

maka

buat data baru pada tabel

```
matches
```

status

```
matched
```

---

# Compatibility Score

Compatibility tidak dihitung di frontend.

Frontend hanya menerima data dari tabel:

```
match_recommendations
```

Field

```
compatibility_score
```

Range

```
0 - 100
```

Semakin tinggi nilainya maka semakin tinggi prioritas rekomendasi.

---

# Discover Rules

Jangan tampilkan:

- diri sendiri
- user yang sudah di Pass
- user yang sudah Match
- user yang sudah pernah di Like

Selalu tampilkan rekomendasi berikutnya berdasarkan Compatibility Score tertinggi.

---

# Request Rules

Menampilkan mahasiswa yang:

- pernah Like user saat ini
- belum menjadi Match

---

# Match Rules

Sidebar Mutual Match hanya menampilkan data dari tabel:

```
matches
```

dengan status

```
matched
```

---

# Laravel Structure

## Controller

MatchController

Method:

- discover()
- detail($id)
- like($id)
- pass($id)
- requests()
- matches()

---

## Models

- User
- Mahasiswa
- UserSkill
- SkillCategory
- Swipe
- Match
- MatchRecommendation

---

## Routes

```
GET    /discover

GET    /discover/{id}

POST   /swipe/{id}/like

POST   /swipe/{id}/pass

GET    /requests

GET    /matches
```

---

# Development Rules

Gunakan:

- Laravel Eloquent Relationship
- Resource Controller
- Bootstrap 5
- Vanilla JavaScript

Hindari:

- Dummy Data
- Hardcode Compatibility
- Hardcode User ID
- Query manual jika Relationship tersedia

Semua data harus berasal dari database MySQL.

---

# Expected User Flow

Login

↓

Discover

↓

Lihat rekomendasi

↓

Detail Profile (opsional)

↓

Like / Skip

↓

Jika kedua user saling Like

↓

Match

↓

Masuk ke daftar Mutual Match