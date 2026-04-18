<template>
  <div class="admin-dashboard">
    <h1 class="font-serif">Tableau de Bord <span class="badge">ADMIN</span></h1>
    <div class="admin-grid mt-lg">
      <div class="card stat" v-for="s in stats" :key="s.label">
        <p class="label">{{ s.label }}</p>
        <h2 class="font-serif">{{ s.value }}</h2>
      </div>
    </div>
  </div>
</template>
<script setup>
const stats = [
  { label: 'Utilisateurs', value: '12,482' },
  { label: 'Revenu', value: '142,500 DH' },
  { label: 'Missions', value: '843' }
]
</script>
<style scoped>
.admin-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.stat { padding: 25px; border: none; }
.label { font-size: 12px; color: var(--color-text-muted); text-transform: uppercase; }
.badge { background: #eee; font-size: 10px; padding: 4px 8px; vertical-align: middle; }
.mt-lg { margin-top: 30px; }
</style>
