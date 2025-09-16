<template>
  <div v-if="show" class="preview-overlay" @click.self="emitClose">
    <div class="preview-card">
      <button class="modal-close" @click="emitClose" aria-label="Close modal">✖</button>
      <h3 class="title">Preview: {{ title }}</h3>

      <div class="preview-grid">
        <!-- Framed standalone (gallery-like) -->
        <div class="framed-standalone">
          <div class="frame">
            <div class="mat">
              <img :src="imageUrl" :alt="title" />
            </div>
          </div>
          <p class="caption">Black frame with white mat (standalone)</p>
        </div>

        <!-- Wall frame mockup -->
        <div class="wall-mockup">
          <div class="frame-container">
            <div class="real-frame" :style="{ backgroundImage: 'url(http://127.0.0.1:8000/Images/wall-frame-with-plant.png)' }">
              <img :src="imageUrl" :alt="title" class="artwork-in-frame" />
            </div>
          </div>
          <p class="caption">Mounted on wall with decorative plant</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  show: { type: Boolean, default: false },
  imageUrl: { type: String, default: '' },
  title: { type: String, default: '' },
})
const emit = defineEmits(['close'])
const emitClose = () => emit('close')
</script>

<style scoped>
.preview-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.7);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 3000;
}
.preview-card {
  background: white;
  color: #222;
  border-radius: 12px;
  max-width: 1000px;
  width: 95%;
  max-height: 90vh;
  overflow-y: auto;
  padding: 1.5rem 1.5rem 2rem;
  position: relative;
}
.modal-close {
  position: absolute;
  top: 1rem;
  right: 1rem;
  background: transparent;
  border: none;
  font-size: 1.6rem;
  cursor: pointer;
}
.title {
  text-align: center;
  margin: 0 0 1rem 0;
}
.preview-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.25rem;
}
@media (max-width: 900px) {
  .preview-grid { grid-template-columns: 1fr; }
}

/* Framed standalone */
.frame {
  background: #111;
  padding: 10px; /* frame thickness */
  border-radius: 4px;
  box-shadow: 0 6px 22px rgba(0,0,0,0.25);
}
.mat {
  background: #fff;
  padding: 18px; /* mat size */
}
.framed-standalone img {
  display: block;
  max-width: 100%;
  height: auto;
}

/* Wall frame mockup */
.wall-mockup {
  display: flex;
  flex-direction: column;
  align-items: center;
}
.frame-container {
  position: relative;
  width: 100%;
  max-width: 550px;
  height: 408px;
  display: flex;
  justify-content: center;
  align-items: center;
}
.real-frame {
  position: relative;
  width: 100%;
  height: 100%;
  background-size: contain;
  background-repeat: no-repeat;
  background-position: center;
  display: flex;
  justify-content: center;
  align-items: center;
}
/* Artwork inside frame */
.artwork-in-frame {
  position: absolute;
  width: 28%;         /* adjust size inside frame */
  high: 60%;
  max-height: 72%;    /* keep proportions */
  object-fit: contain;
  top: 2;           /* adjust vertical placement */
  left: 21.2%;          /* adjust horizontal placement */
}

/* Caption */
.caption {
  text-align: center;
  color: #666;
  font-size: 0.9rem;
  margin-top: 0.5rem;
}
</style>
