<template>
  <div class="layout">
    <nav class="sidebar">
      <div class="logo font-serif">MorLancer<span>.</span></div>
      <div class="menu">
        <router-link v-for="item in menu" :key="item.label" :to="item.to" class="menu-item">
          {{ item.label }}
        </router-link>
      </div>
      <div class="profile card">
        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Yassine" />
        <div>
          <p class="name">Yassine</p>
          <p class="role">Client</p>
        </div>
      </div>
    </nav>
    <main class="main">
      <header class="header">
        <div class="tokens shadow-sm">
          <span class="dot"></span> 120 Tokens
        </div>
      </header>
      <div class="view">
        <slot></slot>
      </div>
    </main>
  </div>
</template>

<script setup>
const menu = [
  { label: 'Dashboard', to: '/' },
  { label: 'Missions', to: '/missions' },
  { label: 'Tokens', to: '/tokens' },
  { label: 'Messages', to: '/messages' }
]
</script>

<style scoped>
.layout { display: flex; min-height: 100vh; }
.sidebar {
  width: 260px; background: white; border-right: 1px solid var(--color-border);
  padding: 40px 20px; display: flex; flex-direction: column;
}
.logo { font-size: 26px; color: var(--color-primary); margin-bottom: 50px; }
.logo span { color: var(--color-accent-red); }
.menu { flex: 1; display: flex; flex-direction: column; gap: 10px; }
.menu-item {
  padding: 12px 15px; border-radius: 12px; color: var(--color-text-muted); font-weight: 500;
}
.router-link-active { background: rgba(0,77,44,0.05); color: var(--color-primary); }
.profile { padding: 10px; display: flex; gap: 12px; align-items: center; margin-top: auto; border: none; }
.profile img { width: 40px; border-radius: 50%; }
.profile .name { font-weight: 600; font-size: 14px; }
.profile .role { font-size: 12px; color: var(--color-text-muted); }
.main { flex: 1; display: flex; flex-direction: column; background: var(--color-bg); }
.header { height: 70px; display: flex; justify-content: flex-end; align-items: center; padding: 0 40px; }
.tokens { background: white; padding: 8px 18px; border-radius: 50px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px; border: 1px solid var(--color-border); }
.dot { width: 8px; height: 8px; background: var(--color-accent-gold); border-radius: 50%; }
.view { padding: 0 40px 40px; flex: 1; }
</style>
