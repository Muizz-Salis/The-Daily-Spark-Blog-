<template>
  <div class="min-h-screen bg-white">
    <!-- Top Bar -->
    <div class="bg-gradient-to-r from-red-600 to-pink-600 text-white py-2">
      <div class="container mx-auto px-4 flex justify-between items-center text-sm">
        <div class="flex items-center space-x-4">
          <span class="font-semibold">{{ currentDate }}</span>
          <span class="hidden md:inline">|</span>
          <span class="hidden md:inline">Nigeria's #1 Blog</span>
        </div>
        <div class="flex items-center space-x-3">
          <a href="#" class="hover:text-gray-200"><i class="fab fa-facebook"></i></a>
          <a href="#" class="hover:text-gray-200"><i class="fab fa-twitter"></i></a>
          <a href="#" class="hover:text-gray-200"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
    </div>

    <!-- Main Navigation -->
    <header class="sticky top-0 z-50 bg-white shadow-md">
      <div class="container mx-auto px-4">
        <!-- Logo and Search -->
        <div class="flex justify-between items-center py-4 border-b">
          <h1 class="text-3xl md:text-4xl font-black text-red-600">The Daily Spark<span class="text-gray-800">-Blog</span></h1>
          <div class="flex items-center space-x-4">
            <div class="relative hidden md:block">
              <input
                type="text"
                placeholder="Search news..."
                class="pl-10 pr-4 py-2 border-2 border-gray-300 rounded-full focus:outline-none focus:border-red-500 w-64"
              />
              <svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
            <a href="/login" class="bg-red-600 text-white px-6 py-2 rounded-full font-semibold hover:bg-red-700 transition">Login</a>
          </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="py-3 overflow-x-auto">
          <div class="flex space-x-6 text-sm font-semibold text-gray-700">
            <a href="/" class="hover:text-red-600 whitespace-nowrap border-b-2 border-red-600">HOME</a>
            <a href="/news" class="hover:text-red-600 whitespace-nowrap">LOCAL NEWS</a>
            <a href="/external" class="hover:text-red-600 whitespace-nowrap">WORLD NEWS</a>
            <a href="/about" class="hover:text-red-600 whitespace-nowrap">ABOUT</a>
            <a href="/contact" class="hover:text-red-600 whitespace-nowrap">CONTACT</a>
            <a href="/signup" class="hover:text-red-600 whitespace-nowrap">REGISTER</a>
          </div>
        </nav>
      </div>
    </header>

    <!-- Featured/Hero Section -->
    <section class="bg-gradient-to-br from-red-50 to-pink-50 py-12">
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Main Featured Story -->
          <div class="relative group cursor-pointer overflow-hidden rounded-lg shadow-xl" v-if="newsFeed[0]">
            <img 
              :src="newsFeed[0].image_url || 'https://source.unsplash.com/random/800x600/?news'" 
              alt="Featured" 
              class="w-full h-96 object-cover group-hover:scale-105 transition-transform duration-500"
            />
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black via-black/70 to-transparent p-6">
              <span class="bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full">TRENDING</span>
              <h2 class="text-white text-2xl md:text-3xl font-bold mt-3 mb-2 leading-tight">{{ newsFeed[0].title }}</h2>
              <p class="text-gray-200 text-sm">{{ formatDate(newsFeed[0].created_at) }}</p>
            </div>
          </div>

          <!-- Side Stories -->
          <div class="grid grid-cols-1 gap-4">
            <div 
              v-for="news in newsFeed.slice(1, 4)" 
              :key="news.id"
              class="flex bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group cursor-pointer"
            >
              <img 
                :src="news.image_url || 'https://source.unsplash.com/random/300x200/?news'" 
                alt="News" 
                class="w-32 h-32 object-cover group-hover:scale-105 transition-transform duration-300"
              />
              <div class="p-4 flex-1">
                <h3 class="font-bold text-gray-800 mb-2 line-clamp-2 group-hover:text-red-600 transition">{{ news.title }}</h3>
                <p class="text-xs text-gray-500">{{ formatDate(news.created_at) }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Latest News Grid -->
    <section class="py-12 bg-gray-50">
      <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
          <h3 class="text-3xl font-bold text-gray-800 border-l-4 border-red-600 pl-4">Latest Stories</h3>
          <a href="/news" class="text-red-600 font-semibold hover:underline">View All →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div
            v-for="news in newsFeed.slice(0, 9)"
            :key="news.id"
            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-2xl transition-all duration-300 group cursor-pointer"
          >
            <div class="relative overflow-hidden">
              <img 
                :src="news.image_url || 'https://source.unsplash.com/random/400x300/?news'" 
                alt="News" 
                class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500"
              />
              <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded">NEW</span>
            </div>
            <div class="p-5">
              <h4 class="font-bold text-gray-800 text-lg mb-3 line-clamp-2 group-hover:text-red-600 transition">{{ news.title }}</h4>
              <p class="text-sm text-gray-600 mb-4 line-clamp-3">{{ truncateText(news.content, 120) }}</p>
              <div class="flex items-center justify-between text-xs text-gray-500">
                <span>{{ formatDate(news.created_at) }}</span>
                <div class="flex items-center space-x-3">
                  <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z"></path></svg>{{ news.likeCount }}</span>
                  <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path></svg>{{ news.commentCount }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Newsletter Subscription Section -->
    <section class="py-16 bg-gradient-to-r from-red-600 to-pink-600 text-white">
      <div class="container mx-auto px-4 text-center">
        <h3 class="text-3xl font-bold mb-4">Stay Updated with The Daily Spark Blog</h3>
        <p class="mb-8 text-lg">Subscribe to get breaking news and trending stories delivered to your inbox</p>
        <form class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-4 max-w-xl mx-auto">
          <input 
            type="email" 
            placeholder="Enter your email address" 
            class="w-full px-6 py-3 rounded-full text-gray-800 focus:outline-none focus:ring-2 focus:ring-white"
          />
          <button 
            type="submit" 
            class="px-8 py-3 bg-white text-red-600 font-bold rounded-full hover:bg-gray-100 transition whitespace-nowrap"
          >
            Subscribe Now
          </button>
        </form>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-12">
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
          <div>
            <h4 class="text-white text-xl font-bold mb-4">The Daily Spark Blog</h4>
            <p class="text-sm">Nigeria's leading news and entertainment blog delivering real-time updates 24/7.</p>
          </div>
          <div>
            <h5 class="text-white font-semibold mb-4">Quick Links</h5>
            <ul class="space-y-2 text-sm">
              <li><a href="/about" class="hover:text-red-600 transition">About Us</a></li>
              <li><a href="/contact" class="hover:text-red-600 transition">Contact</a></li>
              <li><a href="#" class="hover:text-red-600 transition">Advertise</a></li>
              <li><a href="#" class="hover:text-red-600 transition">Privacy Policy</a></li>
            </ul>
          </div>
          <div>
            <h5 class="text-white font-semibold mb-4">Categories</h5>
            <ul class="space-y-2 text-sm">
              <li><a href="/news" class="hover:text-red-600 transition">Local News</a></li>
              <li><a href="/external" class="hover:text-red-600 transition">World News</a></li>
              <li><a href="#" class="hover:text-red-600 transition">Entertainment</a></li>
              <li><a href="#" class="hover:text-red-600 transition">Sports</a></li>
            </ul>
          </div>
          <div>
            <h5 class="text-white font-semibold mb-4">Follow Us</h5>
            <div class="flex space-x-4">
              <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition">
                <i class="fab fa-facebook-f"></i>
              </a>
              <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition">
                <i class="fab fa-twitter"></i>
              </a>
              <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition">
                <i class="fab fa-instagram"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="border-t border-gray-800 pt-8 text-center text-sm">
          <p>&copy; {{ new Date().getFullYear() }} The Daily Spark Blog. All Rights Reserved. Designed with ❤️ in Nigeria</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

const newsFeed = ref([]);
const currentDate = ref('');

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
};

const truncateText = (text, maxLength) => {
  if (!text) return '';
  return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
};

const fetchNews = async () => {
  try {
    const response = await axios.get('http://localhost:8000/api/news');
    newsFeed.value = response.data.map((news) => ({
      ...news,
      likeCount: news.likeCount || 0,
      commentCount: news.commentCount || 0,
    }));
  } catch (error) {
    console.error('Error fetching news:', error);
  }
};

onMounted(() => {
  fetchNews();
  const today = new Date();
  currentDate.value = today.toLocaleDateString('en-US', { 
    weekday: 'long', 
    year: 'numeric', 
    month: 'long', 
    day: 'numeric' 
  });
});
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
