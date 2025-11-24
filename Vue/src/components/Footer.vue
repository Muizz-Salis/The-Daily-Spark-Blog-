<template>
  <footer style="background-color: #a21938;" class="text-white pt-16 pb-8">
    <div class="container mx-auto px-4">
      <!-- Main Footer Content -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
        <!-- About Section -->
        <div>
          <h3 class="text-2xl font-bold mb-4">The Daily Spark Blog</h3>
          <p class="text-white/90 leading-relaxed text-sm">
            Your ultimate source for breaking news, in-depth analysis, and compelling stories from around the globe.
          </p>
          <div class="flex space-x-4 mt-6">
            <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
              </svg>
            </a>
            <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M23.953 4.57a10 10 0 002.856-3.915a9.964 9.964 0 01-2.866.853c1.007-.6 1.785-1.558 2.147-2.693-.942.558-1.988.968-3.1 1.189-.89-.949-2.157-1.542-3.561-1.542-2.697 0-4.885 2.188-4.885 4.885 0 .384.045.757.134 1.116-4.064-.203-7.67-2.15-10.083-5.112-.422.725-.666 1.559-.666 2.457 0 1.694.863 3.187 2.169 4.065-.803-.026-1.56-.246-2.22-.616v.061c0 2.366 1.684 4.342 3.916 4.787-.41.111-.844.171-1.288.171-.315 0-.623-.03-.924-.086.624 1.975 2.444 3.411 4.604 3.449-1.671 1.311-3.774 2.091-6.061 2.091-.394 0-.779-.023-1.159-.067 2.189 1.394 4.768 2.209 7.557 2.209 9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63.961-.695 1.796-1.562 2.457-2.549z"/>
              </svg>
            </a>
            <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.475-2.236-1.986-2.236-1.081 0-1.722.722-2.004 1.418-.103.249-.129.597-.129.946v5.441h-3.554s.047-8.842 0-9.769h3.554v1.381c.43-.665 1.199-1.61 2.920-1.61 2.135 0 3.753 1.395 3.753 4.402v5.596zM5.337 8.855c-1.144 0-1.915-.759-1.915-1.71 0-.951.77-1.71 1.915-1.71 1.144 0 1.915.759 1.915 1.71 0 .951-.771 1.71-1.915 1.71zm1.589 11.597H3.747V9.767h3.178v10.685zM22.224 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.224 0z"/>
              </svg>
            </a>
            <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm.005 22.885a10.88 10.88 0 01-5.45-1.481l.385-.128 5.065-5.065a1.772 1.772 0 002.507 0l5.065 5.065.385.128a10.88 10.88 0 01-5.957 1.481zm8.778-4.036l-5.065-5.065a1.772 1.772 0 000-2.507l5.065-5.065.128-.385a10.88 10.88 0 011.481 5.45 10.88 10.88 0 01-1.609 7.572zm-17.563 0a10.88 10.88 0 01-1.609-7.572 10.88 10.88 0 011.481-5.45l.128.385 5.065 5.065a1.772 1.772 0 000 2.507l-5.065 5.065-.128.385zm11.046-11.046L12 9.859l-2.196-2.196a1.772 1.772 0 00-2.507 2.507L9.493 12l-2.196 2.196a1.772 1.772 0 002.507 2.507L12 14.507l2.196 2.196a1.772 1.772 0 002.507-2.507L14.507 12l2.196-2.196a1.772 1.772 0 00-2.507-2.507z"/>
              </svg>
            </a>
          </div>
        </div>

        <!-- Quick Links -->
        <div>
          <h4 class="text-lg font-bold mb-6">Quick Links</h4>
          <ul class="space-y-3">
            <li><router-link to="/" class="text-white/80 hover:text-white transition">Home</router-link></li>
            <li><router-link to="/news" class="text-white/80 hover:text-white transition">Local News</router-link></li>
            <li><router-link to="/external" class="text-white/80 hover:text-white transition">World News</router-link></li>
            <li><router-link to="/about" class="text-white/80 hover:text-white transition">About Us</router-link></li>
            <li><router-link to="/contact" class="text-white/80 hover:text-white transition">Contact</router-link></li>
          </ul>
        </div>

        <!-- Categories -->
        <div>
          <h4 class="text-lg font-bold mb-6">Categories</h4>
          <ul class="space-y-3">
            <li><a href="#" class="text-white/80 hover:text-white transition">Technology</a></li>
            <li><a href="#" class="text-white/80 hover:text-white transition">Business</a></li>
            <li><a href="#" class="text-white/80 hover:text-white transition">Entertainment</a></li>
            <li><a href="#" class="text-white/80 hover:text-white transition">Sports</a></li>
            <li><a href="#" class="text-white/80 hover:text-white transition">Health</a></li>
          </ul>
        </div>

        <!-- Newsletter -->
        <div>
          <h4 class="text-lg font-bold mb-6">Newsletter</h4>
          <p class="text-white/80 text-sm mb-4">Subscribe to get the latest news delivered to your inbox.</p>
          <form @submit.prevent="subscribeNewsletter" class="space-y-3">
            <input
              v-model="emailInput"
              type="email"
              placeholder="Your email"
              class="w-full px-4 py-2 rounded text-gray-800 focus:outline-none focus:ring-2 focus:ring-white"
              required
            />
            <button
              type="submit"
              class="w-full bg-white font-bold py-2 rounded hover:bg-white/90 transition"
              style="color: #a21938;"
            >
              Subscribe
            </button>
          </form>
        </div>
      </div>

      <!-- Divider -->
      <div class="border-t border-white/20 my-8"></div>

      <!-- Bottom Footer -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
        <!-- Copyright -->
        <div class="text-white/80 text-sm text-center md:text-left">
          <p>&copy; {{ currentYear }} The Daily Spark Blog. All Rights Reserved.</p>
        </div>

        <!-- Links -->
        <div class="flex justify-center space-x-6 text-sm">
          <a href="#" class="text-white/80 hover:text-white transition">Privacy Policy</a>
          <a href="#" class="text-white/80 hover:text-white transition">Terms of Service</a>
          <a href="#" class="text-white/80 hover:text-white transition">Sitemap</a>
        </div>

        <!-- Designed By -->
        <div class="text-white/80 text-sm text-center md:text-right">
          
        </div>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { ref } from 'vue';
import { RouterLink } from 'vue-router';

const emailInput = ref('');
const currentYear = new Date().getFullYear();

const subscribeNewsletter = () => {
  if (emailInput.value) {
    alert(`Thank you for subscribing with ${emailInput.value}!`);
    emailInput.value = '';
  }
};
</script>

<style scoped>
a {
  transition: color 0.3s ease;
}

input::placeholder {
  color: rgba(107, 114, 128, 0.7);
}
</style>
