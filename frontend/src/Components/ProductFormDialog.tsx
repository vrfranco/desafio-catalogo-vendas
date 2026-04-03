import { useState } from 'react'
import {
  Alert,
  Button,
  CircularProgress,
  Dialog,
  DialogActions,
  DialogContent,
  DialogTitle,
  FormControl,
  InputLabel,
  MenuItem,
  Select,
  TextField,
} from '@mui/material'
import { useCreateProduct } from '../hooks/useCreateProduct'
import { useCategories } from '../hooks/useCategories'

interface ProductFormDialogProps {
  open: boolean
  onClose: () => void
}

const initialState = {
  name: '',
  description: '',
  price: '',
  image_url: '',
  category_id: '',
}

export default function ProductFormDialog({ open, onClose }: ProductFormDialogProps) {
  const [form, setForm] = useState(initialState)
  const { mutate: createProduct, isPending, isError, error, reset } = useCreateProduct()
  const { data: categoriesData } = useCategories()

  const categories = categoriesData?.data ?? []

  const handleChange = (field: string, value: string) => {
    setForm((prev) => ({ ...prev, [field]: value }))
  }

  const handleClose = () => {
    setForm(initialState)
    reset()
    onClose()
  }

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()
    createProduct(
      {
        name:        form.name,
        description: form.description,
        price:       parseFloat(form.price),
        image_url:   form.image_url,
        category_id: form.category_id ? parseInt(form.category_id) : null,
      },
      { onSuccess: handleClose },
    )
  }

  const fieldSx = { '& .MuiOutlinedInput-root': { borderRadius: 2 } }

  return (
    <Dialog open={open} onClose={handleClose} fullWidth maxWidth="sm">
      <DialogTitle>Cadastrar Produto</DialogTitle>

      <DialogContent>
        {isError && (
          <Alert severity="error" sx={{ mb: 2 }}>
            {(error as any)?.response?.data?.message ?? 'Erro ao cadastrar produto.'}
          </Alert>
        )}

        <TextField
          label="Nome"
          fullWidth
          autoFocus
          margin="dense"
          value={form.name}
          onChange={(e) => handleChange('name', e.target.value)}
          sx={fieldSx}
        />

        <TextField
          label="Descrição"
          fullWidth
          multiline
          rows={3}
          margin="dense"
          value={form.description}
          onChange={(e) => handleChange('description', e.target.value)}
          sx={fieldSx}
        />

        <TextField
          label="Preço"
          fullWidth
          margin="dense"
          type="number"
          slotProps={{ htmlInput: { min: 0, step: '0.01' } }}
          value={form.price}
          onChange={(e) => handleChange('price', e.target.value)}
          sx={fieldSx}
        />

        <TextField
          label="URL da imagem"
          fullWidth
          margin="dense"
          value={form.image_url}
          onChange={(e) => handleChange('image_url', e.target.value)}
          sx={fieldSx}
        />

        <FormControl fullWidth margin="dense" sx={fieldSx}>
          <InputLabel>Categoria</InputLabel>
          <Select
            label="Categoria"
            value={form.category_id}
            onChange={(e) => handleChange('category_id', e.target.value)}
            sx={{ borderRadius: 2 }}
          >
            <MenuItem value="">Sem categoria</MenuItem>
            {categories.map((cat: any) => (
              <MenuItem key={cat.id} value={String(cat.id)}>
                {cat.name}
              </MenuItem>
            ))}
          </Select>
        </FormControl>
      </DialogContent>

      <DialogActions sx={{ px: 3, pb: 2 }}>
        <Button onClick={handleClose} disabled={isPending}>Cancelar</Button>
        <Button
          variant="contained"
          disableElevation
          disabled={isPending || form.name.trim() === '' || form.price === ''}
          onClick={handleSubmit as any}
        >
          {isPending ? <CircularProgress size={20} color="inherit" /> : 'Salvar'}
        </Button>
      </DialogActions>
    </Dialog>
  )
}
