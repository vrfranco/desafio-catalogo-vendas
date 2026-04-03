import { Box, Container } from '@mui/material'
import type { ReactNode } from 'react'
import { useLocation } from 'react-router-dom'
import { Header } from './Header'

interface LayoutProps {
  children: ReactNode
}

const ROUTES_WITHOUT_HEADER = ['/login', '/register']

export default function Layout({ children }: LayoutProps) {
  const { pathname } = useLocation()
  const showHeader = !ROUTES_WITHOUT_HEADER.includes(pathname)

  return (
    <Container>
      {showHeader && <Header />}
      <Box component="main">
        {children}
      </Box>
    </Container>
  )
}
