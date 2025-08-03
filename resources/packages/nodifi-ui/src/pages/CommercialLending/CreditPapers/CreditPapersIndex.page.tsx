import Add from '@mui/icons-material/Add';
import { ReactElement, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { CreditPapersTable, PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '../../../components';
import { useCreateCreditPaper } from '../../../hooks';
import { useNotifications } from '../../../providers';

export const CreditPapersIndex = (): ReactElement => {
  const { application } = useParams();
  const { mutate: createCreditPaper } = useCreateCreditPaper();

  const notification = useNotifications();
  const navigate = useNavigate();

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
              onSuccess: (creditPaper) => navigate(`./${creditPaper.id}/edit`),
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

  return (
    <PageContainer size="lg" disableGutters={false}>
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
          onClick: () => navigate('../scenarios'),
        }}
      />
    </PageContainer>
  );
};
export default CreditPapersIndex;
