<script setup>
import Layout from '@/Layouts/Layout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Welcome - Tina" />
    <Layout>
        <div class="space-y-12 md:space-y-24 pb-24">
            <section class="h-screen min-h-[700px] relative flex items-center justify-center text-center">
                <img src="https://picsum.photos/seed/hero/1920/1080" alt="Hero Image" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-black opacity-30"></div>
                <div class="z-10">
                    <h1 class="text-5xl md:text-7xl font-serif mb-4 text-white">Elegance in Simplicity</h1>
                    <p class="text-lg mb-8 text-white">Discover luxury that feels like home.</p>
                    <Link :href="route('shop')" class="bg-white text-black font-bold py-3 px-10 hover:bg-gray-200 transition-colors">
                        Shop Collection
                    </Link>
                </div>
            </section>

            <section class="bg-white py-6 overflow-hidden">
                <div class="marquee-container">
                    <div class="marquee-track">
                        
                        <div class="marquee-group">
                            <span class="text-4xl font-serif mx-8 text-gray-800 whitespace-nowrap">Sustainable - Local - Luxury</span>
                            <span class="text-4xl font-serif mx-8 text-gray-800 whitespace-nowrap">Sustainable - Local - Luxury</span>
                            <span class="text-4xl font-serif mx-8 text-gray-800 whitespace-nowrap">Sustainable - Local - Luxury</span>
                            <span class="text-4xl font-serif mx-8 text-gray-800 whitespace-nowrap">Sustainable - Local - Luxury</span>
                        </div>

                        <div class="marquee-group" aria-hidden="true">
                            <span class="text-4xl font-serif mx-8 text-gray-800 whitespace-nowrap">Sustainable - Local - Luxury</span>
                            <span class="text-4xl font-serif mx-8 text-gray-800 whitespace-nowrap">Sustainable - Local - Luxury</span>
                            <span class="text-4xl font-serif mx-8 text-gray-800 whitespace-nowrap">Sustainable - Local - Luxury</span>
                            <span class="text-4xl font-serif mx-8 text-gray-800 whitespace-nowrap">Sustainable - Local - Luxury</span>
                        </div>

                    </div>
                </div>
            </section>

            <section class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div class="aspect-w-1 aspect-h-1">
                        <img src="https://placehold.co/800x800/F3F4F6/9CA3AF?text=Cristina+Ranara" alt="Founder Portrait" class="object-cover rounded-md">
                    </div>
                    <div class="text-left">
                        <blockquote class="text-2xl md:text-3xl font-serif italic mb-4 text-gray-800">
                           "My vision for Tina, born in 2025, was to craft pieces that honor our Filipino roots while speaking a universal language of elegance."
                        </blockquote>
                        <p class="text-lg text-gray-600">- Cristina Ranara, Founder</p>
                    </div>
                </div>
            </section>

            <section class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-serif mb-12 text-gray-800">The Edit</h2>
                <div class="grid md:grid-cols-4 gap-8">
                    <div v-for="i in 4" :key="i" class="text-left">
                        <div class="aspect-w-4 aspect-h-5 mb-4">
                            <img :src="`https://picsum.photos/seed/edit${i}/400/500`" :alt="`Curated Item ${i}`" class="object-cover rounded-md">
                        </div>
                        <h3 class="font-semibold text-gray-800">Curated Piece Name</h3>
                        <p class="text-sm text-gray-600">A short, editorial description about this specific item.</p>
                    </div>
                </div>
            </section>

            <section class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-serif mb-12 text-gray-800">Follow Our Journey</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 md:gap-4">
                     <div v-for="i in 8" :key="i" class="aspect-square">
                        <img :src="`https://picsum.photos/seed/insta${i}/400/400`" :alt="`Instagram Post ${i}`" class="object-cover w-full h-full rounded-md">
                    </div>
                </div>
            </section>
        </div>
    </Layout>
</template>

<style scoped>
.marquee-container {
    width: 100%;
    overflow: hidden;
    user-select: none; 
}

.marquee-track {
    display: flex;
    width: fit-content;
    gap: 0;
    animation: marquee 30s linear infinite;
}

.marquee-group {
    display: flex;
    align-items: center;
    flex-shrink: 0; 
    min-width: 100%; 
    justify-content: space-around;
}

@keyframes marquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
</style>