import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleMeta,
  SecurityIncidentReportIframe,
  useCurrentUser,
} from '@nodifi/ui';
import { useNavigate } from 'react-router-dom';

const SecurityIncidentReportPage = () => {
  const { isMyCRM } = useCurrentUser();
  const navigate = useNavigate();

  return (
    <PageContainer size="sm" disableGutters={false}>
      <PageHeader>
        <PageTitleMeta>
          <title>{`Security Incident Reporting Form`}</title>
        </PageTitleMeta>
        <NavigationBack label={'Back'} buttonProps={{ onClick: () => navigate(-1) }} hide={isMyCRM} />
      </PageHeader>
      <PageContent alignItems={'center'}>
        <SecurityIncidentReportIframe />
      </PageContent>
    </PageContainer>
  );
};

export default SecurityIncidentReportPage;
