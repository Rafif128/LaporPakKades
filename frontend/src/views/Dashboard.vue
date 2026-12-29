<script setup>
import { ref, computed, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const currentUser = ref(null)
const beritaList = ref([])
const laporanList = ref([])
const selectedKategori = ref('')
const isLoading = ref(true)

// State Modal Buat Laporan
const showModalLaporan = ref(false)
const isSubmitting = ref(false)
const formLaporan = reactive({
  kategori: 'Air',
  isi_laporan: '',
})

// State Modal Detail Berita
const selectedBerita = ref(null)

const kategoriOptions = ['Air', 'Jalan', 'Listrik', 'Lainnya']

const fetchBerita = async () => {
  try {
    const res = await fetch('http://127.0.0.1:8000/berita', {
      headers: { Accept: 'application/json' },
    })
    if (res.ok) {
      beritaList.value = await res.json()
    }
  } catch (err) {
    console.error('Gagal mengambil berita:', err)
  }
}

const fetchLaporan = async () => {
  try {
    const res = await fetch('http://127.0.0.1:8000/laporan', {
      headers: { Accept: 'application/json' },
    })
    if (res.ok) {
      laporanList.value = await res.json()
    }
  } catch (err) {
    console.error('Gagal mengambil laporan:', err)
  }
}

onMounted(async () => {
  const user = JSON.parse(localStorage.getItem('lpk_current_user'))
  if (!user) {
    router.push('/login')
    return
  }
  currentUser.value = user
  await Promise.all([fetchBerita(), fetchLaporan()])
  isLoading.value = false
})

const toggleKategori = (kat) => {
  selectedKategori.value = selectedKategori.value === kat ? '' : kat
}

const filteredLaporan = computed(() => {
  if (!selectedKategori.value) return laporanList.value
  return laporanList.value.filter((item) => item.kategori === selectedKategori.value)
})

const submitLaporan = async () => {
  if (!formLaporan.isi_laporan.trim()) return
  isSubmitting.value = true

  try {
    const res = await fetch('http://127.0.0.1:8000/laporan', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({
        id_user: currentUser.value.id_user,
        kategori: formLaporan.kategori,
        isi_laporan: formLaporan.isi_laporan,
      }),
    })

    const data = await res.json()
    if (!res.ok) {
      alert(data.message || 'Gagal mengirim laporan')
      return
    }

    formLaporan.isi_laporan = ''
    formLaporan.kategori = 'Air'
    showModalLaporan.value = false
    await fetchLaporan()
  } catch (err) {
    console.error(err)
    alert('Tidak dapat terhubung ke server.')
  } finally {
    isSubmitting.value = false
  }
}

const formatTanggal = (dateStr) => {
  if (!dateStr) return '-'
  const d = new Date(dateStr)
  return `${d.getDate()} - ${d.getMonth() + 1} - ${d.getFullYear()}`
}

const statusClass = (status) => {
  if (status === 'Selesai') return 'status-selesai'
  if (status === 'Diproses') return 'status-diproses'
  if (status === 'Ditolak') return 'status-ditolak'
  return 'status-menunggu'
}

const logout = () => {
  localStorage.removeItem('lpk_current_user')
  localStorage.removeItem('lpk_token')
  router.push('/login')
}
</script>

<template>
  <div class="dashboard-page">
    <!-- Navbar -->
    <header class="navbar">
      <div class="nav-brand">LAPOR PAK KADES</div>
      <nav class="nav-links">
        <RouterLink to="/dashboard" class="active">DASHBOARD</RouterLink>
        <RouterLink to="/aduan">LAPORAN SAYA</RouterLink>
        <RouterLink to="/about">ABOUT</RouterLink>
      </nav>
      <button @click="logout" class="btn-logout">Keluar</button>
    </header>

    <main class="container">
      <!-- Sapaan -->
      <section class="hero-greeting">
        <h1>LAPOR PAK KADES</h1>
        <p>Hallo, <span>{{ currentUser?.nama || 'Warga' }}</span></p>
      </section>

      <hr class="divider" />

      <!-- Berita Desa -->
      <section class="section-block">
        <h2 class="section-title">BERITA DESA</h2>
        <div class="berita-grid">
          <div
            v-for="item in beritaList"
            :key="item.id_berita"
            class="berita-card"
            @click="selectedBerita = item"
          >
            <img
              :src="item.gambar || 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=500&q=80'"
              :alt="item.judul"
            />
            <div class="berita-body">
              <h3>{{ item.judul }}</h3>
              <p>{{ item.isi }}</p>
            </div>
          </div>
        </div>
      </section>

      <hr class="divider" />

      <!-- Section Laporan -->
      <section class="section-block">
        <div class="laporan-header">
          <h2 class="section-title" style="margin: 0">LAPORAN</h2>
          <button @click="showModalLaporan = true" class="btn-buat">+ BUAT LAPORAN</button>
        </div>

        <!-- Filter Chip -->
        <div class="filter-bar">
          <span class="filter-label">FILTER :</span>
          <button
            v-for="kat in kategoriOptions"
            :key="kat"
            :class="['filter-chip', { active: selectedKategori === kat }]"
            @click="toggleKategori(kat)"
          >
            {{ kat }}
          </button>
        </div>

        <!-- Grid Card Laporan -->
        <div v-if="isLoading" class="empty-state">Memuat data laporan...</div>
        <div v-else-if="filteredLaporan.length === 0" class="empty-state">
          Belum ada laporan untuk kategori ini.
        </div>
        <div v-else class="laporan-grid">
          <div v-for="item in filteredLaporan" :key="item.id_laporan" class="laporan-card">
            <div class="card-top">
              <span :class="['badge-status', statusClass(item.status)]">{{ item.status }}</span>
            </div>

            <p class="laporan-isi">{{ item.isi_laporan }}</p>

            <div class="laporan-meta">
              <span>Kategori :</span>
              <span class="badge-kategori">{{ item.kategori }}</span>
            </div>

            <div class="tanggapan-box">
              <strong>Tanggapan Desa :</strong>
              <p>{{ item.tanggapan_desa || 'Belum ada tanggapan dari desa.' }}</p>
            </div>

            <div class="laporan-date">{{ formatTanggal(item.created_at) }}</div>
          </div>
        </div>
      </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
      <p>LaporPakKades &copy; 2026 — Layanan Aduan & Saran Masyarakat Online</p>
    </footer>

    <!-- Modal Buat Laporan -->
    <div v-if="showModalLaporan" class="modal-overlay" @click.self="showModalLaporan = false">
      <div class="modal-card">
        <h3>Buat Laporan Baru</h3>
        <form @submit.prevent="submitLaporan">
          <div class="form-group">
            <label>Kategori</label>
            <select v-model="formLaporan.kategori" required>
              <option v-for="kat in kategoriOptions" :key="kat" :value="kat">{{ kat }}</option>
            </select>
          </div>
          <div class="form-group">
            <label>Isi Laporan / Aduan</label>
            <textarea
              v-model="formLaporan.isi_laporan"
              rows="4"
              placeholder="Tuliskan keluhan atau saran Anda secara jelas..."
              required
            ></textarea>
          </div>
          <div class="modal-actions">
            <button type="button" class="btn-batal" @click="showModalLaporan = false">Batal</button>
            <button type="submit" class="btn-kirim" :disabled="isSubmitting">
              {{ isSubmitting ? 'Mengirim...' : 'Kirim Laporan' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Detail Berita -->
    <div v-if="selectedBerita" class="modal-overlay" @click.self="selectedBerita = null">
      <div class="modal-card">
        <h3>{{ selectedBerita.judul }}</h3>
        <p class="berita-date">{{ formatTanggal(selectedBerita.tanggal_publish) }}</p>
        <p class="berita-full">{{ selectedBerita.isi }}</p>
        <div class="modal-actions">
          <button type="button" class="btn-kirim" @click="selectedBerita = null">Tutup</button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.dashboard-page {
  min-height: 100vh;
  background-color: #f7f8f5;
  display: flex;
  flex-direction: column;
  color: #0d261b;
}

.navbar {
  background-color: #406e49;
  color: #ffffff;
  padding: 14px 32px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
}

.nav-brand {
  font-weight: 700;
  font-size: 16px;
  letter-spacing: 0.5px;
}

.nav-links {
  display: flex;
  gap: 24px;
}

.nav-links a {
  color: #d0d4c5;
  text-decoration: none;
  font-size: 13.5px;
  font-weight: 500;
}

.nav-links a.active,
.nav-links a:hover {
  color: #ffffff;
  font-weight: 600;
}

.btn-logout {
  background: #dc2626;
  color: #ffffff;
  border: none;
  padding: 7px 16px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
}

.btn-logout:hover {
  background: #b91c1c;
}

.container {
  max-width: 1120px;
  width: 100%;
  margin: 0 auto;
  padding: 28px 20px 48px;
  flex: 1;
}

.hero-greeting {
  text-align: center;
  padding: 12px 0 20px;
}

.hero-greeting h1 {
  color: #0d261b;
  font-size: 28px;
  font-weight: 700;
  margin: 0 0 6px;
}

.hero-greeting p {
  color: #406e49;
  font-size: 15px;
  margin: 0;
}

.hero-greeting span {
  font-weight: 700;
}

.divider {
  border: none;
  border-top: 1px solid #d0d4c5;
  margin: 24px 0;
}

.section-title {
  text-align: center;
  color: #0d261b;
  font-size: 20px;
  font-weight: 700;
  margin: 0 0 20px;
}

.berita-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
}

.berita-card {
  background: #ffffff;
  border: 1px solid #d0d4c5;
  border-radius: 14px;
  overflow: hidden;
  cursor: pointer;
  transition: transform 0.2s, box-shadow 0.2s;
}

.berita-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 22px rgba(13, 38, 27, 0.08);
}

.berita-card img {
  width: 100%;
  height: 150px;
  object-fit: cover;
}

.berita-body {
  padding: 14px 16px;
}

.berita-body h3 {
  font-size: 14.5px;
  font-weight: 600;
  color: #0d261b;
  margin: 0 0 6px;
}

.berita-body p {
  font-size: 12.5px;
  color: #5c6b63;
  margin: 0;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.laporan-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 18px;
}

.btn-buat {
  background: #406e49;
  color: #ffffff;
  border: none;
  padding: 10px 18px;
  border-radius: 10px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
}

.btn-buat:hover {
  background: #0d261b;
}

.filter-bar {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 22px;
}

.filter-label {
  background: #e5e8dc;
  color: #0d261b;
  padding: 7px 14px;
  border-radius: 8px;
  font-size: 12.5px;
  font-weight: 600;
}

.filter-chip {
  background: #e5e8dc;
  color: #0d261b;
  border: none;
  padding: 7px 18px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  transition: background 0.2s, color 0.2s;
}

.filter-chip.active {
  background: #406e49;
  color: #ffffff;
  font-weight: 600;
}

.laporan-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
}

.laporan-card {
  background: #ffffff;
  border: 1px solid #d0d4c5;
  border-radius: 14px;
  padding: 16px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.badge-status {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 11.5px;
  font-weight: 600;
  color: #ffffff;
}

.status-selesai { background: #769e77; }
.status-diproses { background: #6d9492; }
.status-menunggu { background: #d97706; }
.status-ditolak { background: #dc2626; }

.laporan-isi {
  font-size: 13.5px;
  color: #0d261b;
  line-height: 1.5;
  margin: 0;
}

.laporan-meta {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 12.5px;
  color: #5c6b63;
}

.badge-kategori {
  background: #d0d4c5;
  color: #0d261b;
  padding: 2px 10px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 12px;
}

.tanggapan-box {
  border-top: 1px solid #e5e8dc;
  padding-top: 10px;
  font-size: 12.5px;
}

.tanggapan-box strong {
  color: #406e49;
}

.tanggapan-box p {
  margin: 4px 0 0;
  color: #5c6b63;
}

.laporan-date {
  margin-top: auto;
  font-size: 11.5px;
  color: #6d9492;
  font-weight: 500;
}

.empty-state {
  text-align: center;
  padding: 40px;
  color: #6d9492;
  background: #ffffff;
  border-radius: 14px;
  border: 1px dashed #d0d4c5;
}

.footer {
  background: #406e49;
  color: #ffffff;
  text-align: center;
  padding: 16px;
  font-size: 13px;
}

.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(13, 38, 27, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  z-index: 50;
}

.modal-card {
  background: #ffffff;
  width: 100%;
  max-width: 480px;
  border-radius: 16px;
  padding: 24px;
}

.modal-card h3 {
  margin: 0 0 16px;
  color: #0d261b;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin-bottom: 14px;
}

.form-group label {
  font-size: 13px;
  font-weight: 600;
}

.form-group select,
.form-group textarea {
  padding: 10px 12px;
  border: 1.5px solid #d0d4c5;
  border-radius: 10px;
  font-size: 13.5px;
  outline: none;
}

.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 12px;
}

.btn-batal {
  background: #e5e8dc;
  color: #0d261b;
  border: none;
  padding: 9px 16px;
  border-radius: 8px;
  cursor: pointer;
}

.btn-kirim {
  background: #406e49;
  color: #ffffff;
  border: none;
  padding: 9px 18px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
}

.berita-date {
  font-size: 12px;
  color: #6d9492;
  margin-bottom: 10px;
}

.berita-full {
  font-size: 14px;
  line-height: 1.6;
}

@media (max-width: 900px) {
  .berita-grid,
  .laporan-grid {
    grid-template-columns: 1fr;
  }
}
</style>