import { useEffect } from 'react'
import { Container } from '@mui/material'
import { Introduction } from '../Components/Introduction'
import { Products } from '../Components/Products'

export default function Home() {
  useEffect(() => { document.title = 'Catálogo de Produtos' }, [])

  return (
    <Container>      
      <Introduction></Introduction>
      <Products></Products>
    </Container>
  )
}
