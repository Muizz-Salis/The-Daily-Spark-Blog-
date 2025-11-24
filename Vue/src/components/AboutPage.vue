<template>
  <div class="min-h-screen" style="background-color: #f8f9fa;">
    <!-- Hero Section -->
    <section class="relative bg-cover bg-center py-24 flex items-center justify-center" style="background-image: url('https://source.unsplash.com/random/1600x900/?news,technology'); background-color: #a21938;">
      <div class="absolute inset-0" style="background-color: #a21938; opacity: 0.85;"></div>
      <div class="container mx-auto text-center text-white relative z-10 px-4 sm:px-6 lg:px-8">
        <h1 class="text-5xl font-extrabold leading-tight mb-4" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">About The Daily Spark Blog</h1>
        <p class="text-xl" style="color: #f5f5f5;">
          Redefining how news is consumed and shared.
        </p>
      </div>
    </section>

    <!-- Main Content -->
    <div class="container mx-auto py-16 px-6">
      <!-- Mission Section -->
      <section class="mb-16 text-center">
        <h2 class="text-4xl font-bold mb-6" style="color: #a21938;">Our Mission</h2>
        <p class="text-lg text-gray-600 max-w-3xl mx-auto leading-relaxed">
          At <strong style="color: #a21938;">The Daily Spark Blog</strong>, we are dedicated to creating a revolutionary news platform that outshines the competition. We prioritize accuracy, user experience, and innovation to set a new standard in the industry. Our goal is to provide a seamless and engaging experience for our readers, keeping them informed and connected.
        </p>
      </section>

      <!-- Details Section -->
      <section class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <!-- Owner Info -->
        <div class="bg-white p-8 rounded-lg shadow-lg border-t-4 transition-all duration-300 hover:shadow-xl" style="border-color: #a21938;">
          <h3 class="text-2xl font-semibold mb-4" style="color: #a21938;">Owned by</h3>
          <p class="text-lg text-gray-700 font-medium">Salis Muizz</p>
        </div>

        <!-- Head Office Info -->
        <div class="bg-white p-8 rounded-lg shadow-lg border-t-4 transition-all duration-300 hover:shadow-xl" style="border-color: #a21938;">
          <h3 class="text-2xl font-semibold mb-4" style="color: #a21938;">Head Office</h3>
          <p class="text-lg text-gray-700">
            Takie square Ogbomoso, Oyo state
          </p>
        </div>
      </section>

      <!-- Call to Action -->
      <section class="text-center mt-16">
        <h2 class="text-3xl font-bold mb-4" style="color: #a21938;">Join Us on Our Journey</h2>
        <p class="text-lg text-gray-600 mb-8">
          We are always looking for passionate individuals to join our team and help us grow.
        </p>
        <a href="/contact" class="text-white font-semibold py-3 px-8 rounded-lg shadow-lg transform transition-all hover:-translate-y-1 hover:shadow-xl" style="background-color: #a21938; display: inline-block;" @mouseover="$event.target.style.backgroundColor='#8a1530'" @mouseleave="$event.target.style.backgroundColor='#a21938'">
          Contact Us
        </a>
      </section>
    </div>
  </div>
</template>

<script setup>
// No script logic needed for this static page.
</script>

<style scoped>
/* Scoped styles can be added here if needed */
</style>

