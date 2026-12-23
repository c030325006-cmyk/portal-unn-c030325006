-- ============================================================================
-- SUPABASE POSTGRESQL SECURITY LOCKDOWN & ROW LEVEL SECURITY (RLS)
-- Proyek : Portal Resmi Universitas Negeri Nusantara (UNN) — Project 1
-- Nama   : Ahmad Nabil (NIM C030325006)
-- Tujuan : Mengaktifkan RLS pada seluruh tabel skema public dan mencabut
--          hak akses role anon/authenticated agar tabel hanya dapat diakses
--          oleh backend Laravel 13 (selaras dengan Data API Nonaktif).
-- ============================================================================

DO $$
DECLARE
    tbl record;
BEGIN
    FOR tbl IN
        SELECT tablename
        FROM pg_tables
        WHERE schemaname = 'public'
    LOOP
        EXECUTE format('ALTER TABLE public.%I ENABLE ROW LEVEL SECURITY;', tbl.tablename);
        EXECUTE format('REVOKE ALL ON TABLE public.%I FROM anon, authenticated;', tbl.tablename);
    END LOOP;
END $$;
