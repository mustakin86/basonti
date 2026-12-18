<template>
	<div>
		<!-- Breadcrumb & Add Sub-Category Action -->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Sub-Category</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item">
							<router-link to="/dashboard"><i class="bx bx-home-alt"></i></router-link>
						</li>
						<li class="breadcrumb-item active" aria-current="page">Sub-Category List</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<button type="button" class="btn btn-primary px-3" @click="openCreateModal">
					<i class="bx bx-plus me-1"></i>Add Sub-Category
				</button>
			</div>
		</div>

		<!-- Alert Message -->
		<div v-if="alertMessage" :class="['alert', alertType === 'success' ? 'alert-success' : 'alert-danger']" role="alert">
			{{ alertMessage }}
		</div>

		<!-- Search & Filter Bar -->
		<div class="card mb-3">
			<div class="card-body">
				<div class="row g-2">
					<div class="col-md-4">
						<input
							v-model="filters.search"
							type="text"
							class="form-control"
							placeholder="Search by sub-category or category name..."
							@input="fetchSubCategories"
						/>
					</div>
					<div class="col-md-3">
						<select v-model="filters.category_id" class="form-select" @change="fetchSubCategories">
							<option value="">All Categories</option>
							<option v-for="category in categories" :key="category.id" :value="category.id">
								{{ category.name }}
							</option>
						</select>
					</div>
					<div class="col-md-3">
						<select v-model="filters.status" class="form-select" @change="fetchSubCategories">
							<option value="">All Statuses</option>
							<option value="pending">Pending</option>
							<option value="active">Active</option>
							<option value="suspended">Suspended</option>
							<option value="rejected">Rejected</option>
						</select>
					</div>
					<div class="col-md-2 d-grid">
						<button type="button" class="btn btn-outline-secondary" @click="resetFilters">
							Reset Filters
						</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Sub-Category Table -->
		<div class="card">
			<div class="card-body">
				<div v-if="loading" class="text-center py-4">Loading sub-categories...</div>
				<div v-else class="table-responsive">
					<table class="table table-bordered table-striped align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>#</th>
								<th>Sub-Category Name</th>
								<th>Parent Category</th>
								<th>Sort</th>
								<th>Status</th>
								<th class="text-end">Actions</th>
							</tr>
						</thead>
						<tbody>
							<tr v-for="(subCategory, index) in subCategories" :key="subCategory.id">
								<td>{{ index + 1 }}</td>
								<td>
									<strong>{{ subCategory.name }}</strong>
									<div v-if="subCategory.slug" class="text-muted small">{{ subCategory.slug }}</div>
								</td>
								<td>{{ subCategory.category?.name || '-' }}</td>
								<td>{{ subCategory.sort_order ?? 0 }}</td>
								<td>
									<span class="badge bg-secondary text-uppercase">{{ subCategory.status }}</span>
								</td>
								<td class="text-end">
									<button type="button" class="btn btn-sm btn-outline-primary me-1" @click="openEditModal(subCategory)">
										Edit
									</button>
									<button type="button" class="btn btn-sm btn-outline-danger" @click="deleteSubCategory(subCategory.id)">
										Delete
									</button>
								</td>
							</tr>
							<tr v-if="subCategories.length === 0">
								<td colspan="7" class="text-center py-4 text-muted">No sub-categories found.</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>

		<!-- Create / Edit Modal -->
		<Teleport to="body">
			<div
				v-if="showModal"
				class="modal fade show d-block subcategory-modal-backdrop"
				tabindex="-1"
				role="dialog"
				aria-modal="true"
			>
				<div class="modal-dialog modal-lg subcategory-modal-dialog">
					<div class="modal-content subcategory-modal-content">
						<div class="modal-header flex-shrink-0">
							<h5 class="modal-title">{{ editingId ? 'Edit Sub-Category' : 'Add Sub-Category' }}</h5>
							<button type="button" class="btn-close" @click="closeModal"></button>
						</div>

						<form @submit.prevent="saveSubCategory" class="d-flex flex-column flex-grow-1 overflow-hidden">
							<div class="modal-body overflow-y-auto flex-grow-1">
								<div class="row g-3">
									<div class="col-md-6">
										<label class="form-label">Parent Category *</label>
										<select v-model="form.category_id" class="form-select" required>
											<option value="">Select Category</option>
											<option v-for="category in categories" :key="category.id" :value="category.id">
												{{ category.name }}
											</option>
										</select>
									</div>
									<div class="col-md-6">
										<label class="form-label">Sub-Category Name *</label>
										<input v-model="form.name" type="text" class="form-control" required />
									</div>
									<div class="col-md-6">
										<label class="form-label">Slug</label>
										<input v-model="form.slug" type="text" class="form-control" placeholder="auto-generated if empty" />
									</div>
									<div class="col-md-3">
										<label class="form-label">Status</label>
										<select v-model="form.status" class="form-select">
											<option value="pending">Pending</option>
											<option value="active">Active</option>
											<option value="suspended">Suspended</option>
											<option value="rejected">Rejected</option>
										</select>
									</div>
									<div class="col-md-3">
										<label class="form-label">Sort Order</label>
										<input v-model.number="form.sort_order" type="number" min="0" class="form-control" />
									</div>
									<div class="col-md-6">
										<label class="form-label">Meta Title</label>
										<input v-model="form.meta_title" type="text" class="form-control" />
									</div>
									<div class="col-md-12">
										<label class="form-label">Meta Keywords</label>
										<input v-model="form.meta_keywords" type="text" class="form-control" />
									</div>
									<div class="col-md-12">
										<label class="form-label">Description</label>
										<textarea v-model="form.description" rows="2" class="form-control"></textarea>
									</div>
									<div class="col-md-12">
										<label class="form-label">Meta Description</label>
										<textarea v-model="form.meta_description" rows="2" class="form-control"></textarea>
									</div>
								</div>
							</div>

							<div class="modal-footer bg-white flex-shrink-0">
								<button type="button" class="btn btn-secondary" @click="closeModal">Cancel</button>
								<button type="submit" class="btn btn-primary" :disabled="submitting">
									{{ submitting ? 'Saving...' : 'Save Sub-Category' }}
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</Teleport>
	</div>
</template>

<script setup>
import { ref, reactive, onMounted, onBeforeUnmount } from 'vue';
import axios from 'axios';

const subCategories = ref([]);
const categories = ref([]);
const loading = ref(false);
const submitting = ref(false);
const showModal = ref(false);
const editingId = ref(null);
const alertMessage = ref('');
const alertType = ref('success');
const previewUrl = ref('');

const filters = reactive({
	search: '',
	category_id: '',
	status: '',
});

const createEmptyForm = () => ({
	category_id: '',
	name: '',
	slug: '',
	description: '',
	meta_title: '',
	meta_description: '',
	meta_keywords: '',
	status: 'active',
	sort_order: 0,
	image: null,
});

const form = reactive(createEmptyForm());

const authHeaders = () => {
	const token = localStorage.getItem('auth_token');
	return token
		? { Authorization: `Bearer ${token}`, Accept: 'application/json' }
		: { Accept: 'application/json' };
};

const imageUrl = (path) => {
	if (!path) return '';
	if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/storage/')) {
		return path;
	}
	return `/storage/${path}`;
};

const clearPreview = () => {
	if (previewUrl.value && previewUrl.value.startsWith('blob:')) {
		URL.revokeObjectURL(previewUrl.value);
	}
	previewUrl.value = '';
};

const showAlert = (msg, type = 'success') => {
	alertMessage.value = msg;
	alertType.value = type;
	setTimeout(() => {
		alertMessage.value = '';
	}, 4000);
};

const fetchCategories = async () => {
	try {
		const { data } = await axios.get('/api/categories', {
			headers: authHeaders(),
		});
		const list = Array.isArray(data.data) ? data.data : Array.isArray(data) ? data : [];
		categories.value = list;
	} catch (error) {
		console.error(error);
	}
};

const fetchSubCategories = async () => {
	loading.value = true;
	try {
		const { data } = await axios.get('/api/sub-categories', {
			headers: authHeaders(),
			params: {
				search: filters.search || undefined,
				category_id: filters.category_id || undefined,
				status: filters.status || undefined,
			},
		});
		const payload = data.data?.data ?? data.data ?? data;
		subCategories.value = Array.isArray(payload) ? payload : [];
		if (Array.isArray(data.categories) && data.categories.length) {
			categories.value = data.categories;
		}
	} catch (error) {
		console.error(error);
		showAlert('Failed to load sub-categories.', 'error');
	} finally {
		loading.value = false;
	}
};

const resetFilters = () => {
	filters.search = '';
	filters.category_id = '';
	filters.status = '';
	fetchSubCategories();
};

const openCreateModal = () => {
	editingId.value = null;
	clearPreview();
	Object.assign(form, createEmptyForm(), {
		category_id: categories.value[0]?.id ?? '',
	});
	showModal.value = true;
};

const openEditModal = (subCategory) => {
	editingId.value = subCategory.id;
	clearPreview();
	Object.assign(form, createEmptyForm(), {
		category_id: subCategory.category_id ?? subCategory.category?.id ?? '',
		name: subCategory.name ?? '',
		slug: subCategory.slug ?? '',
		description: subCategory.description ?? '',
		meta_title: subCategory.meta_title ?? '',
		meta_description: subCategory.meta_description ?? '',
		meta_keywords: subCategory.meta_keywords ?? '',
		status: subCategory.status ?? 'active',
		sort_order: subCategory.sort_order ?? 0,
		
	});

	showModal.value = true;
};

const closeModal = () => {
	clearPreview();
	showModal.value = false;
};

const onFileChange = (event) => {
	const file = event.target.files?.[0] ?? null;
	form.image = file;
	clearPreview();
	if (file) {
		previewUrl.value = URL.createObjectURL(file);
	}
};

const saveSubCategory = async () => {
	submitting.value = true;
	try {
		const payload = new FormData();
		payload.append('category_id', form.category_id);
		payload.append('name', form.name);
		payload.append('slug', form.slug ?? '');
		payload.append('description', form.description ?? '');
		payload.append('meta_title', form.meta_title ?? '');
		payload.append('meta_description', form.meta_description ?? '');
		payload.append('meta_keywords', form.meta_keywords ?? '');
		payload.append('status', form.status);
		payload.append('sort_order', String(form.sort_order ?? 0));

		if (form.image) {
			payload.append('image', form.image);
		}

		if (editingId.value) {
			payload.append('_method', 'PUT');
			await axios.post(`/api/sub-categories/${editingId.value}`, payload, {
				headers: authHeaders(),
			});
			showAlert('Sub-category updated successfully.');
		} else {
			await axios.post('/api/sub-categories', payload, {
				headers: authHeaders(),
			});
			showAlert('Sub-category created successfully.');
		}

		closeModal();
		fetchSubCategories();
	} catch (error) {
		console.error(error);
		const firstValidationError = error.response?.data?.errors
			? Object.values(error.response.data.errors).flat()[0]
			: null;
		showAlert(firstValidationError || error.response?.data?.message || 'Failed to save sub-category.', 'error');
	} finally {
		submitting.value = false;
	}
};

const deleteSubCategory = async (id) => {
	if (!confirm('Are you sure you want to delete this sub-category?')) return;
	try {
		await axios.delete(`/api/sub-categories/${id}`, { headers: authHeaders() });
		showAlert('Sub-category deleted successfully.');
		fetchSubCategories();
	} catch (error) {
		console.error(error);
		showAlert('Failed to delete sub-category.', 'error');
	}
};

onMounted(async () => {
	await fetchCategories();
	await fetchSubCategories();
});

onBeforeUnmount(clearPreview);
</script>

<style scoped>
.subcategory-modal-backdrop {
	background: rgba(0, 0, 0, 0.5);
	z-index: 1055;
	overflow-y: auto;
}

.subcategory-modal-dialog {
	margin: 1.5rem auto;
	max-height: calc(100vh - 3rem);
	display: flex;
}

.subcategory-modal-content {
	width: 100%;
	max-height: calc(100vh - 3rem);
	display: flex;
	flex-direction: column;
	overflow: hidden;
}

.subcategory-thumb {
	width: 44px;
	height: 44px;
	object-fit: cover;
}
</style>