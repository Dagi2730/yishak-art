<template>
  <AdminLayout>
    <div class="d-flex flex-column min-vh-100 bg-light text-dark">
      <main class="container py-5 flex-grow-1">
        <h2 class="mb-4 text-center">Add Artwork</h2>

        <!-- Add Artwork Form -->
        <form @submit.prevent="submitArtwork" class="card bg-white text-dark p-4 shadow-sm mb-5 border-0">
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input v-model="artwork.title" type="text" class="form-control" required />
          </div>

          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea v-model="artwork.description" rows="3" class="form-control"></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Category</label>
            <select v-model="artwork.category" class="form-select" required>
              <option disabled value="">Select Category</option>
              <option>Original</option>
              <option>Limited Edition</option>
              <option>Prints for Fans</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Available Sizes</label>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="S" v-model="artwork.sizes" id="sizeS" />
              <label class="form-check-label" for="sizeS">Small (S)</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="M" v-model="artwork.sizes" id="sizeM" />
              <label class="form-check-label" for="sizeM">Medium (M)</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="L" v-model="artwork.sizes" id="sizeL" />
              <label class="form-check-label" for="sizeL">Large (L)</label>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col">
              <label class="form-label">Price (S)</label>
              <input v-model.number="artwork.priceS" type="number" class="form-control" min="0" />
            </div>
            <div class="col">
              <label class="form-label">Price (M)</label>
              <input v-model.number="artwork.priceM" type="number" class="form-control" min="0" />
            </div>
            <div class="col">
              <label class="form-label">Price (L)</label>
              <input v-model.number="artwork.priceL" type="number" class="form-control" min="0" />
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Image</label>
            <input @change="handleImageUpload" type="file" accept="image/*" class="form-control" required />
          </div>

          <button type="submit" class="btn btn-primary">Add Artwork</button>
        </form>
      </main>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const artwork = ref({
  title: '',
  description: '',
  category: '',
  sizes: [],
  priceS: 0,
  priceM: 0,
  priceL: 0,
  imageFile: null,
});

function handleImageUpload(e) {
  artwork.value.imageFile = e.target.files[0];
}

function submitArtwork() {
  if (!artwork.value.imageFile) {
    alert('Please select an image.');
    return;
  }

  const reader = new FileReader();
  reader.onload = () => {
    // For now, just alert success or reset form
    alert('Artwork added successfully!');
    artwork.value = {
      title: '',
      description: '',
      category: '',
      sizes: [],
      priceS: 0,
      priceM: 0,
      priceL: 0,
      imageFile: null,
    };
  };

  reader.readAsDataURL(artwork.value.imageFile);
}
</script>

<style scoped>
.card-img-top {
  height: 200px;
  object-fit: cover;
}
</style>
