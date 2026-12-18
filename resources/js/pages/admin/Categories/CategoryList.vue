<template>
	<div>
		<!-- Breadcrumb & Add Category Action -->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Category</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item">
							<router-link to="/dashboard"><i class="bx bx-home-alt"></i></router-link>
						</li>
						<li class="breadcrumb-item active" aria-current="page">Category List</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<button type="button" class="btn btn-primary px-3" @click="openCreateModal">
					<i class="bx bx-plus me-1"></i>Add Category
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
					<div class="col-md-6">
						<input
							v-model="filters.search"
							type="text"
							class="form-control"
							placeholder="Search by category name..."
							@input="fetchCategories"
						/>
					</div>
					<div class="col-md-3">
						<select v-model="filters.status" class="form-select" @change="fetchCategories">
							<option value="">All Statuses</option>
							<option value="pending">Pending</option>
							<option value="active">Active</option>
							<option value="suspended">Suspended</option>
							<option value="rejected">Rejected</option>
						</select>
					</div>
					<div class="col-md-3 d-grid">
						<button type="button" class="btn btn-outline-secondary" @click="resetFilters">
							Reset Filters
						</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Category Table -->
		<div class="card">
			<div class="card-body">
				<div v-if="loading" class="text-center py-4">Loading categories...</div>
				<div v-else class="table-responsive">
					<table class="table table-bordered table-striped align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>#</th>
								<th>Category Name</th>
								<th>Description</th>
								<th>Status</th>
								<th class="text-end">Actions</th>
							</tr>
						</thead>
						<tbody>
							<tr v-for="(category, index) in categories" :key="category.id">
								<td>{{ index + 1 }}</td>
								<td>
									<strong>{{ category.name }}</strong>
									<div v-if="category.slug" class="text-muted small">{{ category.slug }}</div>
								</td>
								<td>{{ category.description || '-' }}</td>
								<td>
									<span class="badge bg-secondary text-uppercase">{{ category.status }}</span>
								</td>
								<td class="text-end">
									<button type="button" class="btn btn-sm btn-outline-primary me-1" @click="openEditModal(category)">
										Edit
									</button>
									<button type="button" class="btn btn-sm btn-outline-danger" @click="deleteCategory(category.id)">
										Delete
									</button>
								</td>
							</tr>
							<tr v-if="categories.length === 0">
								<td colspan="5" class="text-center py-4 text-muted">No categories found.</td>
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
				class="modal fade show d-block category-modal-backdrop"
				tabindex="-1"
				role="dialog"
				aria-modal="true"
			>
				<div class="modal-dialog modal-lg category-modal-dialog">
					<div class="modal-content category-modal-content">
						<div class="modal-header flex-shrink-0">
							<h5 class="modal-title">{{ editingId ? 'Edit Category' : 'Add Category' }}</h5>
							<button type="button" class="btn-close" @click="closeModal"></button>
						</div>

						<form @submit.prevent="saveCategory" class="d-flex flex-column flex-grow-1 overflow-hidden">
							<div class="modal-body overflow-y-auto flex-grow-1">
								<div class="row g-3">
									<div class="col-md-6">
										<label class="form-label">Category Name *</label>
										<input v-model="form.name" type="text" class="form-control" required />
									</div>
									<div class="col-md-6">
										<label class="form-label">Slug</label>
										<input v-model="form.slug" type="text" class="form-control" placeholder="auto-generated if empty" />
									</div>
									<div class="col-md-6">
										<label class="form-label">Status</label>
										<select v-model="form.status" class="form-select">
											<option value="pending">Pending</option>
											<option value="active">Active</option>
											<option value="suspended">Suspended</option>
											<option value="rejected">Rejected</option>
										</select>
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
									{{ submitting ? 'Saving...' : 'Save Category' }}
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
import { ref, reactive, onMounted } from 'vue';
import axios from 'axios';

const categories = ref([]);
const loading = ref(false);
const submitting = ref(false);
const showModal = ref(false);
const editingId = ref(null);
const alertMessage = ref('');
const alertType = ref('success');

const filters = reactive({
	search: '',
	status: '',
});

const createEmptyForm = () => ({
	name: '',
	slug: '',
	description: '',
	meta_title: '',
	meta_description: '',
	meta_keywords: '',
	status: 'active',
});

const form = reactive(createEmptyForm());

const authHeaders = () => {
	const token = localStorage.getItem('auth_token');
	return token
		? { Authorization: `Bearer ${token}`, Accept: 'application/json' }
		: { Accept: 'application/json' };
};

const showAlert = (msg, type = 'success') => {
	alertMessage.value = msg;
	alertType.value = type;
	setTimeout(() => {
		alertMessage.value = '';
	}, 4000);
};

const fetchCategories = async () => {
	loading.value = true;
	try {
		const { data } = await axios.get('/api/categories', {
			headers: authHeaders(),
			params: {
				search: filters.search || undefined,
				status: filters.status || undefined,
			},
		});
		categories.value = Array.isArray(data.data) ? data.data : data;
	} catch (error) {
		console.error(error);
		showAlert('Failed to load categories.', 'error');
	} finally {
		loading.value = false;
	}
};

const resetFilters = () => {
	filters.search = '';
	filters.status = '';
	fetchCategories();
};

const openCreateModal = () => {
	editingId.value = null;
	Object.assign(form, createEmptyForm());
	showModal.value = true;
};

const openEditModal = (category) => {
	editingId.value = category.id;
	Object.assign(form, createEmptyForm(), { ...category });
	showModal.value = true;
};

const closeModal = () => {
	showModal.value = false;
};

const saveCategory = async () => {
	submitting.value = true;
	try {
		if (editingId.value) {
			await axios.put(`/api/categories/${editingId.value}`, form, { headers: authHeaders() });
			showAlert('Category updated successfully.');
		} else {
			await axios.post('/api/categories', form, { headers: authHeaders() });
			showAlert('Category created successfully.');
		}
		closeModal();
		fetchCategories();
	} catch (error) {
		console.error(error);
		const firstValidationError = error.response?.data?.errors
			? Object.values(error.response.data.errors).flat()[0]
			: null;
		showAlert(firstValidationError || error.response?.data?.message || 'Failed to save category.', 'error');
	} finally {
		submitting.value = false;
	}
};

const deleteCategory = async (id) => {
	if (!confirm('Are you sure you want to delete this category?')) return;
	try {
		await axios.delete(`/api/categories/${id}`, { headers: authHeaders() });
		showAlert('Category deleted successfully.');
		fetchCategories();
	} catch (error) {
		console.error(error);
		showAlert('Failed to delete category.', 'error');
	}
};

onMounted(fetchCategories);
</script>

<style scoped>
.category-modal-backdrop {
	background: rgba(0, 0, 0, 0.5);
	z-index: 1055;
	overflow-y: auto;
}

.category-modal-dialog {
	margin: 1.5rem auto;
	max-height: calc(100vh - 3rem);
	display: flex;
}

.category-modal-content {
	width: 100%;
	max-height: calc(100vh - 3rem);
	display: flex;
	flex-direction: column;
	overflow: hidden;
}
</style>