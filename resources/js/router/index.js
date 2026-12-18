import { createRouter, createWebHistory } from 'vue-router';

import LoginView from '../pages/admin/auth/LoginView.vue';
import RegisterView from '../pages/admin/auth/RegisterView.vue';
import DashboardLayout from '../pages/admin/Dashboard.vue';
import HomeView from '../pages/frontend/home.vue';

const routes = [
  {
    path: '/',
    name: 'home',
    component: HomeView,
  },

  { path: '/admin', redirect: { name: 'login' } },
  {
    path: '/admin/login',
    name: 'login',
    component: LoginView,
    meta: { guestOnly: true },
  },
  {
    path: '/admin/register',
    name: 'register',
    component: RegisterView,
    meta: { guestOnly: true },
  },

  {
    path: '/admin/dashboard',
    component: DashboardLayout,
    meta: { requiresAuth: true },
    children: [
      {
        path: '',
        name: 'dashboard',
        component: () => import('../pages/admin/DashboardHome.vue'),
      },
      {
        path: 'vendors',
        name: 'vendor-list',
        component: () => import('../pages/admin/Vendors/VendorList.vue'),
      },
      {
        path: 'categories',
        name: 'category-list',
        component: () => import('../pages/admin/Categories/CategoryList.vue'),
      },
      {
        path: 'subcategories',
        name: 'sub-categories',
        component: () => import('../pages/admin/Categories/SubCategoryList.vue'),
      },
      {
        path: 'sliders',
        name: 'slider-list',
        component: () => import('../pages/admin/Sliders/SlideList.vue'),
      },
      {
        path: 'products',
        name: 'product-list',
        component: () => import('../pages/admin/Products/ProductList.vue'),
      },
    ],
  },

  {
    path: '/:pathMatch(.*)*',
    name: 'not-found',
    redirect: (to) => {
      console.warn('Unmatched route:', to.fullPath);
      if (to.path.startsWith('/admin')) {
        return localStorage.getItem('auth_token')
          ? { name: 'dashboard' }
          : { name: 'login' };
      }
      return { name: 'home' };
    },
  },
];

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
});

router.beforeEach((to) => {
  const isAuthenticated = Boolean(localStorage.getItem('auth_token'));

  if (to.meta.requiresAuth && !isAuthenticated) {
    return { name: 'login', query: { redirect: to.fullPath } };
  }

  if (to.meta.guestOnly && isAuthenticated) {
    return { name: 'dashboard' };
  }
});

router.onError((err, to) => {
  console.error('Vue Router navigation error:', to?.fullPath, err);
});

export default router;