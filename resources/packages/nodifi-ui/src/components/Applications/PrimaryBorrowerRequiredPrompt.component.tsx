import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { Link } from 'react-router';

type PrimaryBorrowerRequiredPromptProps = {
  title?: string;
  description?: string;
  primaryButtonLink?: string;
  onButtonClick?: () => void;
};

export const PrimaryBorrowerRequiredPrompt = ({
  title = 'No Primary Borrower Set',
  description = 'Please add a primary borrower prior to continue.',
  primaryButtonLink,
  onButtonClick,
}: PrimaryBorrowerRequiredPromptProps) => {
  return (
    <Stack alignItems={'center'} spacing={2}>
      <Typography variant={'h2'}>{title}</Typography>
      <Typography maxWidth={280} textAlign={'center'}>
        {description}
      </Typography>
      <Stack direction={'row'} spacing={1}>
        {primaryButtonLink ? (
          <Button component={Link} to={primaryButtonLink} variant={'contained'} startIcon={<Add />}>
            Primary Borrower
          </Button>
        ) : (
          <Button variant={'contained'} startIcon={<Add />} onClick={onButtonClick}>
            Primary Borrower
          </Button>
        )}
      </Stack>
    </Stack>
  );
};
