import { Box, Button } from '@mui/material'
import { useLocation, useNavigate } from 'react-router-dom'

export default function AuthTabs() {
  const { pathname } = useLocation()
  const navigate = useNavigate()

  return (
    <Box sx={{ display: 'flex', gap: 1, mb: 4, background: 'white', p: 1, borderRadius: 5 }}>
      <Button
        fullWidth
        variant={pathname === '/login' ? 'contained' : 'text'}
        onClick={() => navigate('/login')}
        sx={{ borderRadius: 3, textTransform: 'none', px: 3 }}
        disableElevation
      >
        Entrar
      </Button>
      <Button
        fullWidth
        variant={pathname === '/register' ? 'contained' : 'text'}
        onClick={() => navigate('/register')}
        sx={{ borderRadius: 3, textTransform: 'none', px: 3 }}
        disableElevation
      >
        Criar conta
      </Button>
    </Box>
  )
}
