<template>
  <div class="flex flex-wrap gap-2 mb-4">
    <input
      v-model="filters.search"
      @keydown.enter="applyFilter"
      placeholder="Search..."
      class="border p-2 rounded"
    />

    <select v-model="filters.sort" @change="applyFilter" class="border p-2 rounded">
      <option disabled value="">Sort by</option>
      <option v-for="option in sortFields" :key="option.value" :value="option.value">
        {{ option.label }}
      </option>
    </select>

    <select v-model="filters.direction" @change="applyFilter" class="border p-2 rounded">
      <option value="asc">ASC</option>
      <option value="desc">DESC</option>
    </select>

    <select v-model="filters.filter.is_active" @change="applyFilter" class="border p-2 rounded">
      <option disabled value="">Filter Active</option>
      <option :value="true">Active</option>
      <option :value="false">Inactive</option>
    </select>
  </div>
</template>

<script setup lang="ts">
const props = defineProps<{
  filters: any
  applyFilter: () => void
  sortFields: { label: string; value: string }[]
}>()
</script>
