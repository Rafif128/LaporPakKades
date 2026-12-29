<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const nik = ref('')
const password = ref('')
const isLoading = ref(false)
const errorMessage = ref('')

const handleLogin = async () => {
  errorMessage.value = ''
  isLoading.value = true

  try {
    const response = await fetch('http://127.0.0.1:8000/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({
        nik: nik.value,
        password: password.value,
      }),
    })

    const data = await response.json()

    if (!response.ok) {
      errorMessage.value = data.errors
        ? Object.values(data.errors)[0][0]
        : data.message || 'NIK atau password salah!'
      return
    }

    localStorage.setItem('lpk_current_user', JSON.stringify(data.user))
    localStorage.setItem('lpk_token', 'logged-in')

    // Nanti jika route /admin sudah dibuat, bisa diarahkan berdasarkan data.user.role === 'admin'
    router.push('/dashboard')
  } catch (error) {
    console.error(error)
    errorMessage.value = 'Tidak dapat terhubung ke server backend.'
  } finally {
    isLoading.value = false
  }
}
</script>

<template>
  <div class="login-page">
    <div class="login-card">
      <!-- Sisi Kiri: Branding Desa -->
      <div class="brand-panel">
        <span class="badge-desa">LAYANAN WARGA ONLINE</span>
        <h1>LAPOR PAK KADES!</h1>
        <p class="brand-desc">
          Sampaikan aduan kerusakan fasilitas umum dan saran pembangunan desa secara cepat, aman,
          dan transparan.
        </p>

        <ul class="feature-list">
          <li>Pantau progres laporan Anda</li>
          <li>Komunikasi langsung dengan perangkat desa</li>
          <li>Privasi identitas warga terjaga</li>
        </ul>
      </div>

      <!-- Sisi Kanan: Form Login -->
      <div class="form-panel">
        <div class="form-header">
          <h2>Login Akun</h2>
          <p>Masukkan NIK dan password yang sudah terdaftar</p>
        </div>

        <div v-if="errorMessage" class="alert-error">
          {{ errorMessage }}
        </div>

        <form @submit.prevent="handleLogin" class="login-form">
          <div class="form-group">
            <label>NIK (16 Digit)</label>
            <input
              v-model="nik"
              type="text"
              placeholder="Masukkan 16 digit NIK"
              maxlength="16"
              minlength="16"
              required
            />
          </div>

          <div class="form-group">
            <label>Password</label>
            <input
              v-model="password"
              type="password"
              placeholder="Masukkan password Anda"
              required
            />
          </div>

          <button type="submit" class="btn-submit" :disabled="isLoading">
            {{ isLoading ? 'Memproses...' : 'Masuk Sekarang' }}
          </button>

          <p class="switch-text">
            Belum punya akun?
            <RouterLink to="/register" class="switch-link">Daftar di sini</RouterLink>
          </p>
        </form>
      </div>
    </div>
  </div>
</template>

<style scoped>
.login-page {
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
}

.login-card {
  width: 100%;
  max-width: 920px;
  background: #ffffff;
  border-radius: 20px;
  overflow: hidden;
  display: grid;
  grid-template-columns: 1fr 1.15fr;
  box-shadow: 0 20px 45px rgba(13, 38, 27, 0.15);
}

.brand-panel {
  background: linear-gradient(160deg, #406e49 0%, #0d261b 100%);
  color: #ffffff;
  padding: 44px 34px;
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
  font-weight: 600;
  letter-spacing: 0.8px;
  padding: 5px 12px;
  border-radius: 999px;
  margin-bottom: 16px;
}

.brand-panel h1 {
  font-size: 28px;
  font-weight: 700;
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
  padding: 44px 40px;
  background: #ffffff;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.form-header h2 {
  color: #0d261b;
  font-size: 22px;
  font-weight: 700;
  margin: 0;
}

.form-header p {
  color: #6d9492;
  font-size: 13px;
  margin: 4px 0 24px;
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

.login-form {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-group label {
  font-size: 12.5px;
  font-weight: 600;
  color: #0d261b;
}

.form-group input {
  padding: 11px 14px;
  border: 1.5px solid #d0d4c5;
  border-radius: 12px;
  font-size: 13.5px;
  color: #0d261b;
  background: #fafbf8;
  outline: none;
  transition: border-color 0.2s, background-color 0.2s, box-shadow 0.2s;
}

.form-group input:focus {
  background: #ffffff;
  border-color: #406e49;
  box-shadow: 0 0 0 3px rgba(64, 110, 73, 0.14);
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
  margin: 4px 0 0;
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
  .login-card {
    grid-template-columns: 1fr;
  }
  .form-panel {
    padding: 30px 24px;
  }
}
</style>