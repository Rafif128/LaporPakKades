<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const isLoading = ref(false)
const errorMessage = ref('')

const form = reactive({
  nama: '',
  tgl_lahir: '',
  nik: '',
  jk: '',
  alamat: '',
  email: '',
  telepon: '',
  password: '',
})

const handleRegister = async () => {
  errorMessage.value = ''
  isLoading.value = true

  try {
    const response = await fetch('http://127.0.0.1:8000/register', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({
        nama: form.nama,
        tanggal_lahir: form.tgl_lahir,
        nik: form.nik,
        jenis_kelamin: form.jk,
        alamat: form.alamat,
        email: form.email || null,
        nohp: form.telepon,
        password: form.password,
      }),
    })

    const data = await response.json()

    if (!response.ok) {
      errorMessage.value = data.errors
        ? Object.values(data.errors)[0][0]
        : data.message || 'Registrasi gagal!'
      return
    }

    alert('Registrasi berhasil! Silakan login menggunakan NIK dan Password Anda.')
    router.push('/login')
  } catch (error) {
    console.error(error)
    errorMessage.value = 'Tidak dapat terhubung ke server backend.'
  } finally {
    isLoading.value = false
  }
}
</script>

<template>
  <div class="register-page">
    <div class="register-card">
      <!-- Sisi Kiri: Branding Desa -->
      <div class="brand-panel">
        <span class="badge-desa">LAYANAN WARGA ONLINE</span>
        <h1>LAPOR PAK KADES!</h1>
        <p class="brand-desc">
          Daftarkan identitas kependudukan Anda untuk menyampaikan aduan dan saran secara cepat,
          aman, dan transparan.
        </p>

        <ul class="feature-list">
          <li>Pantau status laporan secara real-time</li>
          <li>Identitas pelapor terjaga di publik</li>
          <li>Tanggapan langsung dari perangkat desa</li>
        </ul>
      </div>

      <!-- Sisi Kanan: Form Register -->
      <div class="form-panel">
        <div class="form-header">
          <h2>REGISTER AKUN</h2>
          <p>Lengkapi data diri Anda di bawah ini</p>
        </div>

        <div v-if="errorMessage" class="alert-error">
          {{ errorMessage }}
        </div>

        <form @submit.prevent="handleRegister" class="register-form">
          <div class="form-group">
            <label>Nama Lengkap</label>
            <input v-model="form.nama" type="text" placeholder="Contoh: Budi Santoso" required />
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Tanggal Lahir</label>
              <input v-model="form.tgl_lahir" type="date" required />
            </div>
            <div class="form-group">
              <label>Jenis Kelamin</label>
              <select v-model="form.jk" required>
                <option value="" disabled>Pilih Jenis Kelamin</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label>NIK (16 Digit)</label>
            <input
              v-model="form.nik"
              type="text"
              placeholder="Masukkan 16 digit NIK"
              maxlength="16"
              minlength="16"
              required
            />
          </div>

          <div class="form-group">
            <label>Alamat (RT/RW/Dusun)</label>
            <input
              v-model="form.alamat"
              type="text"
              placeholder="Contoh: RT 01 / RW 02, Dusun Krajan"
              required
            />
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Email <span class="opsional">(Opsional)</span></label>
              <input v-model="form.email" type="email" placeholder="nama@email.com" />
            </div>
            <div class="form-group">
              <label>No. HP / WhatsApp</label>
              <input v-model="form.telepon" type="tel" placeholder="0812xxxxxxxx" required />
            </div>
          </div>

          <div class="form-group">
            <label>Password Akun</label>
            <input
              v-model="form.password"
              type="password"
              placeholder="Minimal 6 karakter"
              minlength="6"
              required
            />
          </div>

          <button type="submit" class="btn-submit" :disabled="isLoading">
            {{ isLoading ? 'Memproses...' : 'Daftar Sekarang' }}
          </button>

          <p class="switch-text">
            Sudah punya akun?
            <RouterLink to="/login" class="switch-link">Login</RouterLink>
          </p>
        </form>
      </div>
    </div>
  </div>
</template>

<style scoped>
.register-page { /* untuk LoginView.vue ganti menjadi .login-page */
  min-height: 100vh;
    min-height: 100vh;
  background-color: #ffffff;
  background-image:
    radial-gradient(circle at 12% 18%, rgba(118, 158, 119, 0.38) 0%, transparent 45%),
    radial-gradient(circle at 88% 82%, rgba(109, 148, 146, 0.35) 0%, transparent 48%),
    radial-gradient(circle at 80% 15%, rgba(64, 110, 73, 0.18) 0%, transparent 38%);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
}

.register-card {
  width: 100%;
  max-width: 960px;
  background: #ffffff;
  border-radius: 20px;
  overflow: hidden;
  display: grid;
  grid-template-columns: 1fr 1.35fr;
  box-shadow: 0 20px 45px rgba(13, 38, 27, 0.15);
}

.brand-panel {
  background: linear-gradient(160deg, #406e49 0%, #0d261b 100%);
  color: #ffffff;
  padding: 40px 32px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.badge-desa {
  display: inline-block;
  align-self: flex-start;
  background: rgba(118, 158, 119, 0.28);
  border: 1px solid #769e77;
  color: #d0d4c5;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1px;
  padding: 5px 12px;
  border-radius: 999px;
  margin-bottom: 16px;
}

.brand-panel h1 {
  font-size: 28px;
  font-weight: 800;
  margin: 0 0 12px;
  line-height: 1.2;
}

.brand-desc {
  color: #d0d4c5;
  font-size: 14px;
  line-height: 1.6;
  margin-bottom: 28px;
}

.feature-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 12px;
  font-size: 13.5px;
  color: #ffffff;
}

.feature-list li::before {
  content: '✓ ';
  color: #769e77;
  font-weight: 700;
  margin-right: 6px;
}

.form-panel {
  padding: 36px 40px;
  background: #ffffff;
}

.form-header h2 {
  color: #0d261b;
  font-size: 22px;
  font-weight: 800;
  margin: 0;
}

.form-header p {
  color: #6d9492;
  font-size: 13px;
  margin: 4px 0 20px;
}

.alert-error {
  background: #fef2f2;
  border: 1px solid #fca5a5;
  color: #b91c1c;
  padding: 10px 14px;
  border-radius: 10px;
  font-size: 13px;
  margin-bottom: 16px;
}

.register-form {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.form-group label {
  font-size: 12.5px;
  font-weight: 600;
  color: #0d261b;
}

.opsional {
  color: #6d9492;
  font-weight: 400;
}

.form-group input,
.form-group select {
  padding: 10px 13px;
  border: 1.5px solid #d0d4c5;
  border-radius: 10px;
  font-size: 13.5px;
  color: #0d261b;
  background: #ffffff;
  outline: none;
  transition: border-color 0.2s, box-shadow 0.2s;
}

.form-group input:focus,
.form-group select:focus {
  border-color: #406e49;
  box-shadow: 0 0 0 3px rgba(64, 110, 73, 0.15);
}

.btn-submit {
  margin-top: 6px;
  padding: 12px;
  background: #406e49;
  color: #ffffff;
  border: none;
  border-radius: 12px;
  font-size: 14.5px;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s, transform 0.1s;
}

.btn-submit:hover:not(:disabled) {
  background: #769e77;
}

.btn-submit:active:not(:disabled) {
  transform: scale(0.99);
}

.btn-submit:disabled {
  background: #769e77;
  opacity: 0.7;
  cursor: not-allowed;
}

.switch-text {
  text-align: center;
  font-size: 13.5px;
  color: #5c6b63;
  margin: 6px 0 0;
}

.switch-link {
  background: transparent;
  color: #406e49;
  padding: 0;
  font-weight: 600;
  text-decoration: none;
  margin-left: 4px;
}

.switch-link:hover {
  color: #6d9492;
  text-decoration: underline;
}

@media (max-width: 768px) {
  .register-card {
    grid-template-columns: 1fr;
  }
  .form-row {
    grid-template-columns: 1fr;
  }
  .form-panel {
    padding: 28px 22px;
  }
}
</style>