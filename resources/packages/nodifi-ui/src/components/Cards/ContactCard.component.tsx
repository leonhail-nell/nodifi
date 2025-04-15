import { Box, Card, Stack, Typography } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';
import { Link } from 'react-router-dom';

interface ContactCardProps extends ComponentPropsWithoutRef<typeof Card> {
  name: string;
  team?: string;
  role?: string;
  email?: string;
  phone: string | null;
  image?: string;
}

export const ContactCard = ({ name, role, email, phone, image, elevation = 0, ...rest }: ContactCardProps) => {
  return (
    <Card elevation={elevation} {...rest}>
      <Stack direction="row" spacing={2}>
        <Box
          component="img"
          sx={(theme) => ({
            maxWidth: '128px',
            maxHeight: '128px',
            justifySelf: 'center',
            border: `1px solid ${theme.palette.grey[300]}`,
          })}
          src={image}
          alt={name}
        />
        <Stack>
          <Typography variant="h6">{name}</Typography>
          <Typography variant="small" mb={1}>
            {role}
          </Typography>
          <Link to={`mailto:${email}`}>
            <Typography variant="body2">{email}</Typography>
          </Link>
          <Link to={`tel:${email}`}>
            <Typography color={'text.secondary'}>{phone}</Typography>
          </Link>
        </Stack>
      </Stack>
    </Card>
  );
};
