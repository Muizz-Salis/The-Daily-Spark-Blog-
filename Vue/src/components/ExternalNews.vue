<template>
  <div class="min-h-screen bg-gradient-to-b from-gray-50 to-gray-100">
    <!-- Page Header -->
    <div class="relative overflow-hidden">
      <!-- Animated background with custom color -->
      <div class="absolute inset-0" style="background: linear-gradient(to bottom right, #8d0f2b, #a01434, #6b0b21);">
        <div class="absolute inset-0 opacity-20">
          <div class="absolute top-0 -left-4 w-72 h-72 bg-white rounded-full mix-blend-overlay filter blur-xl animate-blob"></div>
          <div class="absolute top-0 -right-4 w-72 h-72 bg-white rounded-full mix-blend-overlay filter blur-xl animate-blob animation-delay-2000"></div>
          <div class="absolute -bottom-8 left-20 w-72 h-72 bg-white rounded-full mix-blend-overlay filter blur-xl animate-blob animation-delay-4000"></div>
        </div>
      </div>
      
      <div class="container mx-auto px-4 py-16 md:py-20 relative z-10">
        <div class="max-w-4xl">
          <div class="inline-flex items-center space-x-3 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full mb-6">
            <span class="relative flex h-3 w-3">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
              <span class="relative inline-flex rounded-full h-3 w-3 bg-white"></span>
            </span>
            <span class="text-white font-semibold text-sm uppercase tracking-wider">Live Updates</span>
          </div>
          <h1 class="text-5xl md:text-7xl font-black text-white mb-4 leading-tight">
            <span class="inline-block animate-fade-in">WORLD</span>
            <span class="inline-block animate-fade-in-delay text-white/90"> NEWS</span>
          </h1>
          <p class="text-white/90 text-lg md:text-xl font-light leading-relaxed max-w-2xl mb-16">
            Breaking news and exclusive updates from around the globe • Real-time coverage
          </p>
          <div class="flex items-center space-x-6 text-white/80 text-sm relative z-20 pb-20">
            <div class="flex items-center space-x-2">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
              </svg>
              <span>Updated hourly</span>
            </div>
            <div class="flex items-center space-x-2">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM4.332 8.027a6.012 6.012 0 011.912-2.706C6.512 5.73 6.974 6 7.5 6A1.5 1.5 0 019 7.5V8a2 2 0 004 0 2 2 0 011.523-1.943A5.977 5.977 0 0116 10c0 .34-.028.675-.083 1H15a2 2 0 00-2 2v2.197A5.973 5.973 0 0110 16v-2a2 2 0 00-2-2 2 2 0 01-2-2 2 2 0 00-1.668-1.973z" clip-rule="evenodd"></path>
              </svg>
              <span>Global coverage</span>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Decorative bottom wave -->
      <div class="absolute bottom-0 left-0 right-0 -mb-1">
        <svg viewBox="0 0 1440 200" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto" preserveAspectRatio="none" style="display: block;">
          <path d="M0 100L60 110C120 120 240 140 360 145C480 150 600 140 720 135C840 130 960 130 1080 135C1200 140 1320 150 1380 155L1440 160V200H1380C1320 200 1200 200 1080 200C960 200 840 200 720 200C600 200 480 200 360 200C240 200 120 200 60 200H0V100Z" fill="#f9fafb"/>
        </svg>
      </div>
    </div>
    
    <!-- Loader -->
    <div v-if="loading" class="flex flex-col justify-center items-center h-64">
      <div class="loader border-t-4 rounded-full w-16 h-16 animate-spin" style="border-top-color: #8d0f2b;"></div>
      <p class="text-gray-600 mt-4 font-medium">Loading latest news...</p>
    </div>

    <!-- News Feed -->
    <div v-else class="container mx-auto px-4 py-12">
      <!-- Featured News (First Article) -->
      <div v-if="sortedExternalNewsArticles[0]" class="mb-16">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100 hover:shadow-3xl transition-all duration-500 group">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
            <div class="relative h-96 lg:h-auto overflow-hidden">
              <img
                v-if="sortedExternalNewsArticles[0].url_to_image"
                :src="sortedExternalNewsArticles[0].url_to_image"
                alt="Featured News"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
              />
              <div v-else class="w-full h-full flex items-center justify-center" style="background: linear-gradient(to bottom right, #8d0f2b, #a01434);">
                <svg class="w-24 h-24 text-white/40" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                </svg>
              </div>
              <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
              <span class="absolute top-6 left-6 text-white text-sm font-bold px-5 py-2.5 rounded-full shadow-lg backdrop-blur-sm flex items-center space-x-2" style="background: linear-gradient(to right, #8d0f2b, #a01434);">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                </span>
                <span>BREAKING NEWS</span>
              </span>
            </div>
            <div class="p-10 flex flex-col justify-center bg-gradient-to-br from-white to-gray-50">
              <div class="inline-flex items-center space-x-2 mb-4">
                <div class="h-1 w-12 rounded-full" style="background: linear-gradient(to right, #8d0f2b, #a01434);"></div>
                <span class="font-bold text-sm uppercase tracking-wider" style="color: #8d0f2b;">Featured Story</span>
              </div>
              <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-5 leading-tight transition-colors duration-300 group-hover-title">
                {{ sortedExternalNewsArticles[0].title }}
              </h2>
              <p class="text-gray-700 text-lg mb-8 leading-relaxed">
                {{ truncateText(sortedExternalNewsArticles[0].description, 200) }}
              </p>
              <div class="flex items-center space-x-6 text-sm text-gray-600 mb-8 pb-6 border-b border-gray-200">
                <span v-if="sortedExternalNewsArticles[0].source_name" class="flex items-center font-medium">
                  <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20" style="color: #8d0f2b;">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                  </svg>
                  {{ sortedExternalNewsArticles[0].source_name }}
                </span>
                <span class="flex items-center">
                  <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20" style="color: #8d0f2b;">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                  </svg>
                  {{ formatDate(sortedExternalNewsArticles[0].published_at) }}
                </span>
              </div>
              <a
                :href="sortedExternalNewsArticles[0].url"
                target="_blank"
                class="text-white px-8 py-4 rounded-full font-semibold hover:shadow-xl hover:scale-105 transition-all duration-300 self-start inline-flex items-center space-x-3 group/btn"
                style="background: linear-gradient(to right, #8d0f2b, #a01434);"
              >
                <span>Read Full Story</span>
                <svg class="w-5 h-5 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- News Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div
          v-for="article in sortedExternalNewsArticles.slice(1)"
          :key="article.id"
          class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 group border border-gray-100 card-hover"
        >
          <div class="relative overflow-hidden h-56">
            <img
              v-if="article.url_to_image"
              :src="article.url_to_image"
              alt="News Image"
              class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
            />
            <div v-else class="w-full h-full flex items-center justify-center" style="background: linear-gradient(to bottom right, rgba(141, 15, 43, 0.1), rgba(160, 20, 52, 0.2));">
              <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 20 20" style="color: rgba(141, 15, 43, 0.4);">              
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          </div>
          <div class="p-6">
            <div v-if="article.source_name" class="inline-flex items-center px-3 py-1 rounded-full mb-3" style="background: linear-gradient(to right, rgba(141, 15, 43, 0.1), rgba(160, 20, 52, 0.1));">
              <span class="text-xs font-bold uppercase tracking-wide" style="color: #8d0f2b;">{{ article.source_name }}</span>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 transition-colors duration-300 card-title">
              {{ article.title }}
            </h3>
            <p class="text-gray-600 text-sm mb-4 line-clamp-3 leading-relaxed">
              {{ article.description || 'No description available.' }}
            </p>
            <div class="flex items-center justify-between text-xs text-gray-500 pt-4 border-t border-gray-100">
              <span class="flex items-center font-medium">
                <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20" style="color: #8d0f2b;">
                  <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                </svg>
                {{ formatDate(article.published_at) }}
              </span>
              <a
                :href="article.url"
                target="_blank"
                class="font-bold inline-flex items-center group/link transition-colors read-more-link"
                style="color: #8d0f2b;"
              >
                <span>Read More</span>
                <svg class="w-4 h-4 ml-1 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

const externalNewsArticles = ref([]);
const loading = ref(true);

const truncateText = (text, maxLength) => {
  if (!text) return '';
  return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
};

const formatDate = (dateString) => {
  if (!dateString) return 'Unknown date';
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
};

// Fetch external news from the API (which also saves and returns all news)
const fetchExternalNews = async () => {
  try {
    const response = await axios.get('http://localhost:8000/api/fetch-external-news');
    externalNewsArticles.value = response.data;
  } catch (err) {
    console.error('Error fetching external news:', err);
  } finally {
    loading.value = false;
  }
};

onMounted(fetchExternalNews);

// Computed property: sort articles by published date (newest first)
const sortedExternalNewsArticles = computed(() => {
  return externalNewsArticles.value.slice().sort((a, b) => {
    return new Date(b.published_at) - new Date(a.published_at);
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

.loader {
  border-radius: 50%;
}

/* Hover effects for card titles */
.group:hover .card-title {
  color: #8d0f2b;
}

.group:hover .group-hover-title {
  color: #8d0f2b;
}

/* Hover effect for card border */
.card-hover:hover {
  border-color: rgba(141, 15, 43, 0.2);
}

/* Hover effect for read more link */
.read-more-link:hover {
  color: #a01434;
}

/* Animation keyframes */
@keyframes blob {
  0%, 100% {
    transform: translate(0px, 0px) scale(1);
  }
  33% {
    transform: translate(30px, -50px) scale(1.1);
  }
  66% {
    transform: translate(-20px, 20px) scale(0.9);
  }
}

.animate-blob {
  animation: blob 7s infinite;
}

.animation-delay-2000 {
  animation-delay: 2s;
}

.animation-delay-4000 {
  animation-delay: 4s;
}

@keyframes fade-in {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in {
  animation: fade-in 0.6s ease-out;
}

.animate-fade-in-delay {
  animation: fade-in 0.6s ease-out 0.2s both;
}
</style>
