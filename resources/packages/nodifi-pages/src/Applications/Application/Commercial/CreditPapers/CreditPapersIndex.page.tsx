import Add from '@mui/icons-material/Add';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  CreditPapersTable,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  useCreateCreditPaper,
  useNotifications,
  useRoleTree,
} from '@nodifi/ui';
import { updateDocumentTitle } from '@nodifi/utils';
import { ReactElement, useMemo } from 'react';
import { Navigate, useNavigate, useParams } from 'react-router-dom';

const CreditPapersIndex = (): ReactElement => {
  const { application } = useParams();
  const { data, isFetching } = useRoleTree(application);
  const { mutate: createCreditPaper } = useCreateCreditPaper();
  const notification = useNotifications();
  const navigate = useNavigate();

  updateDocumentTitle('Credit Paper - Credit Papers');

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Credit Paper',
        onClick: () => {
          createCreditPaper(
            {
              application,
            },
            {
              onSuccess: (creditPaper) =>
                navigate(
                  paths.applications.application.commercial.creditPapers.creditPaper.edit.href(
                    application,
                    creditPaper.id
                  )
                ),
              onError: () =>
                notification.addNotification({
                  title: 'Failed to create credit paper',
                  severity: 'error',
                }),
            }
          );
        },
        icon: Add,
      },
    ];
  }, [application, createCreditPaper, navigate, notification]);

  if (isFetching) {
    return <PageLoader isLoading={true} />;
  }

  if (data?.structures.length === 0) {
    return <Navigate to={paths.applications.application.commercial.creditPapers.noPrimaryEntity.href(application)} />;
  }

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Credit Papers'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <CreditPapersTable />
      </PageContent>

      <PageActions
        tertiaryAction={{
          text: 'Back',
          buttonProps: {
            variant: 'light',
          },
          onClick: () => navigate(paths.applications.application.commercial.scenarios.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default CreditPapersIndex;
