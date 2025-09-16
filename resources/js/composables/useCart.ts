import { ref, computed } from 'vue'

export interface CartItem {
  id: number
  title: string
  image: string
  basePrice: number
  minPrice?: number
  selectedSize: string
  quantity: number
  category: string
  subcategory?: string
}

// Singleton state shared across all components using this module
const cartItems = ref<CartItem[]>([])
const isCartOpen = ref(false)
const pendingItem = ref<Omit<CartItem, 'id'> | null>(null)

// Load cart & pending item from localStorage on initialization
if (typeof window !== 'undefined') {
  try {
    const savedCart = localStorage.getItem('cart')
    if (savedCart) {
      cartItems.value = JSON.parse(savedCart)
    }
  } catch (e) {
    console.error('Failed to parse saved cart:', e)
    cartItems.value = []
  }
  try {
    const savedPending = localStorage.getItem('pending_cart_item')
    if (savedPending) {
      pendingItem.value = JSON.parse(savedPending)
    }
  } catch (e) {
    console.error('Failed to parse pending cart item:', e)
    pendingItem.value = null
  }
  // Keep state in sync if localStorage changes (other tabs or programmatic)
  window.addEventListener('storage', (event) => {
    if (event.key === 'cart' && event.newValue) {
      try {
        cartItems.value = JSON.parse(event.newValue)
      } catch (e) {}
    }
    if (event.key === 'pending_cart_item') {
      try {
        pendingItem.value = event.newValue ? JSON.parse(event.newValue) : null
      } catch (e) {}
    }
  })
}

  // Save cart to localStorage whenever it changes
const saveCart = () => {
  if (typeof window !== 'undefined') {
    localStorage.setItem('cart', JSON.stringify(cartItems.value))
  }
}

const savePendingItem = () => {
  if (typeof window !== 'undefined') {
    if (pendingItem.value) {
      localStorage.setItem('pending_cart_item', JSON.stringify(pendingItem.value))
    } else {
      localStorage.removeItem('pending_cart_item')
    }
  }
}

// Add item to cart
const addToCart = (item: Omit<CartItem, 'id'>) => {
  const existingItemIndex = cartItems.value.findIndex(
    cartItem => 
      cartItem.title === item.title && 
      cartItem.selectedSize === item.selectedSize
  )

  if (existingItemIndex > -1) {
    // Update existing item quantity
    cartItems.value[existingItemIndex].quantity += item.quantity
  } else {
    // Add new item with unique ID
    const newItem: CartItem = {
      ...item,
      id: Date.now() + Math.random() // Simple unique ID generation
    }
    cartItems.value.push(newItem)
  }
  saveCart()
}

// Set pending item (for non-logged-in users)
const setPendingItem = (item: Omit<CartItem, 'id'>) => {
  pendingItem.value = item
  savePendingItem()
}

// Add pending item to cart (after login/registration)
const addPendingItem = () => {
  if (pendingItem.value) {
    addToCart(pendingItem.value)
    pendingItem.value = null
    savePendingItem()
    return true
  }
  return false
}

// Remove item from cart
const removeFromCart = (itemId: number) => {
  const index = cartItems.value.findIndex(item => item.id === itemId)
  if (index > -1) {
    cartItems.value.splice(index, 1)
    saveCart()
  }
}

// Update item quantity
const updateQuantity = (itemId: number, quantity: number) => {
  const item = cartItems.value.find(item => item.id === itemId)
  if (item) {
    if (quantity <= 0) {
      removeFromCart(itemId)
    } else {
      item.quantity = quantity
      saveCart()
    }
  }
}

// Clear cart
const clearCart = () => {
  cartItems.value = []
  saveCart()
}

// Computed properties
const cartCount = computed(() => 
  cartItems.value.reduce((total, item) => total + item.quantity, 0)
)

const cartTotal = computed(() => 
  cartItems.value.reduce((total, item) => {
    const price = item.minPrice || item.basePrice
    return total + (price * item.quantity)
  }, 0)
)

const isCartEmpty = computed(() => cartItems.value.length === 0)

// Toggle cart visibility
const toggleCart = () => {
  isCartOpen.value = !isCartOpen.value
}

const closeCart = () => {
  isCartOpen.value = false
}

export function useCart() {
  return {
    // State
    cartItems,
    isCartOpen,
    pendingItem,
    
    // Computed
    cartCount,
    cartTotal,
    isCartEmpty,
    
    // Methods
    addToCart,
    setPendingItem,
    addPendingItem,
    removeFromCart,
    updateQuantity,
    clearCart,
    toggleCart,
    closeCart
  }
}
