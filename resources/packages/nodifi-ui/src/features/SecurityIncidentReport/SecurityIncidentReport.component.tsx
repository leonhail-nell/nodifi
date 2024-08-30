import { NavigationBack, PageContainer, PageContent, PageHeader } from '@/components';
import { NodifiIntegrations } from '@/constants';
import { useEmbed } from '@/hooks';
import { Stack } from '@mui/material';
import { useNavigate } from 'react-router-dom';

export const SecurityIncidentReport = () => {
  const { isContext } = useEmbed();
  const navigate = useNavigate();

  return (
    <PageContainer size="sm" disableGutters={false}>
      <PageHeader>
        {isContext(NodifiIntegrations.salesforce) && (
          <Stack alignItems={'start'} width={'100%'}>
            <NavigationBack label="Back" buttonProps={{ onClick: () => navigate(-1) }} />
          </Stack>
        )}
      </PageHeader>
      <PageContent alignItems={'center'}>
        <iframe
          src="https://forms.clickup.com/36826178/f/133v22-90922/8KO5CAYLZCG6F4GDL4"
          style={{
            width: '590px',
            height: '1500px',
            border: 'none',
            display: 'block',
          }}
        ></iframe>
      </PageContent>
    </PageContainer>
  );
};
