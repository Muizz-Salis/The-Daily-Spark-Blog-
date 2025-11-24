<template>
  <nav class="sticky top-0 z-50 p-4 flex items-center justify-between shadow-lg transition-all duration-300" style="background-color: #4a5568; color: #ffffff;">
    <div class="text-xl font-bold cursor-pointer hover:opacity-80 transition-opacity" @click="goHome" style="color: #ffffff; letter-spacing: 0.05em;">The Daily Spark Blog</div>
    <div class="flex items-center space-x-4">
      <img 
        :src="authStore.userProfilePicture" 
        alt="User Image" 
        class="w-10 h-10 rounded-full object-cover border-2 shadow-md" 
        style="border-color: #ffffff;"
      />
      <span class="hidden md:block text-sm font-medium" style="color: #ffffff;">{{ authStore.userEmail }}</span>
      <div class="relative">
        <button @click="toggleDropdown" class="focus:outline-none hover:opacity-80 transition-opacity">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="#ffffff">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>
        <transition
          enter-active-class="transition ease-out duration-200"
          enter-from-class="transform opacity-0 scale-95"
          enter-to-class="transform opacity-100 scale-100"
          leave-active-class="transition ease-in duration-75"
          leave-from-class="transform opacity-100 scale-100"
          leave-to-class="transform opacity-0 scale-95"
        >
          <div v-show="dropdownVisible" class="absolute right-0 mt-2 w-48 shadow-xl rounded-lg origin-top-right border-2" style="background-color: #2d3748; border-color: #718096;">
            <ul>
              <li><a href="/dashboard" class="block px-4 py-2 font-medium transition-colors" style="color: #ffffff;" @mouseover="$event.target.style.backgroundColor='#1a202c'; $event.target.style.color='#ffffff'" @mouseleave="$event.target.style.backgroundColor=''; $event.target.style.color='#ffffff'">Profile</a></li>
              <li><a href="/settings" class="block px-4 py-2 font-medium transition-colors" style="color: #ffffff;" @mouseover="$event.target.style.backgroundColor='#1a202c'; $event.target.style.color='#ffffff'" @mouseleave="$event.target.style.backgroundColor=''; $event.target.style.color='#ffffff'">Settings</a></li>
              <li><a href="/contact" class="block px-4 py-2 font-medium transition-colors" style="color: #ffffff;" @mouseover="$event.target.style.backgroundColor='#1a202c'; $event.target.style.color='#ffffff'" @mouseleave="$event.target.style.backgroundColor=''; $event.target.style.color='#ffffff'">Contacts</a></li>
              <li><button @click.prevent="handleLogout" :disabled="isLoggingOut" class="w-full text-left px-4 py-2 font-medium transition-colors rounded-b-lg cursor-pointer flex items-center space-x-2" style="color: #ffffff; background-color: transparent; border: none;" @mouseover="$event.currentTarget.style.backgroundColor='#1a202c'" @mouseleave="$event.currentTarget.style.backgroundColor=''">
                <span v-if="isLoggingOut" class="inline-block animate-spin">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                </span>
                <span>{{ isLoggingOut ? 'Logging out...' : 'Logout' }}</span>
              </button></li>
            </ul>
          </div>
        </transition>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const authStore = useAuthStore();
const dropdownVisible = ref(false);
const isLoggingOut = ref(false);
const router = useRouter();

const toggleDropdown = () => {
  dropdownVisible.value = !dropdownVisible.value;
};

const handleLogout = async () => {
  isLoggingOut.value = true;
  try {
    await authStore.logout();
    dropdownVisible.value = false;
    await router.push('/login');
  } catch (error) {
    console.error('Logout error:', error);
  } finally {
    isLoggingOut.value = false;
  }
};

const goHome = () => {
  router.push('/');
};
</script>

<style scoped>
.cursor-pointer {
  cursor: pointer;
}

.animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>
