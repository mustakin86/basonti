<template>
	<div>
		<!-- Breadcrumb & Add Vendor Action -->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Vendor</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item">
							<router-link to="/dashboard"><i class="bx bx-home-alt"></i></router-link>
						</li>
						<li class="breadcrumb-item active" aria-current="page">Vendor List</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<button type="button" class="btn btn-primary px-3" @click="openCreateModal">
					<i class="bx bx-plus me-1"></i>Add Vendor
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
							placeholder="Search by shop name, contact, email, or phone..."
							@input="fetchVendors"
						/>
					</div>
					<div class="col-md-3">
						<select v-model="filters.status" class="form-select" @change="fetchVendors">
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

		<!-- Vendor Table -->
		<div class="card">
			<div class="card-body">
				<div v-if="loading" class="text-center py-4">Loading vendors...</div>
				<div v-else class="table-responsive">
					<table class="table table-bordered table-striped align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>#</th>
								<th>Shop Name</th>
								<th>Contact / Email</th>
								<th>Description</th>
								<th>Status</th>
								<th class="text-end">Actions</th>
							</tr>
						</thead>
						<tbody>
							<tr v-for="(vendor, index) in vendors" :key="vendor.id">
								<td>{{ index + 1 }}</td>
								<td>
									<strong>{{ vendor.shop_name }}</strong>
									<div v-if="vendor.slug" class="text-muted small">{{ vendor.slug }}</div>
								</td>
								<td>
									<div>{{ vendor.contact_name || '-' }}</div>
									<div class="text-muted small">{{ vendor.email || '-' }}</div>
								</td>
								<td>{{ vendor.description || '-' }}</td>
								<td>
									<span class="badge bg-secondary text-uppercase">{{ vendor.status }}</span>
								</td>
								<td class="text-end">
									<button type="button" class="btn btn-sm btn-outline-primary me-1" @click="openEditModal(vendor)">
										Edit
									</button>
									<button type="button" class="btn btn-sm btn-outline-danger" @click="deleteVendor(vendor.id)">
										Delete
									</button>
								</td>
							</tr>
							<tr v-if="vendors.length === 0">
								<td colspan="6" class="text-center py-4 text-muted">No vendors found.</td>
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
				class="modal fade show d-block vendor-modal-backdrop"
				tabindex="-1"
				role="dialog"
				aria-modal="true"
			>
				<div class="modal-dialog modal-lg vendor-modal-dialog">
					<div class="modal-content vendor-modal-content">
						<div class="modal-header flex-shrink-0">
							<h5 class="modal-title">{{ editingId ? 'Edit Vendor' : 'Add Vendor' }}</h5>
							<button type="button" class="btn-close" @click="closeModal"></button>
						</div>

						<form @submit.prevent="saveVendor" class="d-flex flex-column flex-grow-1 overflow-hidden">
							<div class="modal-body overflow-y-auto flex-grow-1">
								<div class="row g-3">
									<div class="col-md-6">
										<label class="form-label">Shop Name *</label>
										<input v-model="form.shop_name" type="text" class="form-control" required />
									</div>
									<div class="col-md-6">
										<label class="form-label">Email *</label>
										<input v-model="form.email" type="email" class="form-control" required />
									</div>
									<div class="col-md-6">
										<label class="form-label">Contact Name</label>
										<input v-model="form.contact_name" type="text" class="form-control" />
									</div>
									<div class="col-md-6">
										<label class="form-label">Phone</label>
										<input v-model="form.phone" type="text" class="form-control" />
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
									<div class="col-md-12">
										<label class="form-label">Description</label>
										<textarea v-model="form.description" rows="3" class="form-control"></textarea>
									</div>
								</div>
							</div>

							<div class="modal-footer bg-white flex-shrink-0">
								<button type="button" class="btn btn-secondary" @click="closeModal">Cancel</button>
								<button type="submit" class="btn btn-primary" :disabled="submitting">
									{{ submitting ? 'Saving...' : 'Save Vendor' }}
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

const vendors = ref([]);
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
	shop_name: '',
	email: '',
	contact_name: '',
	phone: '',
	slug: '',
	description: '',
	status: 'pending',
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

const fetchVendors = async () => {
	loading.value = true;
	try {
		const { data } = await axios.get('/api/vendors', {
			headers: authHeaders(),
			params: {
				search: filters.search || undefined,
				status: filters.status || undefined,
			},
		});
		vendors.value = Array.isArray(data.data) ? data.data : data;
	} catch (error) {
		console.error(error);
		showAlert('Failed to load vendors.', 'error');
	} finally {
		loading.value = false;
	}
};

const resetFilters = () => {
	filters.search = '';
	filters.status = '';
	fetchVendors();
};

const openCreateModal = () => {
	editingId.value = null;
	Object.assign(form, createEmptyForm());
	showModal.value = true;
};

const openEditModal = (vendor) => {
	editingId.value = vendor.id;
	Object.assign(form, createEmptyForm(), { ...vendor });
	showModal.value = true;
};

const closeModal = () => {
	showModal.value = false;
};

const saveVendor = async () => {
	submitting.value = true;
	try {
		if (editingId.value) {
			await axios.put(`/api/vendors/${editingId.value}`, form, { headers: authHeaders() });
			showAlert('Vendor updated successfully.');
		} else {
			await axios.post('/api/vendors', form, { headers: authHeaders() });
			showAlert('Vendor created successfully.');
		}
		closeModal();
		fetchVendors();
	} catch (error) {
		console.error(error);
		const firstValidationError = error.response?.data?.errors
			? Object.values(error.response.data.errors).flat()[0]
			: null;
		showAlert(firstValidationError || error.response?.data?.message || 'Failed to save vendor.', 'error');
	} finally {
		submitting.value = false;
	}
};

const deleteVendor = async (id) => {
	if (!confirm('Are you sure you want to delete this vendor?')) return;
	try {
		await axios.delete(`/api/vendors/${id}`, { headers: authHeaders() });
		showAlert('Vendor deleted successfully.');
		fetchVendors();
	} catch (error) {
		console.error(error);
		showAlert('Failed to delete vendor.', 'error');
	}
};

onMounted(fetchVendors);
</script>

<style scoped>
.vendor-modal-backdrop {
	background: rgba(0, 0, 0, 0.5);
	z-index: 1055;
	overflow-y: auto;
}

.vendor-modal-dialog {
	margin: 1.5rem auto;
	max-height: calc(100vh - 3rem);
	display: flex;
}

.vendor-modal-content {
	width: 100%;
	max-height: calc(100vh - 3rem);
	display: flex;
	flex-direction: column;
	overflow: hidden;
}
</style>