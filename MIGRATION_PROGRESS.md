# Migration Progress

## Tahap 1 — Audit (23 Desember 2026)
- Project sudah merupakan skeleton Laravel 12, tetapi fitur Laravel/Filament belum diimplementasikan.
- Aplikasi lama memiliki area publik (`index.php`, `lapor.php`, `status.php`, `attachment.php`), autentikasi, panel admin, panel teknisi, dan shared ticket service.
- Database legacy: `users`, `categories`, `tickets`, `ticket_history`, `activity_logs`; alur status pending → in_progress → completed/rejected.
- Keamanan legacy yang dipertahankan: token tracking 32 karakter, upload 2 MB JPG/PNG/PDF, catatan internal, rate limit publik, role admin/technician.

## Tahap 2 — Fondasi migrasi
- [ ] Dependency Filament 5 dan Livewire
- [ ] Migrations, models, seeders
- [ ] Public report/tracking workflow
- [ ] Services, authorization, activity logging
- [ ] Filament admin/technician panels
- [ ] UI parity dan testing
