import { useQuery } from '@tanstack/react-query'
import api from '../lib/api'
import useAuthStore from '../store/authStore'

export function useCurrentUser() {
  const { isAuthenticated } = useAuthStore()

  return useQuery({
    queryKey: ['user'],
    queryFn: async () => {
      const { data } = await api.get('/user')
      return data
    },
    enabled: isAuthenticated,
  })
}
