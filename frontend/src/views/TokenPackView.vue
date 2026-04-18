<template>
  <div class="packs">
    <div class="header text-center mb-xl">
      <span class="badge badge-accent">Boostez votre visibilité</span>
      <h1 class="font-serif mt-sm">Packs de Tokens MorLancer</h1>
      <p class="text-muted mt-sm">Propulsez votre profil et gérez vos missions en toute simplicité.</p>
    </div>

    <div class="packs-grid">
      <div v-for="p in packs" :key="p.name" class="card pack" :class="{ featured: p.featured }">
        <div v-if="p.badge" class="pack-badge">{{ p.badge }}</div>
        <p class="pack-name">{{ p.name }}</p>
        <h2 class="tokens font-serif">{{ p.tokens }} <span>Tokens</span></h2>
        <ul class="features">
          <li v-for="f in p.features" :key="f">{{ f }}</li>
        </ul>
        <div class="price font-serif">{{ p.price }} <span>MAD</span></div>
        <button class="btn-primary w-full mt-md">Choisir ce pack</button>
      </div>
    </div>
  </div>
</template>

<script setup>
const packs = [
  { name: 'ESSENTIEL', tokens: 50, price: 100, features: ['2 Missions mises en avant', 'Badge Bronze temporaire'], featured: false },
  { name: 'PROFESSIONNEL', tokens: 150, price: 250, badge: 'RECOMMANDÉ', features: ['8 Missions mises en avant', 'Support Prioritaire 24/7', 'Badge Argent Profil'], featured: true },
  { name: 'ELITE', tokens: 400, price: 600, badge: 'MEILLEURE VALEUR', features: ['Visibilité Illimitée', 'Accès Beta Nouvelles Missions', 'Badge Or Artisan Premium'], featured: false }
]
</script>

<style scoped>
.packs { padding: 40px 0; }
.text-center { text-align: center; }
.badge-accent { background: var(--color-accent-red); color: white; }
.packs-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
.pack { position: relative; padding: 40px 30px; border: 1px solid var(--color-border); text-align: center; }
.pack.featured { border: 2px solid var(--color-primary); transform: scale(1.05); z-index: 10; }
.pack-badge { position: absolute; top: -15px; left: 50%; transform: translateX(-50%); background: var(--color-accent-red); color: white; padding: 5px 15px; border-radius: 50px; font-size: 10px; font-weight: 700; }
.pack-name { font-size: 12px; font-weight: 700; letter-spacing: 2px; color: var(--color-text-muted); margin-bottom: 20px; }
.tokens { font-size: 40px; }
.tokens span { font-size: 16px; color: var(--color-text-muted); }
.features { list-style: none; margin: 30px 0; text-align: left; }
.features li { font-size: 14px; margin-bottom: 12px; display: flex; gap: 10px; }
.features li::before { content: '✓'; color: var(--color-primary); font-weight: bold; }
.price { font-size: 32px; margin-bottom: 20px; }
.price span { font-size: 14px; color: var(--color-text-muted); }
.w-full { width: 100%; }
.mt-md { margin-top: 20px; }
.mt-sm { margin-top: 10px; }
.mb-xl { margin-bottom: 50px; }
</style>
