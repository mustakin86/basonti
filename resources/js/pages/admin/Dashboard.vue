<script setup>
import { RouterView } from 'vue-router';
import SideBar from '../../components/layout/admin/SideBar.vue';
import Header from '../../components/layout/admin/Header.vue';
import Footer from '../../components/layout/admin/Footer.vue';
</script>

<template>
  <div class="wrapper">
    <SideBar />
    <Header />
    <div class="page-wrapper">
      <div class="page-content">
        <RouterView />
      </div>
    </div>
    <Footer />
  </div>
</template>