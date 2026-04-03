import { useMutation } from '@tanstack/react-query'
import { useNavigate } from 'react-router-dom'
import api from '../lib/api'
import useAuthStore from '../store/authStore'

interface LoginPayload {
  email: string
  password: string
}

export function useLogin() {
  const { setAuth } = useAuthStore()
  const navigate = useNavigate()

  return useMutation({
    mutationFn: async (payload: LoginPayload) => {
      const { data } = await api.post('/login', payload)
      return data
    },
    onSuccess: (data) => {
      setAuth(data.data, data.data.token)
      navigate('/')
    },
  })
}
