import { Add } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

export type PrimaryEntityRequiredPromptProps = {
  title?: string;
  description?: string;
  buttonText?: string;
  linkTo?: string;
};

export const PrimaryEntityRequiredPrompt = ({
  title = 'No Primary Entity Set',
  description = 'Please add a primary entity prior to completing the discovery step.',
  buttonText = 'Primary Entity',
  linkTo = '../../enquiry',
}: PrimaryEntityRequiredPromptProps) => {
  return (
    <Stack alignItems={'center'} spacing={2}>
      <Typography variant="h2">{title}</Typography>
      <Typography variant="body1" maxWidth={280} textAlign={'center'}>
        {description}
      </Typography>
      <Link to={linkTo}>
        <Button variant="contained" startIcon={<Add />} sx={{ maxWidth: 180 }}>
          {buttonText}
        </Button>
      </Link>
    </Stack>
  );
};
