### 1. Latar Belakang

Masyarakat modern semakin membutuhkan kesadaran gizi dan nutrisi dari makanan sehari-hari. Namun, informasi nutrisi biasanya sulit didapat kecuali dari label produk kemasan. Untuk makanan UMKM atau homemade, data nutrisi jarang tersedia.

**Nutrisiku** hadir untuk memecahkan masalah ini dengan:

- Deteksi nutrisi otomatis melalui foto makanan menggunakan API **Gemini**.
- Artikel blog tentang kesehatan dan nutrisi.
- Gamifikasi (reward poin, rank, voucher UMKM) untuk meningkatkan engagement pengguna.

---

### 2. Tujuan Produk

- Memberikan informasi nutrisi makanan secara instan dan akurat.
- Membantu masyarakat lebih sadar gizi.
- Mendukung UMKM dengan sistem voucher diskon.
- Meningkatkan engagement melalui gamifikasi (rank & reward).

---

### 3. Fitur Utama

### 3.1. **User Authentication & Profile**

- Register / Login (email, Google OAuth).
- Profil user (nama, email, avatar, rank, poin, roles, riwayat deteksi).

### 3.2. **Deteksi Nutrisi**

- Upload foto makanan → kirim ke **Gemini API**.
- Hasil deteksi: kandungan kalori, protein, lemak, karbohidrat, serat, gula, dll.
- Simpan hasil ke database untuk riwayat user.

### 3.3. **Blogging (Health Blog)**

- User dapat membaca artikel seputar kesehatan & nutrisi.
- Admin dapat menulis / mengelola artikel.
- Interaksi user: **comment & like** artikel.

### 3.4. **Gamification & Reward**

- User mendapat **poin** setiap kali menggunakan fitur deteksi nutrisi.
- Poin menentukan **rank** user (Bronze, Silver, Gold, Platinum).
- Setiap kenaikan rank membuka **voucher baru** dari UMKM.
- Leaderboard → menampilkan top user berdasarkan poin.

### 3.5. **Voucher UMKM**

- Database voucher dari mitra UMKM.
- Setiap rank unlock voucher baru.
- User dapat klaim voucher (sekali pakai).

---

### 4. Role Pengguna

1. **User** → login, deteksi makanan, dapat reward, baca artikel, like & comment.
2. **Admin** → kelola artikel, kelola UMKM & voucher, monitor leaderboard.
3. **UMKM** → daftar voucher, melihat penggunaan voucher (opsional tahap lanjut).

---

### 5. Alur Utama (User Flow)

1. User login → akses dashboard.
2. User upload foto makanan → Gemini API → hasil nutrisi ditampilkan & disimpan.
3. User mendapat **poin reward** → update leaderboard & rank.
4. Jika rank naik → voucher baru terbuka.
5. User bisa klaim voucher → ditukar di kedai/warung UMKM.
6. User bisa membaca artikel, berkomentar, memberi like.

---

### 6. Teknologi yang Digunakan

- **Backend:** Laravel
- **Frontend:** Blade (atau Vue.js/React opsional)
- **Database:** PostgreSQL
- **AI API:** Gemini API (untuk food detection & nutrisi)
- **Auth:** Laravel Sanctum / Passport
- **Deployment:** Docker / VPS

---

### 7. Database Design (ERD – Ringkasan)

**Tabel Utama:**

- **users** (id, name, email, password, rank, points, etc.)
- **food_detections** (id, user_id, food_name, calories, protein, fat, carbs, fiber, sugar, created_at)
- **blogs** (id, title, content, author_id, created_at)
- **comments** (id, blog_id, user_id, content, created_at)
- **likes** (id, blog_id, user_id, created_at)
- **vouchers** (id, umkm_id, title, description, rank_required, discount, is_active)
- **user_vouchers** (id, user_id, voucher_id, redeemed_status, redeemed_at)
- **umkm** (id, name, owner, location, contact)
- **leaderboard** (id, user_id, points, rank, last_update)

---

### 8. Mekanisme Rank & Reward

| Rank | Poin Minimal | Voucher Unlock |
| --- | --- | --- |
| Bronze | 0 | Tidak ada |
| Silver | 100 | Voucher Diskon 5% |
| Gold | 500 | Voucher Diskon 10% |
| Platinum | 1000 | Voucher Diskon 20% |
- Sistem akan otomatis menghitung poin user dari aktivitas **deteksi nutrisi**.
- Saat poin melewati ambang batas → rank naik & voucher baru otomatis terbuka.

---

### 9. Roadmap & Task Utama

### Phase 1 – Foundation

- Setup project Laravel + PostgreSQL.
- Implementasi Auth (login/register).
- Setup tabel database (users, food_detections, blogs, vouchers, leaderboard).

### Phase 2 – Core Features

- Integrasi API Gemini (deteksi nutrisi).
- Dashboard user (riwayat deteksi, profil).
- CRUD Blog + Comment + Like.

### Phase 3 – Gamification & Voucher

- Sistem poin & rank.
- Leaderboard user.
- Voucher unlock sesuai rank.
- Integrasi klaim voucher ke UMKM.

### Phase 4 – Testing & Deployment

- Unit testing & API testing.
- Security & auth review.
- Deploy ke VPS/Docker.

---

### 10. KPI / Success Metrics

- Jumlah user aktif bulanan.
- Jumlah makanan terdeteksi.
- Jumlah voucher yang ditukar di UMKM.
- Engagement di blog (like, comment).
- Retensi user berdasarkan gamifikasi.
