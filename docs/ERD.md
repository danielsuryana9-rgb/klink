# ERD Klinik Sehat Bersama (Mermaid)

Tempel ke https://mermaid.live atau draw.io (Arrange > Insert > Advanced > Mermaid).

```mermaid
erDiagram
    PASIEN ||--o{ KUNJUNGAN : mendaftar
    DOKTER ||--o{ KUNJUNGAN : menangani
    DOKTER ||--|{ JADWAL_PRAKTIK : memiliki
    DOKTER ||--o{ KEHADIRAN_DOKTER : "status per tanggal"
    USERS  ||--o{ KUNJUNGAN : mendaftarkan
    KUNJUNGAN ||--o{ PEMINDAHAN_PASIEN : dicatat
    KUNJUNGAN ||--|{ KUNJUNGAN_DIAGNOSIS : memiliki
    DIAGNOSIS ||--o{ KUNJUNGAN_DIAGNOSIS : dipakai
    KUNJUNGAN ||--o{ RIWAYAT_PERUBAHAN_DIAGNOSIS : "log audit"
    KUNJUNGAN ||--o{ KUNJUNGAN_TINDAKAN : memiliki
    TINDAKAN  ||--o{ KUNJUNGAN_TINDAKAN : dipakai
    KUNJUNGAN ||--o| RESEP : "0..1"
    RESEP ||--|{ DETAIL_RESEP : berisi
    OBAT  ||--o{ DETAIL_RESEP : diresepkan
    KUNJUNGAN ||--o| TAGIHAN : "0..1"
    TAGIHAN ||--|{ DETAIL_TAGIHAN : dipecah
    TAGIHAN ||--o{ PEMBAYARAN : "tunai / asuransi"
    TAGIHAN ||--o{ KLAIM_ASURANSI : diajukan
    KLAIM_ASURANSI ||--|{ KLAIM_DETAIL : mencakup
    DETAIL_TAGIHAN ||--o{ KLAIM_DETAIL : diklaim
    PASIEN ||--o{ POLIS_ASURANSI : "maks. 2 (primer/sekunder)"
    PERUSAHAAN_ASURANSI ||--o{ POLIS_ASURANSI : menerbitkan
    POLIS_ASURANSI ||--o{ KLAIM_ASURANSI : ditagih
```
