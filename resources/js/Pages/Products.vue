<script setup>
import Layout from '@/Layouts/Layout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const products = ref([
  { id: 1, name: 'The San Pedro Blouse', price: '₱2,450' },
  { id: 2, name: 'Laguna Linen Trousers', price: '₱3,200' },
  { id: 3, name: 'Rizal Silk Cami', price: '₱1,850' },
  { id: 4, name: 'Manila High-Waist Jean', price: '₱3,500' },
  { id: 5, name: 'Classic Poplin Shirt', price: '₱2,800' },
  { id: 6, name: 'Metro A-Line Skirt', price: '₱2,950' },
  { id: 7, name: 'The Barong Blazer', price: '₱5,100' },
  { id: 8, name: 'Everyday Knit Dress', price: '₱3,800' },
  { id: 9, name: 'Weekend Market Tote', price: '₱1,200' },
  { id: 10, name: 'City Comfort Shorts', price: '₱1,900' },
  { id: 11, name: 'Formal Filipiniana Top', price: '₱4,500' },
  { id: 12, name: 'Modern Terno Pantsuit', price: '₱6,200' },
]);

const colors = ['#FFFFFF', '#E5E7EB', '#A1A1AA', '#404040', '#FDE68A', '#BFDBFE', '#FCA5A5'];
</script>

<template>
    <Head title="Shop - Tina" />
    <Layout>
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center mb-16">
                <h1 class="text-5xl font-thin uppercase tracking-widest">All Collections</h1>
                <p class="mt-4 text-gray-500 text-sm">Discover pieces designed for a life of comfort and style.</p>
            </div>
            <div class="grid md:grid-cols-4 gap-12">
                <aside class="md:col-span-1">
                    <div class="space-y-10 sticky top-24">
                        <div>
                            <h3 class="font-semibold text-lg mb-4">Price</h3>
                             <input type="range" min="1000" max="7000" value="7000" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                             <div class="text-sm text-gray-600 mt-2 flex justify-between">
                                 <span>₱1,000</span>
                                 <span>₱7,000</span>
                             </div>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg mb-4">Color</h3>
                            <div class="flex flex-wrap gap-2">
                                <button v-for="color in colors" :key="color" class="w-8 h-8 rounded-full border border-gray-300" :style="{ backgroundColor: color }"></button>
                            </div>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg mb-4">Size</h3>
                            <div class="flex flex-wrap gap-2 text-sm">
                                <button class="w-12 h-12 border rounded-full hover:bg-gray-100 transition">XS</button>
                                <button class="w-12 h-12 border rounded-full hover:bg-gray-100 transition">S</button>
                                <button class="w-12 h-12 border rounded-full hover:bg-gray-100 transition">M</button>
                                <button class="w-12 h-12 border rounded-full hover:bg-gray-100 transition">L</button>
                                <button class="w-12 h-12 border rounded-full hover:bg-gray-100 transition">XL</button>
                            </div>
                        </div>
                    </div>
                </aside>

                <main class="md:col-span-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
                    <div v-for="product in products" :key="product.id" class="group relative">
                        <div class="w-full h-96 bg-gray-200 rounded-md overflow-hidden">
                            <img :src="`https://placehold.co/400x500/F3F4F6/9CA3AF?text=${product.name.replace(/\s/g, '+')}`" :alt="product.name" class="w-full h-full object-center object-cover">
                            <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <button class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-900 shadow-md cursor-default">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-between">
                            <div>
                                <h3 class="text-sm text-gray-700">
                                    <Link :href="`/shop/${product.id}`">
                                        {{ product.name }}
                                    </Link>
                                </h3>
                            </div>
                            <p class="text-sm font-medium text-gray-900">{{ product.price }}</p>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </Layout>
</template>