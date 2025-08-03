import Add from '@mui/icons-material/Add';
import { Box, Divider, Stack, Typography } from '@mui/material';
import { useMemo } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import {
  ConsumerNoEntries,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReferenceItem,
} from '../../../components';
import { useReferences } from '../../../hooks';

export const ReferencesConsumerIndex = () => {
  const { application } = useParams();
  const { data: references, isSuccess: isReferencesSuccess } = useReferences(application || '');

  const navigate = useNavigate();

  const pageActions = useMemo(() => {
    return [
      {
        label: 'References',
        icon: Add,
        onClick: () => navigate(`/references/${application}/consumer/wizard`),
      },
    ];
  }, [navigate, application]);

  const noReferences = isReferencesSuccess ? references.length === 0 : true;

  return (
    <PageContainer size={'md'}>
      <PageHeader>
        <PageTitle title="References" actions={noReferences ? undefined : pageActions} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <Typography variant={'body1'} color={'text.secondary'}>
            For this application you will need to provide 2 personal references. They can be a friend or family member.
            However, they must not live with you, or with each other.
          </Typography>
          {isReferencesSuccess && references.length > 0 ? (
            <Box>
              <Stack divider={<Divider />} width={{ xs: '100%', sm: '50%' }}>
                {references.map((reference) => (
                  <Link key={reference.id} to={`/references/${application}/${reference.id}/consumer`}>
                    <ReferenceItem
                      name={reference.name}
                      title={reference.relationship || 'no title exists'}
                      company={reference.businessName}
                      addressOne={reference.address?.fullAddress}
                      addressTwo={reference.address?.fullAddress}
                      phone={reference.phone}
                    />
                  </Link>
                ))}
              </Stack>
            </Box>
          ) : (
            <ConsumerNoEntries
              title={'No References Added.'}
              description={
                'For this application you will need to provide 2 personal references. They can be a friend or family member. However, they must not live with you, or with each other.'
              }
              buttonLabel={'Reference'}
              onClick={() => navigate(`/references/${application}/consumer/wizard`)}
              sx={{ paddingTop: { xs: 27, sm: 2 } }}
            />
          )}
        </Stack>
      </PageContent>

      <PageActions primaryAction={{ text: 'Next - Summary', onClick: () => undefined }} />
    </PageContainer>
  );
};
export default ReferencesConsumerIndex;
