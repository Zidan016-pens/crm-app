import { ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'

export function useFilter<T extends Record<string, any>>(initial: T & {
  sort?: string
  direction?: 'asc' | 'desc'
}, routeName: string) {
  const filters = ref({
    sort: initial.sort || 'created_at',
    direction: initial.direction || 'desc',
    ...initial,
  })

  watch(filters, () => {
    const { sort, direction, ...actualFilters } = filters.value

    router.get(route(routeName), {
      filter: actualFilters,
      sort,
      direction,
    }, {
      preserveState: true,
      preserveScroll: true,
      replace: true,
    })
  }, { deep: true })

  return {
    filters
  }
}
