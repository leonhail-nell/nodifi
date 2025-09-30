import { EnumsCrm } from '@nodifi/types';
import { useNavigate } from 'react-router-dom';
import { NavigationBack, PageContainer, PageContent, PageHeader } from '../../../components';
import { useCurrentUser } from '../../../hooks';

export const SecurityIncidentReport = () => {
  const { data: currentUser } = useCurrentUser();
  const navigate = useNavigate();

  return (
    <PageContainer size="sm" disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label={'Back'}
          buttonProps={{ onClick: () => navigate(-1) }}
          hide={currentUser?.user?.defaultGroup?.crm === EnumsCrm.MyCRM}
        />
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
