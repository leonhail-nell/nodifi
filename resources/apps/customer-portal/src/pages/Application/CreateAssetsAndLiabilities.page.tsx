import { paths } from '@/routes/paths';
import { Stack, Typography } from '@mui/material';
import { NavigationBack, PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useNavigate, useParams } from 'react-router-dom';

const CreateAssetsAndLiabilities = () => {
  const navigate = useNavigate();
  const { application } = useParams();

  if (!application) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader marginBottom={4}>
        <NavigationBack
          to={paths.applications.application.individual.assetsAndLiabilities.household.href(application)}
          label={'Assets & Liabilities'}
        />

        <PageTitle title={'Add Asset or Liability'} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2} marginTop={1}>
          <Typography variant={'h3'}>Assets and Liabilities</Typography>
          <Typography color={'textSecondary'}>Please provide your assets and liabilities information.</Typography>
        </Stack>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => console.log('Create Assets or Liabilities clicked'),
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () =>
            navigate(paths.applications.application.individual.assetsAndLiabilities.household.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default CreateAssetsAndLiabilities;
