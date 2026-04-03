import { Box, Typography } from "@mui/material";

export function AuthDescription()
{
    return (
        <>
            <Box
                component="img"
                src="/password.png"
                alt="Acesso de segurança"
                sx={{ maxWidth: '70%', maxHeight: '60%', marginBottom: 4, objectFit: 'contain' }}
            />

            <Typography variant="h5" fontWeight={700} lineHeight={0} textAlign="center">
                Seu acesso personalizado
            </Typography>

            <Typography variant="body1" textAlign="center">
                Guardando as suas informações
            </Typography>
        </>
    )
}