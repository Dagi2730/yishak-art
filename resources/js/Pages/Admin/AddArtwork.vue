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
            <select v-model="artwork.category" class="form-select" required @change="onCategoryChange">
              <option disabled value="">Select Category</option>
              <option value="originals">Originals</option>
              <option value="limited-editions">Limited Editions</option>
              <option value="prints-for-fans">Prints for Fans</option>
            </select>
          </div>

          <div class="mb-3" v-if="artwork.category === 'originals'">
            <label class="form-label">Subcategory</label>
            <select v-model="artwork.subcategory" class="form-select" required>
              <option disabled value="">Select Subcategory</option>
              <option value="live-sketches-strangers">Live sketches of strangers</option>
              <option value="live-sketches-buildings">Live sketches of buildings or monuments</option>
              <option value="monolithic-church-series">Monolithic church series</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Maximum Price</label>
            <input v-model.number="artwork.base_price" type="number" class="form-control" min="0" step="0.01" required />
          </div>

          <div class="mb-3">
            <label class="form-label">Minimum Price (Optional)</label>
            <input v-model.number="artwork.min_price" type="number" class="form-control" min="0" step="0.01" />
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

          <div class="mb-3">
            <label class="form-label">Image</label>
            <input @change="handleImageUpload" type="file" accept="image/*" class="form-control" required />
          </div>

          <button type="submit" class="btn btn-primary" :disabled="isSubmitting">
            {{ isSubmitting ? 'Adding Artwork...' : 'Add Artwork' }}
          </button>
        </form>
      </main>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

const artwork = ref({
  title: '',
  description: '',
  category: '',
  subcategory: '',
  base_price: 0,
  min_price: 0,
  sizes: [],
  imageFile: null,
});

const isSubmitting = ref(false);

function handleImageUpload(e) {
  artwork.value.imageFile = e.target.files[0];
}

function onCategoryChange() {
  // Reset subcategory when category changes
  if (artwork.value.category !== 'originals') {
    artwork.value.subcategory = '';
  }
}

async function submitArtwork() {
  if (!artwork.value.imageFile) {
    alert('Please select an image.');
    return;
  }

  if (artwork.value.sizes.length === 0) {
    alert('Please select at least one size.');
    return;
  }

  if (artwork.value.category === 'originals' && !artwork.value.subcategory) {
    alert('Please select a subcategory for Originals.');
    return;
  }

  if (artwork.value.min_price && Number(artwork.value.min_price) >= Number(artwork.value.base_price)) {
    alert('Minimum price must be less than maximum price.');
    return;
  }

  isSubmitting.value = true;

  try {
    const formData = new FormData();
    formData.append('title', artwork.value.title);
    formData.append('description', artwork.value.description);
    formData.append('category', artwork.value.category);

    // Add subcategory if it's originals
    if (artwork.value.category === 'originals') {
      formData.append('subcategory', artwork.value.subcategory);
    }

    formData.append('base_price', artwork.value.base_price);
    formData.append('min_price', artwork.value.min_price);
    formData.append('image', artwork.value.imageFile);

    // Append each size
    artwork.value.sizes.forEach(size => {
      formData.append('sizes[]', size);
    });

    const response = await fetch('/api/artworks', {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
      },
      credentials: 'include',
      body: formData
    });

    const data = await response.json();

    if (response.ok) {
      alert('Artwork added successfully!');
      // Reset form
      artwork.value = {
        title: '',
        description: '',
        category: '',
        subcategory: '',
        base_price: 0,
        min_price: 0,
        sizes: [],
        imageFile: null,
      };
      // Reset file input
      const fileInput = document.querySelector('input[type="file"]');
      if (fileInput) fileInput.value = '';
    } else {
      if (data.errors) {
        const errorMessages = Object.values(data.errors).flat().join('\n');
        alert('Validation errors:\n' + errorMessages);
      } else {
        alert(data.message || 'Failed to add artwork.');
      }
    }
  } catch (error) {
    console.error('Error:', error);
    alert('An error occurred while adding the artwork.');
  } finally {
    isSubmitting.value = false;
  }
}
</script>

<style scoped>
.d-flex {
  background-color: #f8f9fa;
  min-height: 100vh;
  padding: 20px;
}

.container {
  max-width: 700px;
  margin: 0 auto;
}

.card {
  border-radius: 8px;
  border: none;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  background-color: white;
  padding: 30px;
}

h2 {
  font-weight: 600;
  color: #2c3e50;
  font-size: 24px;
  margin-bottom: 25px;
  text-align: center;
}

.mb-3 {
  margin-bottom: 20px;
}

.form-label {
  font-weight: 500;
  color: #2c3e50;
  margin-bottom: 8px;
  display: block;
  font-size: 14px;
}

.form-control,
.form-select {
  border-radius: 6px;
  border: 1px solid #ddd;
  padding: 12px;
  width: 100%;
  font-size: 14px;
  background-color: #fff;
  color: #333;
}

.form-control:focus,
.form-select:focus {
  border-color: #2c3e50;
  outline: none;
  box-shadow: 0 0 0 2px rgba(44, 62, 80, 0.2);
}

.form-check {
  margin-bottom: 10px;
  display: flex;
  align-items: center;
}

.form-check-input {
  margin-right: 10px;
  width: 18px;
  height: 18px;
}

.form-check-label {
  color: #333;
  font-size: 14px;
}

.btn-primary {
  border-radius: 6px;
  padding: 12px 24px;
  font-weight: 500;
  background-color: #2c3e50;
  border: none;
  transition: background-color 0.3s ease;
  color: white;
  font-size: 16px;
  width: 100%;
  margin-top: 10px;
}

.btn-primary:hover {
  background-color: #1a2530;
}

.btn-primary:disabled {
  background-color: #95a5a6;
  cursor: not-allowed;
}

.card-img-top {
  height: 200px;
  object-fit: cover;
}

@media (max-width: 768px) {
  .d-flex {
    padding: 15px;
  }

  .card {
    padding: 20px;
  }
}
</style>
