import { useMutation, useQueryClient } from '@tanstack/react-query'
import api from '../lib/api'

interface CreateProductPayload {
  name: string
  description: string
  price: number
  image_url: string
  category_id: number | null
}

export function useCreateProduct() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: async (payload: CreateProductPayload) => {
      const { data } = await api.post('/products', payload)
      return data
    },
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['products'] })
    },
  })
}
