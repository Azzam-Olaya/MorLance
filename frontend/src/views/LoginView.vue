<template>
  <div class="login-page">
    <div class="login-card card">
      <div class="logo font-serif text-center">MorLancer<span>.</span></div>
      <h2 class="font-serif text-center mt-md">Se connecter</h2>
      <p class="text-muted text-center">Accédez à votre espace créatif</p>
      
      <form @submit.prevent="handleLogin" class="mt-xl">
        <div class="form-group">
          <label>Adresse e-mail</label>
          <input type="email" v-model="email" placeholder="votre@email.com" class="card" />
        </div>
        <div class="form-group mt-md">
          <label>Mot de passe</label>
          <input type="password" v-model="password" placeholder="••••••••" class="card" />
        </div>
        <button type="submit" class="btn-primary w-full mt-xl">Se connecter</button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
const email = ref('')
const password = ref('')
const handleLogin = () => { console.log('Login attempt', email.value) }
</script>

<style scoped>
.login-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: url('https://images.unsplash.com/photo-1517430816045-df4b7de11d1d?q=80&w=2071&auto=format&fit=crop') center/cover; }
.login-page::before { content: ''; position: absolute; inset: 0; background: rgba(255, 251, 242, 0.9); }
.login-card { width: 100%; max-width: 450px; position: relative; z-index: 1; padding: 50px 40px; }
.logo { font-size: 32px; color: var(--color-primary); }
.logo span { color: var(--color-accent-red); }
.form-group label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px; }
.form-group input { width: 100%; padding: 15px; border: 1px solid var(--color-border); box-shadow: none; font-size: 14px; }
.text-center { text-align: center; }
.mt-md { margin-top: 20px; }
.mt-xl { margin-top: 40px; }
.w-full { width: 100%; }
</style>
