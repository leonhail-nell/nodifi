import Add from '@mui/icons-material/Add';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  FeasibilityTable,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleProps,
  useRoleTree,
} from '@nodifi/ui';
import { updateDocumentTitle } from '@nodifi/utils';
import { ReactElement, useMemo } from 'react';
import { Navigate, useNavigate, useParams } from 'react-router-dom';

const FeasibilityIndex = (): ReactElement => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { data, isFetching } = useRoleTree(application);

  updateDocumentTitle('Credit Paper - Feasibility');

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Tool',
        icon: Add,
        onClick: () => navigate(paths.applications.application.commercial.feasibility.tools.href(application)),
      },
    ];
  }, [navigate, application]);

  if (isFetching) {
    return <PageLoader isLoading={true} />;
  }

  if (data?.structures.length === 0) {
    return <Navigate to={paths.applications.application.commercial.feasibility.noPrimaryEntity.href(application)} />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Feasibility'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <FeasibilityTable />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(paths.applications.application.commercial.scenarios.href(application)),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate(paths.applications.application.commercial.discovery.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default FeasibilityIndex;
