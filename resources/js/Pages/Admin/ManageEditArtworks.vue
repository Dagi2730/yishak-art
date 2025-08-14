<template>
  <AdminLayout>
    <div class="d-flex flex-column min-vh-100 bg-light text-dark">
      <main class="container py-5 flex-grow-1">
        <h2 class="mb-4 text-center">Manage & Edit Artworks</h2>

        <!-- Search Input -->
        <div class="mb-4">
          <input
            type="search"
            placeholder="Search artworks by title..."
            v-model="search"
            @input="filterArtworks"
            class="form-control"
          />
        </div>

        <div class="row">
          <!-- Artwork List -->
          <div class="col-md-5 mb-4">
            <ul class="list-group overflow-auto" style="max-height: 500px;">
              <li
                v-for="art in filteredArtworks"
                :key="art.id"
                class="list-group-item list-group-item-action"
                :class="{ active: art.id === currentArtwork.id }"
                @click="selectArtwork(art)"
                style="cursor: pointer;"
              >
                <strong>{{ art.title }}</strong> by Yishak
              </li>
            </ul>
            <p v-if="filteredArtworks.length === 0" class="mt-3 text-muted">No artworks found.</p>
          </div>

          <!-- Edit Form -->
          <div class="col-md-7">
            <form
              v-if="currentArtwork.id"
              @submit.prevent="submitArtwork"
              class="card bg-white text-dark p-4 shadow-sm border-0"
            >
              <div class="mb-3">
                <label class="form-label" for="title">Title</label>
                <input
                  id="title"
                  v-model="currentArtwork.title"
                  type="text"
                  class="form-control"
                  required
                />
              </div>

              <!-- Artist input removed -->

              <div class="mb-3">
                <label class="form-label" for="description">Description</label>
                <textarea
                  id="description"
                  v-model="currentArtwork.description"
                  rows="3"
                  class="form-control"
                ></textarea>
              </div>

              <div class="mb-3">
                <label class="form-label" for="category">Category</label>
                <select
                  id="category"
                  v-model="currentArtwork.category"
                  class="form-select"
                  required
                >
                  <option disabled value="">Select Category</option>
                  <option>Original</option>
                  <option>Limited Edition</option>
                  <option>Prints for Fans</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">Available Sizes</label>
                <div class="form-check" v-for="size in ['S', 'M', 'L']" :key="size">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    :id="'size' + size"
                    :value="size"
                    v-model="currentArtwork.sizes"
                  />
                  <label class="form-check-label" :for="'size' + size">
                    {{ size === 'S' ? 'Small (S)' : size === 'M' ? 'Medium (M)' : 'Large (L)' }}
                  </label>
                </div>
              </div>

              <div class="row mb-3">
                <div class="col">
                  <label class="form-label" for="priceS">Price (S)</label>
                  <input
                    id="priceS"
                    v-model.number="currentArtwork.priceS"
                    type="number"
                    class="form-control"
                    min="0"
                  />
                </div>
                <div class="col">
                  <label class="form-label" for="priceM">Price (M)</label>
                  <input
                    id="priceM"
                    v-model.number="currentArtwork.priceM"
                    type="number"
                    class="form-control"
                    min="0"
                  />
                </div>
                <div class="col">
                  <label class="form-label" for="priceL">Price (L)</label>
                  <input
                    id="priceL"
                    v-model.number="currentArtwork.priceL"
                    type="number"
                    class="form-control"
                    min="0"
                  />
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label" for="image">Artwork Image</label>
                <input
                  @change="handleImageUpload"
                  id="image"
                  type="file"
                  accept="image/*"
                  class="form-control"
                />
                <small class="text-muted">Leave empty to keep current image</small>
              </div>

              <div class="mb-3" v-if="previewImage">
                <label class="form-label">Image Preview:</label>
                <img
                  :src="previewImage"
                  alt="Artwork Preview"
                  class="img-fluid rounded"
                  style="max-height: 200px;"
                />
              </div>

              <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>

            <p v-else class="text-center text-muted mt-5">
              Select an artwork from the list to edit its details.
            </p>
          </div>
        </div>
      </main>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, computed } from "vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";

// Dummy artworks data, replace with API call or props as needed
const artworks = ref([
  {
    id: 1,
    title: "Sunset Portrait",
    artist: "Yishak",
    description: "A beautiful sunset painting.",
    category: "Original",
    sizes: ["S", "M"],
    priceS: 150,
    priceM: 250,
    priceL: 0,
    imageUrl: "https://via.placeholder.com/400x200?text=Sunset+Portrait",
  },
  {
    id: 2,
    title: "Mountain Landscape",
    artist: "Yishak",
    description: "Mountain view in autumn.",
    category: "Limited Edition",
    sizes: ["M", "L"],
    priceS: 0,
    priceM: 300,
    priceL: 450,
    imageUrl: "https://via.placeholder.com/400x200?text=Mountain+Landscape",
  },
]);

const search = ref("");
const filteredArtworks = computed(() => {
  if (!search.value.trim()) return artworks.value;
  return artworks.value.filter(
    (art) =>
      art.title.toLowerCase().includes(search.value.toLowerCase())
  );
});

const currentArtwork = reactive({
  id: null,
  title: "",
  artist: "Yishak", // always Yishak
  description: "",
  category: "",
  sizes: [],
  priceS: 0,
  priceM: 0,
  priceL: 0,
  imageUrl: "",
  imageFile: null,
});
const previewImage = ref("");

function selectArtwork(art) {
  Object.assign(currentArtwork, JSON.parse(JSON.stringify(art)));
  currentArtwork.artist = "Yishak"; // force artist
  previewImage.value = currentArtwork.imageUrl;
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

function submitArtwork() {
  if (!currentArtwork.title.trim() || !currentArtwork.category) {
    alert("Please fill in required fields.");
    return;
  }

  currentArtwork.artist = "Yishak"; // force artist here too

  const index = artworks.value.findIndex((a) => a.id === currentArtwork.id);
  if (index === -1) {
    alert("Artwork not found.");
    return;
  }

  if (currentArtwork.imageFile) {
    const reader = new FileReader();
    reader.onload = () => {
      artworks.value[index] = {
        ...currentArtwork,
        imageUrl: reader.result,
      };
      alert("Artwork updated successfully!");
      resetCurrentArtwork();
    };
    reader.readAsDataURL(currentArtwork.imageFile);
  } else {
    artworks.value[index] = { ...currentArtwork };
    alert("Artwork updated successfully!");
    resetCurrentArtwork();
  }
}

function resetCurrentArtwork() {
  currentArtwork.id = null;
  currentArtwork.title = "";
  currentArtwork.artist = "Yishak"; // reset artist to Yishak
  currentArtwork.description = "";
  currentArtwork.category = "";
  currentArtwork.sizes = [];
  currentArtwork.priceS = 0;
  currentArtwork.priceM = 0;
  currentArtwork.priceL = 0;
  currentArtwork.imageUrl = "";
  currentArtwork.imageFile = null;
  previewImage.value = "";
  search.value = "";
}
</script>

<style scoped>
.img-fluid {
  max-width: 100%;
  height: auto;
}
</style>
