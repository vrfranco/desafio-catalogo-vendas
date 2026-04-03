import { useState } from 'react'
import {
  Alert,
  Button,
  CircularProgress,
  Dialog,
  DialogActions,
  DialogContent,
  DialogTitle,
  TextField,
} from '@mui/material'
import { useCreateCategory } from '../hooks/useCreateCategory'

interface CategoryFormDialogProps {
  open: boolean
  onClose: () => void
}

export default function CategoryFormDialog({ open, onClose }: CategoryFormDialogProps) {
  const [name, setName] = useState('')
  const { mutate: createCategory, isPending, isError, error, reset } = useCreateCategory()

  const handleClose = () => {
    setName('')
    reset()
    onClose()
  }

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()
    createCategory(name, {
      onSuccess: handleClose,
    })
  }

  return (
    <Dialog open={open} onClose={handleClose} fullWidth maxWidth="xs">
      <DialogTitle>Cadastrar Categoria</DialogTitle>

      <DialogContent>
        {isError && (
          <Alert severity="error" sx={{ mb: 2 }}>
            {(error as any)?.response?.data?.errors?.name?.[0]
              ?? (error as any)?.response?.data?.message
              ?? 'Erro ao cadastrar categoria.'}
          </Alert>
        )}

        <TextField
          component="form"
          label="Nome da categoria"
          fullWidth
          autoFocus
          margin="dense"
          value={name}
          onChange={(e) => setName(e.target.value)}
          sx={{ '& .MuiOutlinedInput-root': { borderRadius: 2 } }}
        />
      </DialogContent>

      <DialogActions sx={{ px: 3, pb: 2 }}>
        <Button onClick={handleClose} disabled={isPending}>Cancelar</Button>
        <Button
          variant="contained"
          disableElevation
          disabled={isPending || name.trim() === ''}
          onClick={handleSubmit as any}
        >
          {isPending ? <CircularProgress size={20} color="inherit" /> : 'Salvar'}
        </Button>
      </DialogActions>
    </Dialog>
  )
}
