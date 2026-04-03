import { useEffect, useState } from 'react'
import { Alert, Box, Button, CircularProgress, Grid, InputAdornment, TextField, Typography } from '@mui/material'
import EmailOutlinedIcon from '@mui/icons-material/EmailOutlined'
import LockOutlinedIcon from '@mui/icons-material/LockOutlined'
import AuthTabs from '../Components/AuthTabs'
import { AuthDescription } from '../Components/AuthDescription'
import { useLogin } from '../hooks/useLogin'
import { useNavigate } from 'react-router-dom'

export default function Login() {
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const { mutate: login, isPending, isError, error } = useLogin()
  const navigate = useNavigate();

  useEffect(() => { document.title = 'Entrar — Catálogo de Produtos' }, [])

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()
    login({ email, password })
  }

  return (
    <Grid container sx={{ minHeight: '100vh' }}>
      <Grid size={6} sx={{
        display: 'flex',
        flexDirection: 'column',
        justifyContent: 'center',
        px: 8,
      }}>
        <Typography variant="h4" fontWeight={700} gutterBottom sx={{textAlign: 'center'}}>
          Acesso de Segurança
        </Typography>

        <Typography variant="body1" color="text.secondary" mb={4} sx={{textAlign: 'center'}}>
          Digite as suas informações para acessar a sua conta
        </Typography>

        <AuthTabs />

        {isError && (
          <Alert severity="error" sx={{ mb: 2 }}>
            {(error as any)?.response?.data?.message ?? 'Credenciais inválidas.'}
          </Alert>
        )}

        <Box component="form" noValidate onSubmit={handleSubmit}>
          <TextField
            label="E-mail"
            type="email"
            fullWidth
            margin="normal"
            value={email}
            onChange={(e) => setEmail(e.target.value)}
            slotProps={{
              input: {
                startAdornment: (
                  <InputAdornment position="start">
                    <EmailOutlinedIcon fontSize="small" />
                  </InputAdornment>
                ),
              },
            }}
            sx={{ '& .MuiOutlinedInput-root': { borderRadius: 3 } }}
          />
          <TextField
            label="Senha"
            type="password"
            fullWidth
            margin="normal"
            value={password}
            onChange={(e) => setPassword(e.target.value)}
            slotProps={{
              input: {
                startAdornment: (
                  <InputAdornment position="start">
                    <LockOutlinedIcon fontSize="small" />
                  </InputAdornment>
                ),
              },
            }}
            sx={{ '& .MuiOutlinedInput-root': { borderRadius: 3 } }}
          />
          <Button
            type="submit"
            variant="contained"
            fullWidth
            size="large"
            disableElevation
            disabled={isPending}
            sx={{ mt: 3, borderRadius: 3 }}
          >
            {isPending ? <CircularProgress size={22} color="inherit" /> : 'Entrar'}
          </Button>

          <Button
            type="submit"
            variant="text"
            fullWidth
            size="large"
            disableElevation
            sx={{ mt: 3 }}
            onClick={() => navigate('/')}
          >
            Voltar a página inicial
          </Button>
        </Box>
      </Grid>

      <Grid size={6} sx={{
        backgroundColor: '#E0E7FF',
        display: { xs: 'none', md: 'flex' },
        flexDirection: 'column',
        alignItems: 'center',
        borderRadius: 5,
        justifyContent: 'center',
        gap: 2,
        marginTop: 4,
        marginBottom: 4,
      }}>
        <AuthDescription></AuthDescription>
      </Grid>
    </Grid>
  )
}
