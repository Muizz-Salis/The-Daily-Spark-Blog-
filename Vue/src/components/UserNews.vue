<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-red-600 to-pink-600 py-8">
      <div class="container mx-auto px-4">
        <h1 class="text-4xl md:text-5xl font-black text-white">LOCAL NEWS</h1>
        <p class="text-white/90 mt-2">Stay informed with the latest updates from Nigeria</p>
      </div>
    </div>
    
    <!-- Loader -->
    <div v-if="loading" class="flex justify-center items-center h-64">
      <div class="loader border-t-4 border-red-600 rounded-full w-16 h-16 animate-spin"></div>
    </div>

    <!-- News Feed -->
    <div v-else class="container mx-auto px-4 py-8">
      <!-- Featured News (First Article) -->
      <div v-if="newsFeed[0]" class="mb-12">
        <div class="bg-white rounded-xl shadow-xl overflow-hidden">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
            <div v-if="newsFeed[0].image_url" class="relative h-96 lg:h-auto">
              <img
                :src="newsFeed[0].image_url"
                alt="Featured News"
                class="w-full h-full object-cover"
              />
              <span class="absolute top-4 left-4 bg-red-600 text-white text-sm font-bold px-4 py-2 rounded-full">FEATURED</span>
            </div>
            <div class="p-8 flex flex-col justify-center">
              <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 leading-tight">
                {{ newsFeed[0].title }}
              </h2>
              <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                {{ truncateText(newsFeed[0].content, 200) }}
              </p>
              <div class="flex items-center space-x-6 text-sm text-gray-500 mb-6">
                <span class="flex items-center">
                  <svg class="w-5 h-5 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z"></path>
                  </svg>
                  {{ newsFeed[0].likeCount }} Likes
                </span>
                <span class="flex items-center">
                  <svg class="w-5 h-5 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path>
                  </svg>
                  {{ newsFeed[0].commentCount }} Comments
                </span>
              </div>
              <button
                @click="toggleFullDetails(newsFeed[0])"
                class="bg-red-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-red-700 transition self-start"
              >
                Read Full Story →
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- News Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="(news, index) in newsFeed.slice(1)"
          :key="news.id"
          class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl transition-all duration-300 group"
        >
          <!-- Collapsed/Summary View -->
          <div v-if="!news.showFullDetails">
            <div class="relative overflow-hidden h-56 cursor-pointer" @click="toggleFullDetails(news)">
              <img
                v-if="news.image_url"
                :src="news.image_url"
                alt="News Image"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
              />
              <div v-else class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                </svg>
              </div>
            </div>
            <div class="p-6">
              <h3 
                class="text-xl font-bold text-gray-800 mb-3 line-clamp-2 cursor-pointer group-hover:text-red-600 transition"
                @click="toggleFullDetails(news)"
              >
                {{ news.title }}
              </h3>
              <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                {{ truncateText(news.content, 120) }}
              </p>
              <div class="flex items-center justify-between text-xs text-gray-500 pt-4 border-t">
                <div class="flex items-center space-x-4">
                  <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z"></path></svg>
                    {{ news.likeCount }}
                  </span>
                  <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path></svg>
                    {{ news.commentCount }}
                  </span>
                </div>
                <button
                  @click="toggleFullDetails(news)"
                  class="text-red-600 font-semibold hover:underline"
                >
                  Read More →
                </button>
              </div>
            </div>
          </div>

          <!-- Expanded/Full Details View -->
          <div v-else class="bg-white rounded-xl shadow-2xl overflow-hidden">
            <!-- Full Article Header -->
            <div class="relative h-96 overflow-hidden">
              <img
                v-if="news.image_url"
                :src="news.image_url"
                alt="News Image"
                class="w-full h-full object-cover"
              />
              <div v-else class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300"></div>
              <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
              <div class="absolute bottom-0 left-0 right-0 p-8">
                <h2 class="text-white text-3xl md:text-4xl font-bold leading-tight">
                  {{ news.title }}
                </h2>
              </div>
            </div>

            <!-- Article Content -->
            <div class="p-8">
              <div class="prose prose-lg max-w-none mb-8">
                <p class="text-gray-700 text-lg leading-relaxed">
                  {{ news.content }}
                </p>
              </div>

              <!-- Interaction Buttons -->
              <div class="flex flex-wrap gap-4 mb-8 pb-8 border-b">
                <button
                  @click.stop="toggleLike(news.id)"
                  :class="news.user_liked ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-700'"
                  class="flex items-center space-x-2 px-6 py-3 rounded-full font-semibold hover:shadow-lg transition-all"
                >
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z"></path>
                  </svg>
                  <span>{{ news.user_liked ? "Liked" : "Like" }} ({{ news.likeCount }})</span>
                </button>
                <button
                  @click="toggleComments(news.id)"
                  class="flex items-center space-x-2 bg-gray-100 text-gray-700 px-6 py-3 rounded-full font-semibold hover:bg-gray-200 transition"
                >
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path>
                  </svg>
                  <span>{{ news.showComments ? "Hide Comments" : "Show Comments" }} ({{ news.commentCount }})</span>
                </button>
              </div>

              <!-- Comments Section -->
              <div v-if="news.showComments" class="space-y-6">
                <h3 class="text-2xl font-bold text-gray-800">Comments</h3>
                
                <!-- Comments List -->
                <div class="space-y-4 max-h-96 overflow-y-auto">
                  <div
                    v-for="comment in news.comments"
                    :key="comment.id"
                    class="bg-gray-50 rounded-lg p-4"
                  >
                    <div class="flex items-start space-x-3">
                      <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white font-bold">
                        {{ comment.user_name ? comment.user_name[0].toUpperCase() : 'U' }}
                      </div>
                      <div class="flex-1">
                        <p class="font-semibold text-gray-800">{{ comment.user_name }}</p>
                        <p class="text-gray-600 mt-1">{{ comment.comment }}</p>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Add Comment Form -->
                <div class="flex gap-3">
                  <input
                    v-model="commentText"
                    placeholder="Write a comment..."
                    class="flex-1 border-2 border-gray-300 rounded-full py-3 px-6 focus:outline-none focus:border-red-600 transition"
                  />
                  <button
                    @click="addComment(news.id)"
                    class="bg-red-600 text-white px-8 py-3 rounded-full font-semibold hover:bg-red-700 transition whitespace-nowrap"
                  >
                    Post
                  </button>
                </div>
              </div>

              <!-- Back Button -->
              <button
                @click="toggleFullDetails(news)"
                class="mt-8 text-red-600 font-semibold hover:underline flex items-center space-x-2"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to News Feed</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";

const newsFeed = ref([]);
const commentText = ref("");
const loading = ref(true);
const userId = ref(1);

const truncateText = (text, maxLength) => {
  if (!text) return '';
  return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
};

const fetchNews = async () => {
  try {
    const response = await axios.get("http://localhost:8000/api/news");
    newsFeed.value = response.data.map((news) => ({
      ...news,
      user_liked:
        Array.isArray(news.likes) &&
        news.likes.some((like) => like.user_id === userId.value),
      showComments: false,
      showFullDetails: false,
      comments: [],
    }));
  } catch (error) {
    console.error("Error fetching news:", error);
  } finally {
    loading.value = false; 
  }
};

const toggleLike = async (newsId) => {
  try {
    const response = await axios.post(
      `http://localhost:8000/api/news/${newsId}/like`
    );
    newsFeed.value = newsFeed.value.map((news) => {
      if (news.id === newsId) {
        news.user_liked = response.data.liked;
        news.likeCount = response.data.likeCount;
      }
      return news;
    });
  } catch (error) {
    console.error(
      "Error toggling like:",
      error.response?.data?.message || error.message
    );
  }
};

const toggleComments = (newsId) => {
  const newsItem = newsFeed.value.find((news) => news.id === newsId);
  newsItem.showComments = !newsItem.showComments;
  if (newsItem.showComments && !newsItem.comments.length) {
    fetchComments(newsId, newsItem);
  }
};

const fetchComments = async (newsId, newsItem) => {
  try {
    const response = await axios.get(
      `http://localhost:8000/api/news/${newsId}/comment`
    );
    newsItem.comments = response.data.map((comment) => ({
      ...comment,
      user_name: comment.user_name,
    }));
  } catch (error) {
    console.error("Error fetching comments:", error);
  }
};

const addComment = async (newsId) => {
  if (!commentText.value.trim()) return;

  try {
    const response = await axios.post(
      `http://localhost:8000/api/news/${newsId}/comment`,
      {
        comment: commentText.value,
      }
    );

    commentText.value = "";
    const newComment = response.data.comment;
    const newsItem = newsFeed.value.find((news) => news.id === newsId);
    if (newsItem) {
      newsItem.comments.push(newComment);
      newsItem.commentCount++;
    }
  } catch (error) {
    console.error(
      "Error adding comment:",
      error.response?.data?.message || error.message
    );
  }
};

const toggleFullDetails = (news) => {
  news.showFullDetails = !news.showFullDetails;
};

onMounted(() => {
  fetchNews();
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
</style>
