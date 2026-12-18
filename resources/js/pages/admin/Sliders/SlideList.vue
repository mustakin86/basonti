<template>
	<div>
		<!-- Breadcrumb & Add Slider Action -->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Slider</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item">
							<router-link to="/dashboard"><i class="bx bx-home-alt"></i></router-link>
						</li>
						<li class="breadcrumb-item active" aria-current="page">Slider List</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<button type="button" class="btn btn-primary px-3" @click="openCreateModal">
					<i class="bx bx-plus me-1"></i>Add Slider
				</button>
			</div>
		</div>

		<!-- Alert Message -->
		<div
			v-if="alertMessage"
			:class="['alert', alertType === 'success' ? 'alert-success' : 'alert-danger']"
			role="alert"
		>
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
							placeholder="Search by slider title, slug, or description..."
							@input="fetchSliders"
						/>
					</div>
					<div class="col-md-3">
						<select v-model="filters.status" class="form-select" @change="fetchSliders">
							<option value="">All Statuses</option>
							<option value="active">Active</option>
							<option value="inactive">Inactive</option>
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

		<!-- Slider Table -->
		<div class="card">
			<div class="card-body">
				<div v-if="loading" class="text-center py-4">Loading sliders...</div>
				<div v-else class="table-responsive">
					<table class="table table-bordered table-striped align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th style="width: 60px;">#</th>
								<th style="width: 120px;">Image</th>
								<th>Slider Title</th>
								<th style="width: 120px;">Status</th>
								<th class="text-end" style="width: 150px;">Actions</th>
							</tr>
						</thead>
						<tbody>
							<tr v-for="(slider, index) in sliders" :key="slider.id">
								<td>{{ index + 1 }}</td>
								<td>
									<img
										v-if="resolveImageUrl(slider)"
										:src="resolveImageUrl(slider)"
										:alt="slider.slider_title || 'Slider image'"
										class="slider-thumb rounded border"
									/>
									<span v-else class="text-muted small">No image</span>
								</td>
								<td>
									<strong>{{ slider.slider_title || '-' }}</strong>
									<div v-if="slider.slug" class="text-muted small">{{ slider.slug }}</div>
									<div
										v-if="slider.description"
										class="text-muted small text-truncate"
										style="max-width: 360px;"
									>
										{{ slider.description }}
									</div>
								</td>
								<td>
									<span
										:class="[
											'badge text-uppercase',
											slider.status === 'active' ? 'bg-success' : 'bg-secondary',
										]"
									>
										{{ slider.status || 'inactive' }}
									</span>
								</td>
								<td class="text-end">
									<button
										type="button"
										class="btn btn-sm btn-outline-primary me-1"
										@click="openEditModal(slider)"
									>
										Edit
									</button>
									<button
										type="button"
										class="btn btn-sm btn-outline-danger"
										@click="deleteSlider(slider.id)"
									>
										Delete
									</button>
								</td>
							</tr>
							<tr v-if="sliders.length === 0">
								<td colspan="5" class="text-center py-4 text-muted">No sliders found.</td>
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
				class="modal fade show d-block slider-modal-backdrop"
				tabindex="-1"
				role="dialog"
				aria-modal="true"
			>
				<div class="modal-dialog modal-lg slider-modal-dialog">
					<div class="modal-content slider-modal-content">
						<div class="modal-header flex-shrink-0">
							<h5 class="modal-title">{{ editingId ? 'Edit Slider' : 'Add Slider' }}</h5>
							<button type="button" class="btn-close" @click="closeModal"></button>
						</div>

						<form @submit.prevent="saveSlider" class="d-flex flex-column flex-grow-1 overflow-hidden">
							<div class="modal-body overflow-y-auto flex-grow-1">
								<div class="row g-3">
									<div class="col-md-6">
										<label class="form-label">Slider Title *</label>
										<input v-model="form.slider_title" type="text" class="form-control" required />
									</div>
									<div class="col-md-6">
										<label class="form-label">Slug</label>
										<input
											v-model="form.slug"
											type="text"
											class="form-control"
											placeholder="auto-generated if empty"
										/>
									</div>
									<div class="col-md-6">
										<label class="form-label">Status</label>
										<select v-model="form.status" class="form-select">
											<option value="active">Active</option>
											<option value="inactive">Inactive</option>
										</select>
									</div>
									<div class="col-md-6">
										<label class="form-label">Sort Order</label>
										<input v-model.number="form.sort_order" type="number" min="0" class="form-control" />
									</div>
									<div class="col-md-12">
										<label class="form-label">Target Link URL</label>
										<input
											v-model="form.link_url"
											type="url"
											class="form-control"
											placeholder="https://example.com/promo"
										/>
									</div>
									<div class="col-md-12">
										<label class="form-label">Slider Image {{ editingId ? '' : '*' }}</label>
										<input
											type="file"
											accept="image/*"
											class="form-control"
											:required="!editingId && !existingImageUrl"
											@change="handleImageChange"
										/>
										<div v-if="previewUrl || existingImageUrl" class="mt-2">
											<img
												:src="previewUrl || existingImageUrl"
												alt="Slider preview"
												class="slider-preview rounded border"
											/>
										</div>
									</div>
									<div class="col-md-12">
										<label class="form-label">Description</label>
										<textarea v-model="form.description" rows="3" class="form-control"></textarea>
									</div>
								</div>
							</div>

							<div class="modal-footer bg-white flex-shrink-0">
								<button type="button" class="btn btn-secondary" @click="closeModal">Cancel</button>
								<button type="submit" class="btn btn-primary" :disabled="submitting">
									{{ submitting ? 'Saving...' : 'Save Slider' }}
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

const sliders = ref([]);
const loading = ref(false);
const submitting = ref(false);
const showModal = ref(false);
const editingId = ref(null);
const alertMessage = ref('');
const alertType = ref('success');

const imageFile = ref(null);
const previewUrl = ref('');
const existingImageUrl = ref('');

const filters = reactive({
	search: '',
	status: '',
});

const createEmptyForm = () => ({
	slider_title: '',
	slug: '',
	status: 'active',
	sort_order: 0,
	link_url: '',
	description: '',
});

const form = reactive(createEmptyForm());

const authHeaders = (extra = {}) => {
	const token = localStorage.getItem('auth_token');
	return {
		Accept: 'application/json',
		...(token ? { Authorization: `Bearer ${token}` } : {}),
		...extra,
	};
};

const clearObjectUrl = () => {
	if (previewUrl.value && previewUrl.value.startsWith('blob:')) {
		URL.revokeObjectURL(previewUrl.value);
	}
	previewUrl.value = '';
};

const resolveImageUrl = (slider) => {
	const raw = slider?.image_url || slider?.image;
	if (!raw) return '';
	if (/^(https?:\/\/|blob:|data:)/i.test(raw)) return raw;
	return `/storage/${raw.replace(/^\/?storage\/?/, '')}`;
};

const showAlert = (msg, type = 'success') => {
	alertMessage.value = msg;
	alertType.value = type;
	setTimeout(() => {
		alertMessage.value = '';
	}, 4000);
};

const fetchSliders = async () => {
	loading.value = true;
	try {
		const { data } = await axios.get('/api/sliders', {
			headers: authHeaders(),
			params: {
				search: filters.search || undefined,
				status: filters.status || undefined,
			},
		});
		sliders.value = Array.isArray(data.data) ? data.data : Array.isArray(data) ? data : [];
	} catch (error) {
		console.error(error);
		showAlert('Failed to load sliders.', 'error');
	} finally {
		loading.value = false;
	}
};

const resetFilters = () => {
	filters.search = '';
	filters.status = '';
	fetchSliders();
};

const handleImageChange = (event) => {
	const file = event.target.files?.[0] || null;
	clearObjectUrl();
	imageFile.value = file;
	if (file) {
		previewUrl.value = URL.createObjectURL(file);
	}
};

const openCreateModal = () => {
	editingId.value = null;
	imageFile.value = null;
	existingImageUrl.value = '';
	clearObjectUrl();
	Object.assign(form, createEmptyForm());
	showModal.value = true;
};

const openEditModal = (slider) => {
	editingId.value = slider.id;
	imageFile.value = null;
	clearObjectUrl();
	existingImageUrl.value = resolveImageUrl(slider);
	Object.assign(form, createEmptyForm(), {
		slider_title: slider.slider_title ?? '',
		slug: slider.slug ?? '',
		status: slider.status ?? 'active',
		sort_order: slider.sort_order ?? 0,
		link_url: slider.link_url ?? '',
		description: slider.description ?? '',
	});
	showModal.value = true;
};

const closeModal = () => {
	showModal.value = false;
	imageFile.value = null;
	clearObjectUrl();
};

const buildPayload = () => {
	const payload = new FormData();
	payload.append('slider_title', form.slider_title);
	if (form.slug) payload.append('slug', form.slug);
	payload.append('status', form.status);
	payload.append('sort_order', String(form.sort_order ?? 0));
	if (form.link_url) payload.append('link_url', form.link_url);
	if (form.description) payload.append('description', form.description);
	if (imageFile.value) {
		payload.append('image', imageFile.value);
	}
	if (editingId.value) {
		payload.append('_method', 'PUT');
	}
	return payload;
};

const saveSlider = async () => {
	submitting.value = true;
	try {
		const payload = buildPayload();
		if (editingId.value) {
			await axios.post(`/api/sliders/${editingId.value}`, payload, {
				headers: authHeaders({ 'Content-Type': 'multipart/form-data' }),
			});
			showAlert('Slider updated successfully.');
		} else {
			await axios.post('/api/sliders', payload, {
				headers: authHeaders({ 'Content-Type': 'multipart/form-data' }),
			});
			showAlert('Slider created successfully.');
		}
		closeModal();
		fetchSliders();
	} catch (error) {
		console.error(error);
		const firstValidationError = error.response?.data?.errors
			? Object.values(error.response.data.errors).flat()[0]
			: null;
		showAlert(firstValidationError || error.response?.data?.message || 'Failed to save slider.', 'error');
	} finally {
		submitting.value = false;
	}
};

const deleteSlider = async (id) => {
	if (!confirm('Are you sure you want to delete this slider?')) return;
	try {
		await axios.delete(`/api/sliders/${id}`, { headers: authHeaders() });
		showAlert('Slider deleted successfully.');
		fetchSliders();
	} catch (error) {
		console.error(error);
		showAlert('Failed to delete slider.', 'error');
	}
};

onMounted(fetchSliders);
onBeforeUnmount(clearObjectUrl);
</script>

<style scoped>
.slider-modal-backdrop {
	background: rgba(0, 0, 0, 0.5);
	z-index: 1055;
	overflow-y: auto;
}

.slider-modal-dialog {
	margin: 1.5rem auto;
	max-height: calc(100vh - 3rem);
	display: flex;
}

.slider-modal-content {
	width: 100%;
	max-height: calc(100vh - 3rem);
	display: flex;
	flex-direction: column;
	overflow: hidden;
}

.slider-thumb {
	width: 84px;
	height: 46px;
	object-fit: cover;
}

.slider-preview {
	max-height: 140px;
	max-width: 100%;
	object-fit: contain;
}
</style>