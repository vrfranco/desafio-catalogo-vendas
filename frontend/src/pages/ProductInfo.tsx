import { Box, Breadcrumbs, Card, CardContent, CardMedia, Link, Skeleton, Typography } from '@mui/material'
import { useNavigate, useParams } from 'react-router-dom'
import { useProduct } from '../hooks/useProduct'
import { Products } from '../Components/Products'
import { useEffect } from 'react'

export default function Product() {
  const { id } = useParams<{ id: string }>()
  const { data, isLoading, error } = useProduct(id)

  const navigate = useNavigate()  
  const product = data?.data

  useEffect(() => {
    if (error) navigate('/404')
  }, [error])

  useEffect(() => {
    if (product?.name) {
      document.title = `${product.name} — Catálogo de Produtos`
    }
  }, [product?.name])

  return (
    <>
      <Card elevation={0} sx={{
        backgroundColor: 'white',
        margin: '0 0 20px 0',
        padding: 0,
        display: 'flex'
      }}>

        {isLoading ? (
          <Skeleton variant="rectangular" width={450} height={460} sx={{margin: 2}} />
        ) : (
          <CardMedia
            component="img"
            sx={{ width: 450, height: 460, margin: 2, objectFit: 'cover' }}
            image={product?.image_url ?? 'https://picsum.photos/200/300'}
            title={product?.name}
          />
        )}

        <CardContent sx={{ padding: 3 }}>

          <Breadcrumbs aria-label="breadcrumb" sx={{ fontWeight: 400, fontSize: '.7rem', marginBottom: '8px', textTransform: 'uppercase' }}>
            <Link underline="hover" color="inherit" onClick={() => navigate('/')}>
              Voltar para a Página Inicial
            </Link>
            <Typography sx={{ color: 'text.primary', fontSize: '.7rem' }}>
              {isLoading ? <Skeleton width={80} /> : product?.category.name}
            </Typography>
          </Breadcrumbs>

          {isLoading ? (
            <Box>
              <Skeleton variant="text" width="80%" height={40} />
              <Skeleton variant="text" width="40%" height={50} sx={{ mt: 1 }} />
              <Skeleton variant="rectangular" width="100%" height={120} sx={{ mt: 2 }} />
            </Box>
          ) : (
            <>
              <Typography component="div" lineHeight={1.2} sx={{ fontWeight: 900, fontSize: '1.6rem' }}>
                {product?.name}
              </Typography>

              <Typography component="div" color="primary" sx={{ fontWeight: 900, fontSize: '2rem', margin: '5px 0' }}>
                R$ {Number(product?.price).toFixed(2)}
              </Typography>

              {product?.description && (
                <>
                  <Typography component="div" sx={{ fontWeight: 600, mt: 2, mb: 1 }}>
                    O que você precisa saber sobre este produto
                  </Typography>
                  <Typography component="div" color="text.secondary">
                    {product?.description}
                  </Typography>
                </>
              )}
            </>
          )}

        </CardContent>
      </Card>

      <Products category={product?.category} />
    </>
  )
}
