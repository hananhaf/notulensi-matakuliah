#!/bin/bash

# Script untuk testing aplikasi di Mac
echo "🧪 Testing Aplikasi Sistem Notulensi Perkuliahan"
echo "=============================================="
echo ""

# Cek apakah server berjalan
if ! lsof -Pi :8000 -sTCP:LISTEN -t >/dev/null ; then
    echo "❌ Server tidak berjalan. Jalankan './start.sh' terlebih dahulu."
    exit 1
fi

echo "✅ Server berjalan di port 8000"

# Test halaman utama
echo "🔍 Testing halaman utama..."
if curl -s -o /dev/null -w "%{http_code}" http://localhost:8000 | grep -q "200"; then
    echo "✅ Halaman utama dapat diakses"
else
    echo "❌ Halaman utama tidak dapat diakses"
fi

# Test halaman mata kuliah
echo "🔍 Testing halaman mata kuliah..."
if curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/mata-kuliah | grep -q "200"; then
    echo "✅ Halaman mata kuliah dapat diakses"
else
    echo "❌ Halaman mata kuliah tidak dapat diakses"
fi

# Test halaman jadwal
echo "🔍 Testing halaman jadwal..."
if curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/jadwal | grep -q "200"; then
    echo "✅ Halaman jadwal dapat diakses"
else
    echo "❌ Halaman jadwal tidak dapat diakses"
fi

# Test halaman notulensi
echo "🔍 Testing halaman notulensi..."
if curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/notulensi | grep -q "200"; then
    echo "✅ Halaman notulensi dapat diakses"
else
    echo "❌ Halaman notulensi tidak dapat diakses"
fi

echo ""
echo "🎉 Testing selesai!"
echo "📱 Akses aplikasi di: http://localhost:8000"
echo "📚 Dokumentasi lengkap tersedia di README.md"
