import Add from '@mui/icons-material/Add';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { ApplicationsList, PageContainer, PageContent, PageHeader, PageTitle, PageTitleProps } from '@nodifi/ui';
import { useMemo } from 'react';
import { useNavigate } from 'react-router-dom';

const ApplicationsPage = () => {
  const navigate = useNavigate();

  const pageActions = useMemo(
    (): PageTitleProps['actions'] => [
      {
        label: 'Application',
        icon: Add,
        onClick: () => navigate(paths.applications.create.href()),
      },
    ],
    [navigate]
  );

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Applications'} actions={pageActions} />
      </PageHeader>
      <PageContent>
        <ApplicationsList searchable statusChips />
      </PageContent>
    </PageContainer>
  );
};

export default ApplicationsPage;
