import { useMutation } from '@tanstack/react-query'
import { useNavigate } from 'react-router-dom'
import api from '../lib/api'
import useAuthStore from '../store/authStore'

interface RegisterPayload {
  name: string
  email: string
  password: string
  password_confirmation: string
}

export function useRegister() {
  const { setAuth } = useAuthStore()
  const navigate = useNavigate()

  return useMutation({
    mutationFn: async (payload: RegisterPayload) => {
      const { data } = await api.post('/register', payload)
      return data
    },
    onSuccess: (data) => {
      setAuth(data.data, data.data.token)
      navigate('/')
    },
  })
}
