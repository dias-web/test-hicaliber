<template>
    <div class="property-search">
        <h1>Property Search</h1>

        <el-form :inline="true" :model="filters" class="search-form" @submit.prevent="search">
            <el-form-item label="Name">
                <el-input v-model="filters.name" placeholder="e.g. Victoria" clearable />
            </el-form-item>

            <el-form-item label="Bedrooms">
                <el-select v-model="filters.bedrooms" placeholder="Any" clearable>
                    <el-option v-for="n in 6" :key="n" :label="n" :value="n" />
                </el-select>
            </el-form-item>

            <el-form-item label="Bathrooms">
                <el-select v-model="filters.bathrooms" placeholder="Any" clearable>
                    <el-option v-for="n in 4" :key="n" :label="n" :value="n" />
                </el-select>
            </el-form-item>

            <el-form-item label="Storeys">
                <el-select v-model="filters.storeys" placeholder="Any" clearable>
                    <el-option v-for="n in 3" :key="n" :label="n" :value="n" />
                </el-select>
            </el-form-item>

            <el-form-item label="Garages">
                <el-select v-model="filters.garages" placeholder="Any" clearable>
                    <el-option v-for="n in [0,1,2,3]" :key="n" :label="n" :value="n" />
                </el-select>
            </el-form-item>

            <el-form-item label="Price Min ($)">
                <el-input-number v-model="filters.price_min" :min="0" :step="50000" :controls="false" placeholder="Min" />
            </el-form-item>

            <el-form-item label="Price Max ($)">
                <el-input-number v-model="filters.price_max" :min="0" :step="50000" :controls="false" placeholder="Max" />
            </el-form-item>

            <el-form-item>
                <el-button type="primary" @click="search" :loading="loading">Search</el-button>
                <el-button @click="reset">Reset</el-button>
            </el-form-item>
        </el-form>

        <el-table
            v-loading="loading"
            :data="properties"
            stripe
            style="width: 100%"
            v-if="searched"
        >
            <el-table-column prop="name" label="Name" min-width="180" />
            <el-table-column prop="bedrooms" label="Bedrooms" width="120" align="center" />
            <el-table-column prop="bathrooms" label="Bathrooms" width="120" align="center" />
            <el-table-column prop="storeys" label="Storeys" width="120" align="center" />
            <el-table-column prop="garages" label="Garages" width="120" align="center" />
            <el-table-column label="Price" width="150" align="right">
                <template #default="{ row }">
                    ${{ Number(row.price).toLocaleString() }}
                </template>
            </el-table-column>
        </el-table>

        <el-empty v-if="searched && !loading && properties.length === 0" description="No properties found matching your criteria." />
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import axios from 'axios';

const loading = ref(false);
const searched = ref(false);
const properties = ref([]);

const filters = reactive({
    name: '',
    bedrooms: null,
    bathrooms: null,
    storeys: null,
    garages: null,
    price_min: null,
    price_max: null,
});

async function search() {
    loading.value = true;
    searched.value = true;

    const params = {};
    Object.entries(filters).forEach(([key, value]) => {
        if (value !== null && value !== '') {
            params[key] = value;
        }
    });

    try {
        const response = await axios.get('/api/properties', { params });
        properties.value = response.data;
    } catch (error) {
        console.error('Search failed:', error);
    } finally {
        loading.value = false;
    }
}

function reset() {
    filters.name = '';
    filters.bedrooms = null;
    filters.bathrooms = null;
    filters.storeys = null;
    filters.garages = null;
    filters.price_min = null;
    filters.price_max = null;
    properties.value = [];
    searched.value = false;
}
</script>

<style scoped>
.property-search {
    max-width: 1200px;
    margin: 0 auto;
    padding: 30px 20px;
}

h1 {
    margin-bottom: 24px;
    color: #303133;
}

.search-form {
    margin-bottom: 24px;
    padding: 20px;
    background: #f5f7fa;
    border-radius: 8px;
}
</style>