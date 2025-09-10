import { paths } from '@/routes/paths';
import { Stack, Typography } from '@mui/material';
import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle, useApplication } from '@nodifi/ui';
import { useParams } from 'react-router-dom';

export const BusinessApplicationHome = () => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);

  if (!applicationData || !application) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader marginBottom={4}>
        <NavigationBack to={paths.applications.href()} />

        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <PageTitle title={'Application'} />

          <Typography variant={'small'} sx={(theme) => ({ color: theme.palette.text.secondary })}>
            {applicationData.guid}
          </Typography>
        </Stack>
      </PageHeader>

      <PageContent>business application has not been implemented</PageContent>
    </PageContainer>
  );
};
