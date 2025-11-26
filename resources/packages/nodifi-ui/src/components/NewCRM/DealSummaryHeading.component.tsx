import { Stack, Typography } from '@mui/material';

export const DealSummaryHeading = () => {
  const application = {
    name: 'John Smith and Jane Smith',
    applicantType: 'Individual Application',
    applicationType: 'for Personal Use',
    enquiry: 'ABC1234',
  };

  return (
    <Stack spacing={3} direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
      <Stack>
        <Typography variant={'h5'}>{application.name}</Typography>
        <Stack direction={'row'} spacing={1}>
          <Typography variant={'body2'} color={'textSecondary'}>
            {application.applicantType}
          </Typography>
          <Typography color={'textSecondary'}>{application.applicationType}</Typography>
        </Stack>
      </Stack>
      <Stack direction={'row'} spacing={1}>
        <Typography color={'textSecondary'}>Enquiry</Typography>
        <Typography variant={'body2'}>{application.enquiry}</Typography>
      </Stack>
    </Stack>
  );
};
