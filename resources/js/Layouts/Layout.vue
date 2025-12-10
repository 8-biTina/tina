<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const isCartOpen = ref(false);
const showAuthModal = ref(false);
const isLoginMode = ref(true);

const toggleCart = () => isCartOpen.value = !isCartOpen.value;
const openAuthModal = () => showAuthModal.value = true;
const closeAuthModal = () => showAuthModal.value = false;
</script>

<template>
  <div class="bg-white text-gray-800">
    <div class="bg-black text-white text-center py-2 px-4 text-sm font-medium">
      Free Shipping to San Pedro & Metro Manila on orders over ₱3,000
    </div>

    <header class="sticky top-0 bg-white border-b border-gray-200 z-50">
      <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
          <div class="flex-1 flex items-center justify-start">
            <div class="hidden md:flex space-x-8">
              <Link :href="route('home')" class="text-sm font-medium text-gray-700 hover:text-gray-900">Home</Link>
              <Link :href="route('shop')" class="text-sm font-medium text-gray-700 hover:text-gray-900">Shop</Link>
              <Link :href="route('about')" class="text-sm font-medium text-gray-700 hover:text-gray-900">About</Link>
              <Link :href="route('contact')" class="text-sm font-medium text-gray-700 hover:text-gray-900">Contact</Link>
            </div>
          </div>

          <div class="flex-1 flex justify-center">
            <Link :href="route('home')" class="text-2xl font-bold tracking-wider">TINA</Link>
          </div>

          <div class="flex-1 flex items-center justify-end space-x-6">
            <button @click="openAuthModal" class="text-gray-600 hover:text-gray-900">
              <span class="sr-only">User</span>
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </button>
            <button @click="toggleCart" class="text-gray-600 hover:text-gray-900">
              <span class="sr-only">Cart</span>
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </button>
          </div>
        </div>
      </nav>
    </header>

    <main>
      <slot />
    </main>

    <Teleport to="body">
      <div v-if="isCartOpen" class="fixed inset-0 bg-black bg-opacity-50 z-[90]" @click="toggleCart"></div>
      <div :class="['fixed top-0 right-0 h-full w-full max-w-md bg-white shadow-xl z-[100] transform transition-transform duration-300 ease-in-out', isCartOpen ? 'translate-x-0' : 'translate-x-full']">
        <div class="flex justify-between items-center p-4 border-b">
          <h2 class="text-lg font-medium">Your Cart</h2>
          <button @click="toggleCart" class="text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
        </div>
        <div class="p-8 text-center flex flex-col items-center justify-center h-full">
            <svg class="w-16 h-16 text-gray-300 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
            <p class="text-lg font-medium mb-4">Your cart is empty.</p>
            <Link :href="route('shop')" @click="toggleCart" class="w-full bg-black text-white font-bold py-3 px-4 rounded hover:bg-gray-800 transition-colors">Start Shopping</Link>
        </div>
      </div>
    </Teleport>

    <Teleport to="body">
      <div v-if="showAuthModal" @click.self="closeAuthModal" class="fixed inset-0 bg-black bg-opacity-60 z-[90] flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md relative">
          
          <button 
            @click="closeAuthModal" 
            class="absolute top-2 right-2 p-1 text-gray-500 hover:text-black transition-colors z-50"
            title="Close"
          >
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>

          <div class="flex border-b">
            <button @click="isLoginMode = true" :class="['flex-1 py-4 text-center font-medium', isLoginMode ? 'border-b-2 border-black' : 'text-gray-500']">Sign In</button>
            <button @click="isLoginMode = false" :class="['flex-1 py-4 text-center font-medium', !isLoginMode ? 'border-b-2 border-black' : 'text-gray-500']">Create Account</button>
          </div>
          <div class="p-8">
            <form v-if="isLoginMode" class="space-y-6">
              <input type="email" placeholder="Email Address" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black">
              <input type="password" placeholder="Password" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black">
              <button type="submit" class="w-full bg-black text-white font-bold py-3 rounded hover:bg-gray-800 transition-colors">Sign In</button>
            </form>
            <form v-else class="space-y-6">
              <input type="text" placeholder="Name" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black">
              <input type="email" placeholder="Email Address" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black">
              <input type="password" placeholder="Password" class="w-full border-gray-300 rounded-md focus:ring-black focus:border-black">
              <button type="submit" class="w-full bg-black text-white font-bold py-3 rounded hover:bg-gray-800 transition-colors">Create Account</button>
            </form>
          </div>
        </div>
      </div>
    </Teleport>

    <footer class="bg-gray-50 border-t border-gray-200">
      <div class="container mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-8">
          <div class="col-span-2 md:col-span-1">
            <h3 class="text-xl font-bold mb-4">TINA</h3>
            <p class="text-sm text-gray-500">The Architect of Comfort.</p>
          </div>
          <div>
            <h4 class="font-semibold mb-4">Shop</h4>
            <ul class="space-y-2 text-sm">
              <li><Link :href="route('shop')" class="text-gray-500 hover:text-gray-900">New Arrivals</Link></li>
              <li><Link :href="route('shop')" class="text-gray-500 hover:text-gray-900">Best Sellers</Link></li>
              <li><a href="#" class="text-gray-500 hover:text-gray-900">Sale</a></li>
              <li><a href="#" class="text-gray-500 hover:text-gray-900">Gift Cards</a></li>
            </ul>
          </div>
          <div>
            <h4 class="font-semibold mb-4">Help</h4>
            <ul class="space-y-2 text-sm">
              <li><Link :href="route('contact')" class="text-gray-500 hover:text-gray-900">Contact Us</Link></li>
              <li><a href="#" class="text-gray-500 hover:text-gray-900">Shipping</a></li>
              <li><a href="#" class="text-gray-500 hover:text-gray-900">Returns</a></li>
              <li><a href="#" class="text-gray-500 hover:text-gray-900">Track Order</a></li>
            </ul>
          </div>
          <div>
            <h4 class="font-semibold mb-4">Legal</h4>
            <ul class="space-y-2 text-sm">
              <li><a href="#" class="text-gray-500 hover:text-gray-900">Privacy Policy</a></li>
              <li><a href="#" class="text-gray-500 hover:text-gray-900">Terms of Service</a></li>
              <li><a href="#" class="text-gray-500 hover:text-gray-900">Cookie Policy</a></li>
            </ul>
          </div>
          <div class="col-span-2 md:col-span-1">
            <h4 class="font-semibold mb-4">Social</h4>
            <div class="flex space-x-4 mb-4">
              <a href="#" class="text-gray-500 hover:text-gray-900">IG</a>
              <a href="#" class="text-gray-500 hover:text-gray-900">TikTok</a>
              <a href="#" class="text-gray-500 hover:text-gray-900">FB</a>
            </div>
          </div>
        </div>
        <div class="mt-8 border-t border-gray-200 pt-8 text-center text-sm text-gray-500">
          <p>&copy; 2025 Tina. HQ: San Pedro, Laguna.</p>
        </div>
      </div>
    </footer>
  </div>
</template>