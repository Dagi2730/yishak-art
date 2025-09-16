<template>
  <AdminLayout>
    <div class="admin-artworks-container">
      <main class="admin-main-content">
        <div class="admin-header">
          <h2 class="admin-title">Artwork Management</h2>
          <p class="admin-subtitle">Edit, update, and manage your artwork collection</p>
        </div>

        <!-- Search and Controls -->
        <div class="controls-section">
          <div class="search-container">
            <i class="fas fa-search search-icon"></i>
            <input
              type="search"
              placeholder="Search artworks by title or category..."
              v-model="search"
              @input="filterArtworks"
              class="search-input"
            />
          </div>
          <button @click="refreshArtworks" class="refresh-btn">
            <i class="fas fa-sync-alt"></i> Refresh
          </button>
        </div>

        <div class="artworks-content">
          <!-- Artwork List -->
          <div class="artworks-list-section">
            <div class="section-header">
              <h5>Artwork Collection <span class="count-badge">{{ filteredArtworks.length }}</span></h5>
            </div>

            <div class="artworks-list-container">
              <ul class="artworks-list">
                <li
                  v-for="art in filteredArtworks"
                  :key="art.id"
                  class="artwork-item"
                  :class="{ active: art.id === currentArtwork.id }"
                  @click="selectArtwork(art)"
                >
                  <div class="artwork-preview">
                    <div class="artwork-thumbnail" :style="getThumbnailStyle(art)"></div>
                    <div class="artwork-info">
                      <h6 class="artwork-title">{{ art.title }}</h6>
                      <div class="artwork-meta">
                        <span class="category-tag">{{ formatCategory(art.category) }}</span>
                        <span class="artwork-price">{{ art.base_price }} ETB</span>
                      </div>
                    </div>
                  </div>
                  <div class="artwork-actions">
                    <button
                      @click.stop="editArtwork(art)"
                      class="icon-btn"
                      title="Edit"
                    >
                      <i class="fas fa-edit"></i>
                    </button>
                    <button
                      @click.stop="deleteArtwork(art)"
                      class="icon-btn danger"
                      title="Delete"
                    >
                      <i class="fas fa-trash"></i>
                    </button>
                  </div>
                </li>
              </ul>
              <p v-if="filteredArtworks.length === 0" class="empty-state">No artworks found</p>
            </div>
          </div>

          <!-- Edit Form -->
          <div class="edit-form-section">
            <div
              v-if="currentArtwork.id"
              class="edit-form-card"
            >
              <div class="form-header">
                <h5>Edit Artwork</h5>
                <button type="button" @click="cancelEdit" class="icon-btn">
                  <i class="fas fa-times"></i>
                </button>
              </div>

              <form @submit.prevent="submitArtwork" class="artwork-form">
                <div class="form-grid">
                  <div class="form-group">
                    <label class="form-label" for="title">Title <span class="required">*</span></label>
                    <input
                      id="title"
                      v-model="currentArtwork.title"
                      type="text"
                      class="form-control"
                      required
                    />
                  </div>

                  <div class="form-group">
                    <label class="form-label" for="base_price">Maximum Price <span class="required">*</span></label>
                    <div class="price-input-container">
                      <input
                        id="base_price"
                        v-model.number="currentArtwork.base_price"
                        type="number"
                        class="form-control with-currency"
                        min="0"
                        step="0.01"
                        required
                      />
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label" for="description">Description</label>
                  <textarea
                    id="description"
                    v-model="currentArtwork.description"
                    rows="3"
                    class="form-control"
                    placeholder="Add a detailed description of the artwork..."
                  ></textarea>
                </div>

                <div class="form-grid">
                  <div class="form-group">
                    <label class="form-label" for="category">Category <span class="required">*</span></label>
                    <select
                      id="category"
                      v-model="currentArtwork.category"
                      class="form-select"
                      required
                      @change="onCategoryChange"
                    >
                      <option disabled value="">Select Category</option>
                      <option value="originals">Originals</option>
                      <option value="limited-editions">Limited Editions</option>
                      <option value="prints-for-fans">Prints for Fans</option>
                    </select>
                  </div>

                  <div class="form-group" v-if="currentArtwork.category === 'originals'">
                    <label class="form-label" for="subcategory">Subcategory <span class="required">*</span></label>
                    <select
                      id="subcategory"
                      v-model="currentArtwork.subcategory"
                      class="form-select"
                      required
                    >
                      <option disabled value="">Select Subcategory</option>
                      <option value="live-sketches-strangers">Live sketches of strangers</option>
                      <option value="live-sketches-buildings">Live sketches of buildings or monuments</option>
                      <option value="monolithic-church-series">Monolithic church series</option>
                    </select>
                  </div>
                </div>

                <div class="form-grid">
                  <div class="form-group">
                    <label class="form-label" for="min_price">Minimum Price (Optional)</label>
                    <div class="price-input-container">
                      <input
                        id="min_price"
                        v-model.number="currentArtwork.min_price"
                        type="number"
                        class="form-control with-currency"
                        min="0"
                        step="0.01"
                      />
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="form-label" for="status">Status</label>
                    <select
                      id="status"
                      v-model="currentArtwork.status"
                      class="form-select"
                    >
                      <option value="available">Available</option>
                      <option value="sold">Sold</option>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label">Available Sizes <span class="required">*</span></label>
                  <div class="sizes-container">
                    <label class="size-option" v-for="size in ['S', 'M', 'L']" :key="size">
                      <input
                        type="checkbox"
                        :id="'size' + size"
                        :value="size"
                        v-model="currentArtwork.sizes"
                      />
                      <span class="size-label">
                        {{ size === 'S' ? 'Small' : size === 'M' ? 'Medium' : 'Large' }}
                      </span>
                    </label>
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label" for="image">Artwork Image</label>
                  <div class="image-upload-container">
                    <label for="image" class="image-upload-label">
                      <i class="fas fa-cloud-upload-alt"></i>
                      <span>Choose new image</span>
                    </label>
                    <input
                      @change="handleImageUpload"
                      id="image"
                      type="file"
                      accept="image/*"
                      class="image-upload-input"
                    />
                    <small class="image-upload-hint">Leave empty to keep current image</small>
                  </div>
                </div>

                <div class="form-group" v-if="previewImage">
                  <label class="form-label">Image Preview:</label>
                  <div class="image-preview-container">
                    <img
                      :src="previewImage"
                      alt="Artwork Preview"
                      class="image-preview"
                    />
                  </div>
                </div>

                <div class="form-actions">
                  <button type="submit" class="btn-primary" :disabled="isSubmitting">
                    <i class="fas fa-spinner fa-spin" v-if="isSubmitting"></i>
                    {{ isSubmitting ? 'Saving...' : 'Save Changes' }}
                  </button>
                  <button type="button" @click="deleteArtwork(currentArtwork)" class="btn-danger">
                    <i class="fas fa-trash"></i> Delete Artwork
                  </button>
                </div>
              </form>
            </div>

            <div v-else class="empty-form-state">
              <div class="empty-form-icon">
                <i class="fas fa-edit"></i>
              </div>
              <h5>Select an Artwork</h5>
              <p>Choose an artwork from the list to edit its details</p>
            </div>
          </div>
        </div>
      </main>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from "vue";
import AdminLayout from "@/layouts/AdminLayout.vue";

const artworks = ref([]);
const search = ref("");
const isSubmitting = ref(false);
const previewImage = ref("");

const currentArtwork = reactive({
  id: null,
  title: "",
  description: "",
  category: "",
  subcategory: "",
  base_price: 0,
  min_price: 0,
  sizes: [],
  status: "available",
  images: [],
  imageFile: null,
});

const filteredArtworks = computed(() => {
  if (!search.value.trim()) return artworks.value;
  return artworks.value.filter(
    (art) =>
      art.title.toLowerCase().includes(search.value.toLowerCase()) ||
      art.category.toLowerCase().includes(search.value.toLowerCase())
  );
});

function formatCategory(category) {
  const categories = {
    'originals': 'Originals',
    'limited-editions': 'Limited Editions',
    'prints-for-fans': 'Prints for Fans'
  };
  return categories[category] || category;
}

function getThumbnailStyle(art) {
  if (art.images && art.images.length > 0) {
    const img = art.images[0];
    const url = (typeof img === 'string' && (img.startsWith('http://') || img.startsWith('https://')))
      ? img
      : `/storage/${img}`;
    return {
      backgroundImage: `url(${url})`
    };
  }
  return {
    backgroundColor: '#f0f0f0',
    display: 'flex',
    alignItems: 'center',
    justifyContent: 'center'
  };
}

async function fetchArtworks() {
  try {
    const response = await fetch('/api/admin/artworks', {
      credentials: 'include'
    });
    const data = await response.json();
    if (response.ok) {
      artworks.value = data.artworks || [];
    } else {
      console.error('Failed to fetch artworks:', data.message);
    }
  } catch (error) {
    console.error('Error fetching artworks:', error);
  }
}

function selectArtwork(art) {
  Object.assign(currentArtwork, {
    id: art.id,
    title: art.title,
    description: art.description || '',
    category: art.category,
    subcategory: art.subcategory || '',
    base_price: Number(art.base_price),
    min_price: Number(art.min_price || 0),
    sizes: art.sizes || [],
    status: art.status || 'available',
    images: art.images || [],
    imageFile: null
  });

  // Set preview image
  if (art.images && art.images.length > 0) {
    const img = art.images[0];
    previewImage.value = (typeof img === 'string' && (img.startsWith('http://') || img.startsWith('https://')))
      ? img
      : `/storage/${img}`;
  } else {
    previewImage.value = '';
  }
}

function editArtwork(art) {
  selectArtwork(art);
}

function cancelEdit() {
  resetCurrentArtwork();
}

function onCategoryChange() {
  if (currentArtwork.category !== 'originals') {
    currentArtwork.subcategory = '';
  }
}

function handleImageUpload(e) {
  const file = e.target.files[0];
  if (file) {
    currentArtwork.imageFile = file;
    const reader = new FileReader();
    reader.onload = () => {
      previewImage.value = reader.result;
    };
    reader.readAsDataURL(file);
  }
}

async function submitArtwork() {
  if (!currentArtwork.title.trim() || !currentArtwork.category) {
    alert("Please fill in required fields.");
    return;
  }

  if (currentArtwork.category === 'originals' && !currentArtwork.subcategory) {
    alert("Please select a subcategory for Originals.");
    return;
  }

  if (currentArtwork.sizes.length === 0) {
    alert("Please select at least one size.");
    return;
  }

  if (currentArtwork.min_price && Number(currentArtwork.min_price) >= Number(currentArtwork.base_price)) {
    alert('Minimum price must be less than maximum price.');
    return;
  }

  isSubmitting.value = true;

  try {
    const formData = new FormData();
    formData.append('title', currentArtwork.title);
    formData.append('description', currentArtwork.description);
    formData.append('category', currentArtwork.category);
    if (currentArtwork.category === 'originals') {
      formData.append('subcategory', currentArtwork.subcategory);
    }
    formData.append('base_price', currentArtwork.base_price);
    formData.append('min_price', currentArtwork.min_price);
    formData.append('status', currentArtwork.status);
  if (currentArtwork.imageFile) {
      formData.append('image', currentArtwork.imageFile);
    }
    currentArtwork.sizes.forEach(size => {
      formData.append('sizes[]', size);
    });

    // Use POST with method override to ensure Laravel parses multipart form-data on update
    formData.append('_method', 'PUT');
    const response = await fetch(`/api/artworks/${currentArtwork.id}`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
      },
      credentials: 'include',
      body: formData
    });

    const data = await response.json();
    if (response.ok) {
      alert('Artwork updated successfully!');
      await fetchArtworks(); // Refresh the list
      resetCurrentArtwork();
    } else if (response.status === 422 && data.errors) {
      const msg = Object.values(data.errors).flat().join('\n')
      alert('Validation errors:\n' + msg)
    } else {
      alert(data.message || 'Failed to update artwork');
    }
  } catch (error) {
    console.error('Error updating artwork:', error);
    alert('An error occurred while updating the artwork');
  } finally {
    isSubmitting.value = false;
  }
}

async function deleteArtwork(art) {
  if (!confirm(`Are you sure you want to delete "${art.title}"? This action cannot be undone.`)) {
    return;
  }

  try {
    const response = await fetch(`/api/artworks/${art.id}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
      },
      credentials: 'include'
    });

    if (response.ok) {
      alert('Artwork deleted successfully!');
      await fetchArtworks(); // Refresh the list
      if (currentArtwork.id === art.id) {
    resetCurrentArtwork();
      }
    } else {
      const data = await response.json();
      alert(data.message || 'Failed to delete artwork');
    }
  } catch (error) {
    console.error('Error deleting artwork:', error);
    alert('An error occurred while deleting the artwork');
  }
}

function resetCurrentArtwork() {
  Object.assign(currentArtwork, {
    id: null,
    title: "",
    description: "",
    category: "",
    subcategory: "",
    base_price: 0,
    min_price: 0,
    sizes: [],
    status: "available",
    images: [],
    imageFile: null
  });
  previewImage.value = "";
  search.value = "";
}

function filterArtworks() {
  // This is handled by the computed property
}

function refreshArtworks() {
  fetchArtworks();
}

onMounted(() => {
  fetchArtworks();
});
</script>

<style scoped>
.admin-artworks-container {
  min-height: 100vh;
  background-color: #f8f9fa;
  padding: 20px;
}

.admin-main-content {
  max-width: 1400px;
  margin: 0 auto;
}

.admin-header {
  margin-bottom: 30px;
}

.admin-title {
  font-size: 28px;
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 5px;
}

.admin-subtitle {
  color: #7f8c8d;
  font-size: 16px;
  margin: 0;
}

.controls-section {
  display: flex;
  gap: 15px;
  margin-bottom: 25px;
  align-items: center;
}

.search-container {
  position: relative;
  flex: 1;
  max-width: 500px;
}

.search-icon {
  position: absolute;
  left: 15px;
  top: 50%;
  transform: translateY(-50%);
  color: #95a5a6;
  z-index: 2;
}

.search-input {
  width: 100%;
  padding: 12px 15px 12px 45px;
  border: 1px solid #e0e0e0;
  border-radius: 10px;
  font-size: 16px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
}

.search-input:focus {
  outline: none;
  border-color: #3498db;
  box-shadow: 0 2px 8px rgba(52, 152, 219, 0.2);
}

.refresh-btn {
  padding: 12px 20px;
  background: white;
  border: 1px solid #e0e0e0;
  border-radius: 10px;
  color: #2c3e50;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  gap: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.refresh-btn:hover {
  background: #f8f9fa;
  border-color: #3498db;
  color: #3498db;
}

.artworks-content {
  display: grid;
  grid-template-columns: 1fr 1.5fr;
  gap: 25px;
}

.artworks-list-section {
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  overflow: hidden;
}

.section-header {
  padding: 20px;
  border-bottom: 1px solid #eee;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.section-header h5 {
  margin: 0;
  font-weight: 600;
  color: #2c3e50;
  display: flex;
  align-items: center;
  gap: 10px;
}

.count-badge {
  background: #3498db;
  color: white;
  padding: 2px 10px;
  border-radius: 12px;
  font-size: 14px;
}

.artworks-list-container {
  max-height: 70vh;
  overflow-y: auto;
}

.artworks-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.artwork-item {
  padding: 15px 20px;
  border-bottom: 1px solid #f0f0f0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  cursor: pointer;
  transition: all 0.2s ease;
}

.artwork-item:hover {
  background-color: #f8fafd;
}

.artwork-item.active {
  background-color: #e1f0fa;
  border-left: 4px solid #3498db;
}

.artwork-preview {
  display: flex;
  align-items: center;
  gap: 15px;
  flex: 1;
}

.artwork-thumbnail {
  width: 60px;
  height: 60px;
  border-radius: 8px;
  background-size: cover;
  background-position: center;
  flex-shrink: 0;
}

.artwork-info {
  flex: 1;
}

.artwork-title {
  margin: 0 0 5px 0;
  font-weight: 600;
  font-size: 16px;
  color: #2c3e50;
}

.artwork-meta {
  display: flex;
  align-items: center;
  gap: 10px;
}

.category-tag {
  background: #e8f4fd;
  color: #3498db;
  padding: 3px 10px;
  border-radius: 12px;
  font-size: 12px;
  font-weight: 500;
}

.artwork-price {
  font-size: 14px;
  font-weight: 600;
  color: #27ae60;
}

.artwork-actions {
  display: flex;
  gap: 5px;
}

.icon-btn {
  width: 36px;
  height: 36px;
  border-radius: 8px;
  border: 1px solid #e0e0e0;
  background: white;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  color: #7f8c8d;
  transition: all 0.2s ease;
}

.icon-btn:hover {
  background: #f8f9fa;
  color: #3498db;
}

.icon-btn.danger:hover {
  color: #e74c3c;
}

.empty-state {
  text-align: center;
  padding: 40px 20px;
  color: #95a5a6;
  font-style: italic;
}

.edit-form-section {
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  overflow: hidden;
  min-height: 500px;
}

.edit-form-card {
  padding: 0;
}

.form-header {
  padding: 20px;
  border-bottom: 1px solid #eee;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.form-header h5 {
  margin: 0;
  font-weight: 600;
  color: #2c3e50;
}

.artwork-form {
  padding: 20px;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

.form-group {
  margin-bottom: 20px;
}

.form-label {
  display: block;
  margin-bottom: 8px;
  font-weight: 500;
  color: #2c3e50;
}

.required {
  color: #e74c3c;
}

.form-control {
  width: 100%;
  padding: 12px 15px;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  font-size: 16px;
  transition: all 0.2s ease;
}

.form-control:focus {
  outline: none;
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.form-select {
  width: 100%;
  padding: 12px 15px;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  font-size: 16px;
  background-color: white;
  transition: all 0.2s ease;
}

.form-select:focus {
  outline: none;
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.price-input-container {
  position: relative;
}

.currency-symbol {
  position: absolute;
  left: 15px;
  top: 50%;
  transform: translateY(-50%);
  color: #7f8c8d;
  z-index: 2;
}

.form-control.with-currency {
  padding-left: 30px;
}

.sizes-container {
  display: flex;
  gap: 15px;
}

.size-option {
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
}

.size-label {
  padding: 8px 16px;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  transition: all 0.2s ease;
}

.size-option input[type="checkbox"]:checked + .size-label {
  background: #3498db;
  color: white;
  border-color: #3498db;
}

.image-upload-container {
  border: 2px dashed #e0e0e0;
  border-radius: 8px;
  padding: 20px;
  text-align: center;
  transition: all 0.2s ease;
}

.image-upload-container:hover {
  border-color: #3498db;
}

.image-upload-label {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  color: #3498db;
  cursor: pointer;
  font-weight: 500;
}

.image-upload-input {
  display: none;
}

.image-upload-hint {
  display: block;
  margin-top: 8px;
  color: #95a5a6;
  font-size: 14px;
}

.image-preview-container {
  margin-top: 10px;
  text-align: center;
}

.image-preview {
  max-width: 100%;
  max-height: 300px;
  border-radius: 8px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.form-actions {
  display: flex;
  gap: 15px;
  margin-top: 30px;
  padding-top: 20px;
  border-top: 1px solid #eee;
}

.btn-primary {
  padding: 12px 25px;
  background: #3498db;
  color: white;
  border: none;
  border-radius: 8px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  gap: 8px;
}

.btn-primary:hover:not(:disabled) {
  background: #2980b9;
}

.btn-primary:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.btn-danger {
  padding: 12px 25px;
  background: white;
  color: #e74c3c;
  border: 1px solid #e74c3c;
  border-radius: 8px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  gap: 8px;
}

.btn-danger:hover {
  background: #e74c3c;
  color: white;
}

.empty-form-state {
  padding: 60px 20px;
  text-align: center;
  color: #95a5a6;
}

.empty-form-icon {
  font-size: 48px;
  margin-bottom: 20px;
  color: #e0e0e0;
}

.empty-form-state h5 {
  margin: 0 0 10px 0;
  color: #7f8c8d;
}

.empty-form-state p {
  margin: 0;
}

@media (max-width: 992px) {
  .artworks-content {
    grid-template-columns: 1fr;
  }

  .form-grid {
    grid-template-columns: 1fr;
  }
}
</style>
