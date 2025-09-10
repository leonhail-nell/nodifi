import { paths } from '@/routes/paths';
import { Stack, Typography } from '@mui/material';
import { NavigationBack, PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useNavigate, useParams } from 'react-router-dom';

const EditAssetsAndLiabilities = () => {
  const navigate = useNavigate();
  const { application: applicationId } = useParams();

  if (!applicationId) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader marginBottom={4}>
        <NavigationBack
          to={paths.applications.application.individual.assetsAndLiabilities.household.href(applicationId)}
          label={'Assets & Liabilities'}
        />

        <PageTitle title={'Edit Asset or Liability'} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2} marginTop={1}>
          <Typography variant={'h3'}>Assets and Liabilities</Typography>
          <Typography color={'textSecondary'}>Please update your assets and liabilities information.</Typography>
        </Stack>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => console.log('Update Assets or Liabilities clicked'),
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () =>
            navigate(paths.applications.application.individual.assetsAndLiabilities.household.href(applicationId)),
        }}
      />
    </PageContainer>
  );
};

export default EditAssetsAndLiabilities;
