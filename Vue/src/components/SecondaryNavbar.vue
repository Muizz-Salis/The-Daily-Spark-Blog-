<template>
  <nav class="shadow-md border-b-2" style="background-color: #718096; border-color: #4a5568;">
    <ul class="container mx-auto flex justify-center items-center space-x-12 py-4">
      <li>
        <router-link 
          to="/news" 
          class="text-lg font-bold tracking-wide transition-all duration-300 px-4 py-2 rounded-lg"
          style="color: #ffffff;"
          active-class="active-link"
        >
          Local News
        </router-link>
      </li>
      <li>
        <router-link 
          to="/external" 
          class="text-lg font-bold tracking-wide transition-all duration-300 px-4 py-2 rounded-lg"
          style="color: #ffffff;"
          active-class="active-link"
        >
          World News
        </router-link>
      </li>
      <li>
        <router-link 
          to="/about" 
          class="text-lg font-bold tracking-wide transition-all duration-300 px-4 py-2 rounded-lg"
          style="color: #ffffff;"
          active-class="active-link"
        >
          About
        </router-link>
      </li>
    </ul>
  </nav>
</template>

<script setup>
</script>

<style scoped>
.active-link {
  background-color: #2d3748;
  color: #ffffff !important;
  box-shadow: 0 2px 8px rgba(45, 55, 72, 0.5);
}

a:hover {
  background-color: #2d3748;
  color: #ffffff !important;
  transform: translateY(-1px);
  box-shadow: 0 2px 8px rgba(45, 55, 72, 0.5);
}
</style>
