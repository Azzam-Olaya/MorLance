<template>
  <div class="dashboard">
    <h1 class="font-serif">Bonjour, <span class="primary">Yassine</span> !</h1>
    
    <div class="stats mt-lg">
      <div class="card stat" v-for="s in stats" :key="s.label">
        <div class="icon" :style="{ background: s.bg }"></div>
        <div>
          <p class="label">{{ s.label }}</p>
          <h2 class="font-serif">{{ s.value }}</h2>
        </div>
      </div>
    </div>

    <div class="mt-xl">
      <div class="card projects">
        <div class="flex items-center justify-between mb-md">
          <h3 class="font-serif">Projets Actifs</h3>
          <button class="btn-primary">Nouveau</button>
        </div>
        <div class="list">
          <div class="item card-sub" v-for="p in projects" :key="p.id">
            <h4 class="font-serif">{{ p.title }}</h4>
            <div class="progress mt-sm">
              <div class="bar" :style="{ width: p.progress + '%' }"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const stats = [
  { label: 'Missions', value: '04', bg: '#E6F4EA' },
  { label: 'Dépenses', value: '12.4k', bg: '#FCE8E6' },
  { label: 'Offres', value: '08', bg: '#FEF7E0' }
]
const projects = [
  { id: 1, title: 'E-commerce Artisanat', progress: 75 },
  { id: 2, title: 'Social Ads Ramadan', progress: 10 }
]
</script>

<style scoped>
.dashboard { padding: 20px 0; }
.primary { color: var(--color-primary); }
.stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.stat { display: flex; align-items: center; gap: 15px; border: none; }
.icon { width: 40px; height: 40px; border-radius: 10px; }
.label { font-size: 12px; color: var(--color-text-muted); text-transform: uppercase; }
.mt-lg { margin-top: 30px; }
.mt-xl { margin-top: 40px; }
.mt-sm { margin-top: 10px; }
.mb-md { margin-bottom: 20px; }
.projects { border: none; }
.item { padding: 15px; border-bottom: 1px solid var(--color-border); }
.card-sub { border: 1px solid var(--color-border); margin-bottom: 10px; border-radius: 15px; box-shadow: none; padding: 15px; }
.progress { height: 6px; background: #eee; border-radius: 3px; }
.bar { height: 100%; background: var(--color-primary); border-radius: 3px; }
</style>
