import { useQuery } from '@tanstack/react-query'
import api from '../lib/api'
import useProductStore from '../store/productStore'

export function useProducts() {
  const { filters } = useProductStore()

  return useQuery({
    queryKey: ['products', filters],
    queryFn: async () => {
      const { data } = await api.get('/products', {
        params: {
          search:      filters.search || undefined,
          order:       filters.order,
          category:    filters.category || undefined,
          per_page:    filters.per_page,
          page:        filters.page,
        },
      })
      return data
    },
  })
}
