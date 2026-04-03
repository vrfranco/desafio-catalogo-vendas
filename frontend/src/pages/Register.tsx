import { useEffect, useState } from 'react'
import { Alert, Box, Button, CircularProgress, Grid, InputAdornment, TextField, Typography } from '@mui/material'
import EmailOutlinedIcon from '@mui/icons-material/EmailOutlined'
import LockOutlinedIcon from '@mui/icons-material/LockOutlined'
import PersonOutlinedIcon from '@mui/icons-material/PersonOutlined'
import AuthTabs from '../Components/AuthTabs'
import { AuthDescription } from '../Components/AuthDescription'
import { useNavigate } from 'react-router-dom'
import { useRegister } from '../hooks/useRegister'

export default function Register() {
  const [name, setName] = useState('')
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [passwordConfirmed, setPasswordConfirmed] = useState('')
  const { mutate: register, isPending, isError, error } = useRegister()
  const navigate = useNavigate()

  useEffect(() => { document.title = 'Criar Conta — Catálogo de Produtos' }, [])

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()
    register({ name, email, password, password_confirmation: passwordConfirmed })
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
          Criar conta
        </Typography>
        <Typography variant="body1" color="text.secondary" mb={4} sx={{textAlign: 'center'}}>
          Preencha as informações abaixo para se cadastrar
        </Typography>

        <AuthTabs />

        {isError && (
          <Alert severity="error" sx={{ mb: 2 }}>
            {(error as any)?.response?.data?.message ?? 'Erro ao criar conta.'}
          </Alert>
        )}

        <Box component="form" noValidate onSubmit={handleSubmit}>
          <TextField
            label="Nome"
            type="text"
            fullWidth
            margin="normal"
            value={name}
            onChange={(e) => setName(e.target.value)}
            slotProps={{
              input: {
                startAdornment: (
                  <InputAdornment position="start">
                    <PersonOutlinedIcon fontSize="small" />
                  </InputAdornment>
                ),
              },
            }}
            sx={{ '& .MuiOutlinedInput-root': { borderRadius: 3 } }}
          />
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
          <TextField
            label="Confirmação"
            type="password"
            fullWidth
            margin="normal"
            value={passwordConfirmed}
            onChange={(e) => setPasswordConfirmed(e.target.value)}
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
            {isPending ? <CircularProgress size={22} color="inherit" /> : 'Cadastrar'}
          </Button>

          <Button
            variant="text"
            fullWidth
            size="large"
            sx={{ mt: 1 }}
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
