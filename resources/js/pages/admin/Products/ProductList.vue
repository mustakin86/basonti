<template>
	<div>
		<!-- Breadcrumb & Add Product Action -->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Product</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item">
							<router-link to="/dashboard"><i class="bx bx-home-alt"></i></router-link>
						</li>
						<li class="breadcrumb-item active" aria-current="page">Product List</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<button type="button" class="btn btn-primary px-3" @click="openCreateModal">
					<i class="bx bx-plus me-1"></i>Add Product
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
					<div class="col-md-4">
						<input
							v-model="filters.search"
							type="text"
							class="form-control"
							placeholder="Search by product name, SKU, brand, or slug..."
							@input="fetchProducts"
						/>
					</div>
					<div class="col-md-2">
						<select v-model="filters.vendor_id" class="form-select" @change="fetchProducts">
							<option value="">All Vendors</option>
							<option v-for="vendor in vendors" :key="vendor.id" :value="vendor.id">
								{{ getVendorLabel(vendor) }}
							</option>
						</select>
					</div>
					<div class="col-md-2">
						<select v-model="filters.category_id" class="form-select" @change="fetchProducts">
							<option value="">All Categories</option>
							<option v-for="category in categories" :key="category.id" :value="category.id">
								{{ getCategoryLabel(category) }}
							</option>
						</select>
					</div>
					<div class="col-md-2">
						<select v-model="filters.status" class="form-select" @change="fetchProducts">
							<option value="">All Statuses</option>
							<option value="active">Active</option>
							<option value="inactive">Inactive</option>
							<option value="out_of_stock">Out of Stock</option>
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

		<!-- Product Table -->
		<div class="card">
			<div class="card-body">
				<div v-if="loading" class="text-center py-4">Loading products...</div>
				<div v-else class="table-responsive">
					<table class="table table-bordered table-striped align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th style="width: 60px;">#</th>
								<th style="width: 100px;">Image</th>
								<th>Product</th>
								<th>Vendor & Category</th>
								<th>Price</th>
								<th style="width: 90px;">Stock</th>
								<th style="width: 130px;">Status</th>
								<th class="text-end" style="width: 150px;">Actions</th>
							</tr>
						</thead>
						<tbody>
							<tr v-for="(product, index) in products" :key="product.id">
								<td>{{ index + 1 }}</td>
								<td>
									<img
										v-if="resolveThumbnailUrl(product)"
										:src="resolveThumbnailUrl(product)"
										:alt="product.product_name || 'Product'"
										class="product-thumb rounded border"
									/>
									<span v-else class="text-muted small">No image</span>
								</td>
								<td>
									<strong>{{ product.product_name }}</strong>
									<div class="text-muted small">
										<span v-if="product.sku">SKU: {{ product.sku }}</span>
										<span v-if="product.sku && product.brand"> · </span>
										<span v-if="product.brand">{{ product.brand }}</span>
									</div>
								</td>
								<td>
									<div><strong>Vendor:</strong> {{ resolveProductVendorName(product) }}</div>
									<div class="text-muted small">
										<strong>Category:</strong> {{ resolveProductCategoryName(product) }}
									</div>
								</td>
								<td>
									<div v-if="product.discount_price">
										<strong>${{ formatMoney(product.discount_price) }}</strong>
										<span class="text-muted text-decoration-line-through small ms-1">
											${{ formatMoney(product.price) }}
										</span>
									</div>
									<div v-else>
										<strong>${{ formatMoney(product.price) }}</strong>
									</div>
								</td>
								<td>{{ product.quantity ?? 0 }} {{ product.unit || '' }}</td>
								<td>
									<span
										:class="[
											'badge text-uppercase',
											product.status === 'active'
												? 'bg-success'
												: product.status === 'out_of_stock'
													? 'bg-warning text-dark'
													: 'bg-secondary',
										]"
									>
										{{ (product.status || 'inactive').replaceAll('_', ' ') }}
									</span>
								</td>
								<td class="text-end">
									<button
										type="button"
										class="btn btn-sm btn-outline-primary me-1"
										@click="openEditModal(product)"
									>
										Edit
									</button>
									<button
										type="button"
										class="btn btn-sm btn-outline-danger"
										@click="deleteProduct(product.id)"
									>
										Delete
									</button>
								</td>
							</tr>
							<tr v-if="products.length === 0">
								<td colspan="8" class="text-center py-4 text-muted">No products found.</td>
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
				class="modal fade show d-block product-modal-backdrop"
				tabindex="-1"
				role="dialog"
				aria-modal="true"
			>
				<div class="modal-dialog modal-lg product-modal-dialog">
					<div class="modal-content product-modal-content">
						<div class="modal-header flex-shrink-0">
							<h5 class="modal-title">{{ editingId ? 'Edit Product' : 'Add Product' }}</h5>
							<button type="button" class="btn-close" @click="closeModal"></button>
						</div>

						<form @submit.prevent="saveProduct" class="d-flex flex-column flex-grow-1 overflow-hidden">
							<div class="modal-body overflow-y-auto flex-grow-1">
								<div class="row g-3">
									<div class="col-md-6">
										<label class="form-label">Vendor</label>
										<select v-model="form.vendor_id" class="form-select">
											<option value="">Select Vendor</option>
											<option v-for="vendor in vendors" :key="vendor.id" :value="vendor.id">
												{{ getVendorLabel(vendor) }}
											</option>
										</select>
									</div>
									<div class="col-md-6">
										<label class="form-label">Category</label>
										<select v-model="form.category_id" class="form-select">
											<option value="">Select Category</option>
											<option v-for="category in categories" :key="category.id" :value="category.id">
												{{ getCategoryLabel(category) }}
											</option>
										</select>
									</div>
									<div class="col-md-6">
										<label class="form-label">Product Name *</label>
										<input v-model="form.product_name" type="text" class="form-control" required />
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
										<label class="form-label">SKU</label>
										<input v-model="form.sku" type="text" class="form-control" />
									</div>
									<div class="col-md-6">
										<label class="form-label">Brand</label>
										<input v-model="form.brand" type="text" class="form-control" />
									</div>
									<div class="col-md-4">
										<label class="form-label">Price *</label>
										<input
											v-model="form.price"
											type="number"
											step="0.01"
											min="0"
											class="form-control"
											required
										/>
									</div>
									<div class="col-md-4">
										<label class="form-label">Discount Price</label>
										<input
											v-model="form.discount_price"
											type="number"
											step="0.01"
											min="0"
											class="form-control"
										/>
									</div>
									<div class="col-md-4">
										<label class="form-label">Quantity</label>
										<input
											v-model.number="form.quantity"
											type="number"
											min="0"
											class="form-control"
										/>
									</div>
									<div class="col-md-4">
										<label class="form-label">Unit</label>
										<input v-model="form.unit" type="text" class="form-control" placeholder="pcs, kg" />
									</div>
									<div class="col-md-4">
										<label class="form-label">Color</label>
										<input v-model="form.color" type="text" class="form-control" />
									</div>
									<div class="col-md-4">
										<label class="form-label">Size</label>
										<input v-model="form.size" type="text" class="form-control" />
									</div>
									<div class="col-md-4">
										<label class="form-label">Weight</label>
										<input v-model="form.weight" type="number" step="0.01" min="0" class="form-control" />
									</div>
									<div class="col-md-4">
										<label class="form-label">Status</label>
										<select v-model="form.status" class="form-select">
											<option value="active">Active</option>
											<option value="inactive">Inactive</option>
											<option value="out_of_stock">Out of Stock</option>
										</select>
									</div>
									<div class="col-md-4 d-flex align-items-end">
										<div class="form-check mb-2">
											<input
												id="product-featured"
												v-model="form.is_featured"
												type="checkbox"
												class="form-check-input"
											/>
											<label class="form-check-label" for="product-featured">Featured Product</label>
										</div>
									</div>
									<div class="col-md-6">
										<label class="form-label">Thumbnail Image</label>
										<input
											type="file"
											accept="image/*"
											class="form-control"
											@change="handleThumbnailChange"
										/>
										<div v-if="previewUrl || existingThumbnailUrl" class="mt-2">
											<img
												:src="previewUrl || existingThumbnailUrl"
												alt="Thumbnail preview"
												class="product-preview rounded border"
											/>
										</div>
									</div>
									<div class="col-md-6">
										<label class="form-label">Gallery Images</label>
										<input
											type="file"
											accept="image/*"
											multiple
											class="form-control"
											@change="handleGalleryChange"
										/>
									</div>
									<div class="col-md-12">
										<label class="form-label">Short Description</label>
										<textarea v-model="form.short_description" rows="2" class="form-control"></textarea>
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
									{{ submitting ? 'Saving...' : 'Save Product' }}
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

const products = ref([]);
const vendors = ref([]);
const categories = ref([]);
const loading = ref(false);
const submitting = ref(false);
const showModal = ref(false);
const editingId = ref(null);
const alertMessage = ref('');
const alertType = ref('success');

const thumbnailFile = ref(null);
const galleryFiles = ref([]);
const previewUrl = ref('');
const existingThumbnailUrl = ref('');

const filters = reactive({
	search: '',
	vendor_id: '',
	category_id: '',
	status: '',
});

const createEmptyForm = () => ({
	vendor_id: '',
	category_id: '',
	product_name: '',
	slug: '',
	sku: '',
	brand: '',
	price: '',
	discount_price: '',
	quantity: 0,
	unit: '',
	color: '',
	size: '',
	weight: '',
	short_description: '',
	description: '',
	status: 'active',
	is_featured: false,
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

const getVendorLabel = (vendor) =>
	vendor?.shop_name || vendor?.vendor_name || vendor?.name || vendor?.title || `Vendor #${vendor?.id}`;

const getCategoryLabel = (category) =>
	category?.category_name || category?.name || category?.title || `Category #${category?.id}`;

const resolveProductVendorName = (product) => {
	if (product?.vendor) return getVendorLabel(product.vendor);
	if (product?.vendor_name) return product.vendor_name;
	if (product?.vendor_id) {
		const matched = vendors.value.find((v) => String(v.id) === String(product.vendor_id));
		if (matched) return getVendorLabel(matched);
	}
	return '-';
};

const resolveProductCategoryName = (product) => {
	if (product?.category) return getCategoryLabel(product.category);
	if (product?.category_name) return product.category_name;
	if (product?.category_id) {
		const matched = categories.value.find((c) => String(c.id) === String(product.category_id));
		if (matched) return getCategoryLabel(matched);
	}
	return '-';
};

const resolveThumbnailUrl = (product) => {
	const raw = product?.thumbnail_url || product?.thumbnail;
	if (!raw) return '';
	if (/^(https?:\/\/|blob:|data:)/i.test(raw)) return raw;
	return `/storage/${raw.replace(/^\/?storage\/?/, '')}`;
};

const formatMoney = (value) => {
	const num = Number(value ?? 0);
	return Number.isFinite(num) ? num.toFixed(2) : '0.00';
};

const showAlert = (msg, type = 'success') => {
	alertMessage.value = msg;
	alertType.value = type;
	setTimeout(() => {
		alertMessage.value = '';
	}, 4000);
};

const normalizeList = (payload) => {
	if (Array.isArray(payload?.data)) return payload.data;
	if (Array.isArray(payload?.data?.data)) return payload.data.data;
	return Array.isArray(payload) ? payload : [];
};

const fetchVendorsAndCategories = async () => {
	const [vendorRes, categoryRes] = await Promise.allSettled([
		axios.get('/api/vendors', { headers: authHeaders() }),
		axios.get('/api/categories', { headers: authHeaders() }),
	]);

	if (vendorRes.status === 'fulfilled') {
		vendors.value = normalizeList(vendorRes.value.data);
	} else {
		console.error('Failed to fetch vendors:', vendorRes.reason);
	}

	if (categoryRes.status === 'fulfilled') {
		categories.value = normalizeList(categoryRes.value.data);
	} else {
		console.error('Failed to fetch categories:', categoryRes.reason);
	}
};

const fetchProducts = async () => {
	loading.value = true;
	try {
		const { data } = await axios.get('/api/products', {
			headers: authHeaders(),
			params: {
				search: filters.search || undefined,
				vendor_id: filters.vendor_id || undefined,
				category_id: filters.category_id || undefined,
				status: filters.status || undefined,
			},
		});
		products.value = normalizeList(data);
	} catch (error) {
		console.error(error);
		showAlert('Failed to load products.', 'error');
	} finally {
		loading.value = false;
	}
};

const resetFilters = () => {
	filters.search = '';
	filters.vendor_id = '';
	filters.category_id = '';
	filters.status = '';
	fetchProducts();
};

const handleThumbnailChange = (event) => {
	const file = event.target.files?.[0] || null;
	clearObjectUrl();
	thumbnailFile.value = file;
	if (file) {
		previewUrl.value = URL.createObjectURL(file);
	}
};

const handleGalleryChange = (event) => {
	galleryFiles.value = Array.from(event.target.files || []);
};

const openCreateModal = () => {
	editingId.value = null;
	thumbnailFile.value = null;
	galleryFiles.value = [];
	existingThumbnailUrl.value = '';
	clearObjectUrl();
	Object.assign(form, createEmptyForm());
	showModal.value = true;
};

const openEditModal = (product) => {
	editingId.value = product.id;
	thumbnailFile.value = null;
	galleryFiles.value = [];
	clearObjectUrl();
	existingThumbnailUrl.value = resolveThumbnailUrl(product);
	Object.assign(form, createEmptyForm(), {
		vendor_id: product.vendor_id ?? product.vendor?.id ?? '',
		category_id: product.category_id ?? product.category?.id ?? '',
		product_name: product.product_name ?? '',
		slug: product.slug ?? '',
		sku: product.sku ?? '',
		brand: product.brand ?? '',
		price: product.price ?? '',
		discount_price: product.discount_price ?? '',
		quantity: product.quantity ?? 0,
		unit: product.unit ?? '',
		color: product.color ?? '',
		size: product.size ?? '',
		weight: product.weight ?? '',
		short_description: product.short_description ?? '',
		description: product.description ?? '',
		status: product.status ?? 'active',
		is_featured: Boolean(product.is_featured),
	});
	showModal.value = true;
};

const closeModal = () => {
	showModal.value = false;
	thumbnailFile.value = null;
	galleryFiles.value = [];
	clearObjectUrl();
};

const buildPayload = () => {
	const payload = new FormData();
	payload.append('vendor_id', form.vendor_id ? String(form.vendor_id) : '');
	payload.append('category_id', form.category_id ? String(form.category_id) : '');
	payload.append('product_name', form.product_name);
	if (form.slug) payload.append('slug', form.slug);
	if (form.sku) payload.append('sku', form.sku);
	if (form.brand) payload.append('brand', form.brand);
	payload.append('price', String(form.price ?? 0));
	if (form.discount_price !== '' && form.discount_price !== null) {
		payload.append('discount_price', String(form.discount_price));
	}
	payload.append('quantity', String(form.quantity ?? 0));
	if (form.unit) payload.append('unit', form.unit);
	if (form.color) payload.append('color', form.color);
	if (form.size) payload.append('size', form.size);
	if (form.weight !== '' && form.weight !== null) {
		payload.append('weight', String(form.weight));
	}
	if (form.short_description) payload.append('short_description', form.short_description);
	if (form.description) payload.append('description', form.description);
	payload.append('status', form.status);
	payload.append('is_featured', form.is_featured ? '1' : '0');

	if (thumbnailFile.value) {
		payload.append('thumbnail', thumbnailFile.value);
	}

	galleryFiles.value.forEach((file) => {
		payload.append('gallery[]', file);
	});

	if (editingId.value) {
		payload.append('_method', 'PUT');
	}
	return payload;
};

const saveProduct = async () => {
	submitting.value = true;
	try {
		const payload = buildPayload();
		const url = editingId.value ? `/api/products/${editingId.value}` : '/api/products';
		await axios.post(url, payload, {
			headers: authHeaders(),
		});
		showAlert(editingId.value ? 'Product updated successfully.' : 'Product created successfully.');
		closeModal();
		fetchProducts();
	} catch (error) {
		console.error(error);
		const firstValidationError = error.response?.data?.errors
			? Object.values(error.response.data.errors).flat()[0]
			: null;
		showAlert(firstValidationError || error.response?.data?.message || 'Failed to save product.', 'error');
	} finally {
		submitting.value = false;
	}
};

const deleteProduct = async (id) => {
	if (!confirm('Are you sure you want to delete this product?')) return;
	try {
		await axios.delete(`/api/products/${id}`, { headers: authHeaders() });
		showAlert('Product deleted successfully.');
		fetchProducts();
	} catch (error) {
		console.error(error);
		showAlert('Failed to delete product.', 'error');
	}
};

onMounted(async () => {
	await fetchVendorsAndCategories();
	await fetchProducts();
});

onBeforeUnmount(clearObjectUrl);
</script>

<style scoped>
.product-modal-backdrop {
	background: rgba(0, 0, 0, 0.5);
	z-index: 1055;
	overflow-y: auto;
}

.product-modal-dialog {
	margin: 1.5rem auto;
	max-height: calc(100vh - 3rem);
	display: flex;
}

.product-modal-content {
	width: 100%;
	max-height: calc(100vh - 3rem);
	display: flex;
	flex-direction: column;
	overflow: hidden;
}

.product-thumb {
	width: 64px;
	height: 44px;
	object-fit: cover;
}

.product-preview {
	max-height: 120px;
	max-width: 100%;
	object-fit: contain;
}
</style>