import { ConsumerNoEntries, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { useSecurities } from '@/hooks';
import { Divider, Stack, Typography } from '@mui/material';
import { Link, useNavigate, useParams } from 'react-router-dom';

export const SecuritiesConsumerIndex = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { data: securities, isSuccess: isSecuritiesSuccess } = useSecurities(application || '');

  return (
    <PageContainer size="md">
      <PageHeader>
        <PageTitle title="Securities" />
      </PageHeader>

      <PageContent>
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
            <ConsumerNoEntries
              title="No Securities Added."
              description="Please add the securities being purchased for the asset loan."
              buttonLabel="Security"
              onClick={() => navigate(`/securities/${application}/consumer/wizard`)}
              sx={{ paddingTop: { xs: 27 } }}
            />
          )}
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
