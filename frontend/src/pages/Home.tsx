import { Container } from '@mui/material'
import { Introduction } from '../Components/Introduction'
import { Products } from '../Components/Products'

export default function Home() {
  return (
    <Container>      
      <Introduction></Introduction>
      <Products></Products>
    </Container>
  )
}
