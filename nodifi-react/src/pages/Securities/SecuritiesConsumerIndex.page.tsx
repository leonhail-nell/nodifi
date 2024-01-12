import { PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { useSecurities } from '@/hooks';
import { Add } from '@mui/icons-material';
import { Button, Divider, Stack, Typography } from '@mui/material';
import { Link, useParams } from 'react-router-dom';

export const SecuritiesConsumerIndex = () => {
  const { application } = useParams();
  const { data: securities, isSuccess: isSecuritiesSuccess } = useSecurities(application || '');

  const NoSecurities = () => {
    return (
      <Stack spacing={1}>
        <Typography variant={'h3'}>No Securities</Typography>
        <Typography>Please add the securities being purchased for the asset loan.</Typography>
      </Stack>
    );
  };

  return (
    <PageContainer size="md">
      <PageHeader>
        <PageTitle title="Securities" />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          {isSecuritiesSuccess && securities.length > 0 && (
            <Typography>Please add the securities being purchased for the asset loan.</Typography>
          )}

          <Stack spacing={2}>
            {isSecuritiesSuccess && securities.length > 0 ? (
              <Stack divider={<Divider />}>
                {securities.map((security) => (
                  <Link key={security.id} to={`/securities/${application}/${security.id}/consumer`}>
                    <Stack padding={2} direction={'row'} justifyContent={'space-between'}>
                      <Typography>
                        {security.condition} {security.yearOfManufacture} {security.make} {security.model}
                      </Typography>
                      <Typography>{security.requiredLoanAmount?.currency}</Typography>
                    </Stack>
                  </Link>
                ))}
              </Stack>
            ) : (
              <NoSecurities />
            )}
          </Stack>

          <Stack direction={'row'} paddingX={isSecuritiesSuccess && securities.length > 0 ? 2 : 0}>
            <Link to={`/securities/${application}/consumer/wizard`}>
              <Button variant={'contained'} startIcon={<Add />}>
                Security
              </Button>
            </Link>
          </Stack>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
