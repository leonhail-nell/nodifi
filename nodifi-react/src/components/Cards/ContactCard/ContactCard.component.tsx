import { ContactCardProps } from '@/components';
import { Box, Card, Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

export const ContactCard = ({ name, team, role, email, phone, image, elevation = 0, ...rest }: ContactCardProps) => {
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
          <Typography>{team}</Typography>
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
