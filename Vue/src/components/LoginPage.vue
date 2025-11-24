<template>
  <div class="flex justify-center items-center min-h-screen" style="background-color: #f8f9fa;">
    <!-- Loader -->
    <div v-if="isLoading" class="loader-container">
      <div class="loader" style="color: #a21938;"></div>
      <p class="text-center mt-4" style="color: #a21938; font-weight: 600;">Loading...</p>
    </div>

    <!-- Login Form -->
    <div v-else class="bg-white shadow-2xl rounded-2xl p-10 max-w-md w-full" style="border-top: 5px solid #a21938;">
      <div class="text-center mb-8">
        <h1 class="text-4xl font-bold" style="color: #a21938;">The Daily Spark Blog</h1>
        <p class="text-gray-600 mt-2">Welcome Back</p>
      </div>
      <form @submit.prevent="login" class="space-y-5">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
          <input
            type="email"
            v-model="email"
            placeholder="Enter your email"
            required
            class="mt-1 block w-full px-4 py-3 border-2 border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-offset-0 transition" 
            style="focus-ring-color: #a21938; border-color: #e5e7eb;"
            @focus="$event.target.style.borderColor = '#a21938'"
            @blur="$event.target.style.borderColor = '#e5e7eb'"
          />
        </div>
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
          <input
            type="password"
            v-model="password"
            placeholder="Enter your password"
            required
            class="mt-1 block w-full px-4 py-3 border-2 border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-offset-0 transition"
            style="focus-ring-color: #a21938; border-color: #e5e7eb;"
            @focus="$event.target.style.borderColor = '#a21938'"
            @blur="$event.target.style.borderColor = '#e5e7eb'"
          />
        </div>
        <button
          type="submit"
          class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-lg font-bold text-white transition-all duration-300 hover:shadow-xl transform hover:-translate-y-0.5"
          style="background-color: #a21938;"
          @mouseover="$event.target.style.backgroundColor = '#8a1530'"
          @mouseleave="$event.target.style.backgroundColor = '#a21938'"
        >
          Sign In
        </button>
        <div class="text-center mt-6">
          <a href="/passwordlink" class="text-sm font-medium transition" style="color: #a21938;" @mouseover="$event.target.style.textDecoration = 'underline'" @mouseleave="$event.target.style.textDecoration = 'none'">
            Forgot Password?
          </a>
        </div>
        <div class="border-t border-gray-200 pt-6 mt-6">
          <p class="text-sm text-gray-600 text-center">Don't have an account?</p>
          <router-link to="/signup" class="block text-center text-sm font-bold mt-3 py-2 rounded-lg transition" style="color: #a21938; border: 2px solid #a21938;" @mouseover="$event.target.style.backgroundColor = '#f8f9fa'" @mouseleave="$event.target.style.backgroundColor = 'transparent'">
            Create Account
          </router-link>
        </div>
        <div v-if="error" class="text-sm font-semibold mt-4 p-3 rounded-lg" style="color: #c53030; background-color: #fed7d7;">
          {{ error }}
        </div>
      </form>
    </div>
  </div>
</template>


<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { url, getCsrfToken } from '../data';
import { useRouter } from 'vue-router';

const email = ref('');
const password = ref('');
const error = ref('');
const isLoading = ref(true); 
const router = useRouter();




const checkAuth = async () => {
  try {
    // 🔹 Fetch current user
    const response = await axios.get(`${url}user`, { withCredentials: true });
    
    if (response.data) {
      console.log('User is already authenticated:', response.data);
      router.push('/newspage'); 
    }
  } catch (err) {
    console.log('User is not authenticated');
  } finally {
    isLoading.value = false; 
  }
};

const login = async () => {
  try {
    
    const response = await axios.post(`${url}login`, {
      email: email.value,
      password: password.value,
    });

    console.log('Login response:', response.data);

    if (response.data.status) {
      router.push('/newspage');
    } else {
      error.value = response.data.message || 'Login failed';
    }
  } catch (err) {
    if (err.response && err.response.data) {
      error.value = err.response.data.message || 'Login failed';
    } else {
      error.value = 'An error occurred during login.';
    }
  }
};

// Simulate loading delay
onMounted(() => {
  getCsrfToken();
  checkAuth ();
  setTimeout(() => {
    isLoading.value = false; 
  }, 2000); 
});
</script>

<style scoped>
/* Loader Styles */
.loader-container {
  text-align: center;
}

.loader {
  width: 4px;
  aspect-ratio: 1;
  border-radius: 50%;
  box-shadow: 19px 0 0 7px, 38px 0 0 3px, 57px 0 0 0;
  transform: translateX(-38px);
  animation: l21 0.8s infinite alternate linear;
  margin: 0 auto;
}

@keyframes l21 {
  50% {
    box-shadow: 19px 0 0 3px, 38px 0 0 7px, 57px 0 0 3px;
  }
  100% {
    box-shadow: 19px 0 0 0, 38px 0 0 3px, 57px 0 0 7px;
  }
}

input:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(162, 25, 56, 0.1);
}
</style>
