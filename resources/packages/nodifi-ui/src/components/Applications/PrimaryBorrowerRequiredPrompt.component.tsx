import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { Link } from 'react-router';

type PrimaryBorrowerRequiredPromptProps = {
  title?: string;
  description?: string;
  showSecondaryButton?: boolean;
  primaryButtonLink?: string;
  secondaryButtonLink?: string;
};

export const PrimaryBorrowerRequiredPrompt = ({
  title = 'No Primary Borrower Set',
  description = 'Please add a primary borrower prior to continue.',
  showSecondaryButton = false,
  primaryButtonLink,
  secondaryButtonLink,
}: PrimaryBorrowerRequiredPromptProps) => {
  return (
    <Stack alignItems={'center'} spacing={2}>
      <Typography variant="h2">{title}</Typography>
      <Typography variant="body1" maxWidth={280} textAlign={'center'}>
        {description}
      </Typography>
      <Stack direction={'row'} spacing={1}>
        <Button component={Link} to={primaryButtonLink || ''} variant={'contained'} startIcon={<Add />}>
          Organisation
        </Button>

        {showSecondaryButton && (
          <Button component={Link} to={secondaryButtonLink || ''} variant={'contained'} startIcon={<Add />}>
            Individual
          </Button>
        )}
      </Stack>
    </Stack>
  );
};
