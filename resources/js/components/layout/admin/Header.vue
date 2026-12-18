<template>
	<header ref="headerRef">
		<div class="topbar d-flex align-items-center">
			<nav class="navbar navbar-expand">
				<div class="mobile-toggle-menu" @click="toggleMobileMenu">
					<i class='bx bx-menu'></i>
				</div>
				<div class="search-bar flex-grow-1" :class="{ 'full-search-bar': mobileSearchOpen }">
					<div class="position-relative search-bar-box">
						<input type="text" class="form-control search-control" placeholder="Type to search...">
						<span class="position-absolute top-50 search-show translate-middle-y"><i class='bx bx-search'></i></span>
						<span class="position-absolute top-50 search-close translate-middle-y" @click="mobileSearchOpen = false"><i class='bx bx-x'></i></span>
					</div>
				</div>
				<div class="top-menu ms-auto">
					<ul class="navbar-nav align-items-center">
						<li class="nav-item mobile-search-icon">
							<a class="nav-link" href="javascript:;" @click="mobileSearchOpen = true"><i class='bx bx-search'></i></a>
						</li>

						<!-- 1. Apps Dropdown -->
						<li class="nav-item dropdown dropdown-large">
							<a class="nav-link dropdown-toggle dropdown-toggle-nocaret"
							   :class="{ show: activeDropdown === 'apps' }"
							   href="javascript:;"
							   @click.stop="toggleDropdown('apps')">
								<i class='bx bx-category'></i>
							</a>
							<div class="dropdown-menu dropdown-menu-end" :class="{ show: activeDropdown === 'apps' }" data-bs-popper="static">
								<div class="row row-cols-3 g-3 p-3">
									<div class="col text-center">
										<div class="app-box mx-auto bg-gradient-cosmic text-white"><i class='bx bx-group'></i></div>
										<div class="app-title">Teams</div>
									</div>
									<div class="col text-center">
										<div class="app-box mx-auto bg-gradient-burning text-white"><i class='bx bx-atom'></i></div>
										<div class="app-title">Projects</div>
									</div>
									<div class="col text-center">
										<div class="app-box mx-auto bg-gradient-lush text-white"><i class='bx bx-shield'></i></div>
										<div class="app-title">Tasks</div>
									</div>
									<div class="col text-center">
										<div class="app-box mx-auto bg-gradient-kyoto text-dark"><i class='bx bx-notification'></i></div>
										<div class="app-title">Feeds</div>
									</div>
									<div class="col text-center">
										<div class="app-box mx-auto bg-gradient-blues text-dark"><i class='bx bx-file'></i></div>
										<div class="app-title">Files</div>
									</div>
									<div class="col text-center">
										<div class="app-box mx-auto bg-gradient-moonlit text-white"><i class='bx bx-filter-alt'></i></div>
										<div class="app-title">Alerts</div>
									</div>
								</div>
							</div>
						</li>

						<!-- 2. Notifications Dropdown -->
						<li class="nav-item dropdown dropdown-large">
							<a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative"
							   :class="{ show: activeDropdown === 'notifications' }"
							   href="javascript:;"
							   @click.stop="toggleDropdown('notifications')">
								<span class="alert-count">7</span>
								<i class='bx bx-bell'></i>
							</a>
							<div class="dropdown-menu dropdown-menu-end" :class="{ show: activeDropdown === 'notifications' }" data-bs-popper="static">
								<a href="javascript:;">
									<div class="msg-header">
										<p class="msg-header-title">Notifications</p>
										<p class="msg-header-clear ms-auto">Marks all as read</p>
									</div>
								</a>
								<div class="header-notifications-list">
									<a class="dropdown-item" href="javascript:;">
										<div class="d-flex align-items-center">
											<div class="notify bg-light-primary text-primary"><i class="bx bx-group"></i></div>
											<div class="flex-grow-1">
												<h6 class="msg-name">New Customers<span class="msg-time float-end">14 Sec ago</span></h6>
												<p class="msg-info">5 new user registered</p>
											</div>
										</div>
									</a>
									<a class="dropdown-item" href="javascript:;">
										<div class="d-flex align-items-center">
											<div class="notify bg-light-danger text-danger"><i class="bx bx-cart-alt"></i></div>
											<div class="flex-grow-1">
												<h6 class="msg-name">New Orders <span class="msg-time float-end">2 min ago</span></h6>
												<p class="msg-info">You have recived new orders</p>
											</div>
										</div>
									</a>
								</div>
								<a href="javascript:;">
									<div class="text-center msg-footer">View All Notifications</div>
								</a>
							</div>
						</li>

						<!-- 3. Messages Dropdown -->
						<li class="nav-item dropdown dropdown-large">
							<a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative"
							   :class="{ show: activeDropdown === 'messages' }"
							   href="javascript:;"
							   @click.stop="toggleDropdown('messages')">
								<span class="alert-count">8</span>
								<i class='bx bx-comment'></i>
							</a>
							<div class="dropdown-menu dropdown-menu-end" :class="{ show: activeDropdown === 'messages' }" data-bs-popper="static">
								<a href="javascript:;">
									<div class="msg-header">
										<p class="msg-header-title">Messages</p>
										<p class="msg-header-clear ms-auto">Marks all as read</p>
									</div>
								</a>
								<div class="header-message-list">
									<a class="dropdown-item" href="javascript:;">
										<div class="d-flex align-items-center">
											<div class="user-online">
												<img src="/assets/images/avatars/avatar-1.png" class="msg-avatar" alt="user avatar">
											</div>
											<div class="flex-grow-1">
												<h6 class="msg-name">Daisy Anderson <span class="msg-time float-end">5 sec ago</span></h6>
												<p class="msg-info">The standard chunk of lorem</p>
											</div>
										</div>
									</a>
								</div>
								<a href="javascript:;">
									<div class="text-center msg-footer">View All Messages</div>
								</a>
							</div>
						</li>
					</ul>
				</div>

				<!-- 4. User Profile Dropdown -->
				<div class="user-box dropdown">
					<a class="d-flex align-items-center nav-link dropdown-toggle dropdown-toggle-nocaret"
					   :class="{ show: activeDropdown === 'profile' }"
					   href="javascript:;"
					   @click.stop="toggleDropdown('profile')">
						<img src="/assets/images/avatars/avatar-2.png" class="user-img" alt="user avatar">
						<div class="user-info ps-3">
							<span class="text-success">Welcome back</span>
							<p class="user-name mb-0 text-align-center">{{ user?.name || 'User' }}</p>
						</div>
					</a>
					<ul class="dropdown-menu dropdown-menu-end" :class="{ show: activeDropdown === 'profile' }" data-bs-popper="static">
						<li><a class="dropdown-item" href="javascript:;"><i class="bx bx-user"></i><span>Profile</span></a></li>
						<li><a class="dropdown-item" href="javascript:;"><i class="bx bx-cog"></i><span>Settings</span></a></li>
						<li><a class="dropdown-item" href="javascript:;"><i class='bx bx-home-circle'></i><span>Dashboard</span></a></li>
						<li><a class="dropdown-item" href="javascript:;"><i class='bx bx-dollar-circle'></i><span>Earnings</span></a></li>
						<li><a class="dropdown-item" href="javascript:;"><i class='bx bx-download'></i><span>Downloads</span></a></li>
						<li><div class="dropdown-divider mb-0"></div></li>
						<li>
							<a class="dropdown-item" href="javascript:;" @click.prevent="logout">
								<i class='bx bx-log-out-circle'></i><span>Logout</span>
							</a>
						</li>
					</ul>
				</div>
			</nav>
		</div>
	</header>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const user = ref(JSON.parse(localStorage.getItem('auth_user') || 'null'));
const activeDropdown = ref(null);
const mobileSearchOpen = ref(false);
const headerRef = ref(null);
const loggingOut = ref(false);

const toggleDropdown = (name) => {
	activeDropdown.value = activeDropdown.value === name ? null : name;
};

const toggleMobileMenu = () => {
	document.querySelector('.wrapper')?.classList.toggle('toggled');
};

const handleClickOutside = (event) => {
	if (headerRef.value && !headerRef.value.contains(event.target)) {
		activeDropdown.value = null;
	}
};

const fetchUser = async () => {
	const token = localStorage.getItem('auth_token');
	if (!token) return;

	try {
		const { data } = await axios.get('/api/user', {
			headers: {
				Authorization: `Bearer ${token}`,
				Accept: 'application/json',
			},
		});
		user.value = data;
		localStorage.setItem('auth_user', JSON.stringify(data));
	} catch (error) {
		console.error('Failed to load user:', error);
	}
};

const logout = async () => {
	if (loggingOut.value) return;
	loggingOut.value = true;
	const token = localStorage.getItem('auth_token');

	try {
		await axios.post(
			'/api/logout',
			{},
			{
				headers: {
					Authorization: `Bearer ${token}`,
					Accept: 'application/json',
				},
			}
		);
	} catch (error) {
		console.error('Logout error:', error);
	} finally {
		localStorage.removeItem('auth_token');
		localStorage.removeItem('auth_user');
		delete axios.defaults.headers.common['Authorization'];
		router.push('/login');
	}
};

onMounted(() => {
	document.addEventListener('click', handleClickOutside);
	fetchUser();
});

onUnmounted(() => {
	document.removeEventListener('click', handleClickOutside);
});
</script>