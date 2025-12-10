<script setup>
import Layout from '@/Layouts/Layout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="About Us - Tina" />
    <Layout>
        <div class="space-y-12 md:space-y-24 pb-24">
            <!-- Page Header -->
            <div class="py-24 bg-gray-50 text-center">
                <div class="container mx-auto px-4">
                    <h1 class="text-4xl md:text-5xl font-serif text-gray-800">Our Story</h1>
                    <p class="text-lg text-gray-600 mt-4 max-w-2xl mx-auto">More than a brand, Tina is a philosophy of mindful design and authentic living, born in the heart of the Philippines.</p>
                </div>
            </div>

            <!-- Origin Story -->
            <section class="container mx-auto px-4 grid md:grid-cols-2 gap-16 items-center">
                <div class="text-left">
                    <h2 class="text-3xl font-serif mb-6 text-gray-800">From San Pedro, With Passion</h2>
                    <div class="space-y-4 text-gray-600 leading-relaxed">
                        <p>
                            In 2025, from her hometown of San Pedro, Laguna, Cristina Ranara founded Tina to redefine local luxury. Her vision was simple: create timeless pieces that blend the effortless comfort required by a tropical climate with the refined elegance of high fashion.
                        </p>
                        <p>
                            What started as a small workshop has grown into a movement celebrating local craftsmanship and sustainable practices. Every collection tells a story of heritage, passion, and the enduring beauty of simplicity.
                        </p>
                    </div>
                </div>
                <div class="aspect-w-4 aspect-h-5">
                    <img src="https://picsum.photos/seed/founder/800/1000" alt="Founder/Workshop" class="object-cover rounded-md">
                </div>
            </section>

            <!-- Values Section -->
            <section class="py-24 bg-gray-50">
                <div class="container mx-auto px-4 text-center">
                    <h2 class="text-3xl font-serif mb-12 text-gray-800">Our Values</h2>
                    <div class="grid md:grid-cols-3 gap-12">
                        <div class="text-center">
                            <div class="flex justify-center items-center mb-4">
                                <i class="fas fa-leaf text-4xl text-green-500"></i>
                            </div>
                            <h3 class="text-xl font-semibold mb-2">Conscious Production</h3>
                            <p class="text-gray-600">We are committed to mindful production, using eco-friendly materials and supporting our local community in San Pedro.</p>
                        </div>
                        <div class="text-center">
                            <div class="flex justify-center items-center mb-4">
                                <i class="fas fa-infinity text-4xl text-indigo-500"></i>
                            </div>
                            <h3 class="text-xl font-semibold mb-2">Timeless Design</h3>
                            <p class="text-gray-600">We create modern heirlooms, not fleeting trends. Our pieces are designed to be cherished for a lifetime.</p>
                        </div>
                        <div class="text-center">
                            <div class="flex justify-center items-center mb-4">
                                <i class="fas fa-gem text-4xl text-yellow-500"></i>
                            </div>
                            <h3 class="text-xl font-semibold mb-2">Quality First</h3>
                            <p class="text-gray-600">From fabric selection to the final stitch, we ensure every detail is perfected by skilled local artisans.</p>
                        </div>
                    </div>
                </div>
            </section>

             <!-- Team Section -->
            <section class="container mx-auto px-4 text-center">
                <h2 class="text-3xl font-serif mb-12 text-gray-800">The Founder</h2>
                 <div class="grid grid-cols-1 md:grid-cols-1 gap-8">
                    <div class="text-center">
                        <div class="aspect-square rounded-full overflow-hidden mx-auto w-40 h-40">
                            <img src="https://placehold.co/400x400/F3F4F6/9CA3AF?text=CR" alt="Cristina Ranara" class="object-cover w-full h-full">
                        </div>
                        <h3 class="font-semibold text-gray-800 mt-4">Cristina Ranara</h3>
                        <p class="text-sm text-gray-600">Founder & Creative Director</p>
                    </div>
                </div>
            </section>
        </div>
    </Layout>
</template>