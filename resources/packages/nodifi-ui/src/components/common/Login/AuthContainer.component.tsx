import { Box, Stack, Typography } from '@mui/material';
import { ReactNode } from 'react';
import { Link } from 'react-router-dom';

type AuthContainerProps = {
  backToLoginPath?: string;
  children: ReactNode;
  brandLogo?: string;
};

export const AuthContainer = ({ backToLoginPath, children, brandLogo }: AuthContainerProps) => {
  return (
    <Stack spacing={2} maxWidth={600} width={'100%'}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Stack direction={'row'} justifyContent={'space-between'} width={'100%'} marginBottom={2}>
          <Box
            sx={{
              height: 80,
              maxWidth: {
                sm: '50%',
                xs: '80%',
              },
              display: 'flex',
              alignItems: 'flex-end',
              justifyContent: 'flex-start',
            }}
          >
            {brandLogo && (
              <Box
                component={'img'}
                sx={{
                  maxWidth: '100%',
                  maxHeight: '100%',
                }}
                src={brandLogo}
                alt="brand logo"
              />
            )}
          </Box>

          {backToLoginPath && (
            <Link to={backToLoginPath}>
              <Typography>Back To Login</Typography>
            </Link>
          )}
        </Stack>
      </Stack>

      {children}
    </Stack>
  );
};
