import Add from '@mui/icons-material/Add';
import { Button } from '@mui/material';
import {
  CreditPapersTable,
  PageContainer,
  PageContent,
  PageContentActions,
  useApplication,
  useCreateCreditPaper,
  useNotifications,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const CreditPapers = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { application: applicationGuid } = useParams();
  const { data: application } = useApplication(applicationGuid);
  const { mutate: createCreditPaper } = useCreateCreditPaper();

  const handleCreateCreditPaper = useCallback(
    () =>
      createCreditPaper(
        {
          application: applicationGuid,
        },
        {
          onSuccess: (creditPaper) =>
            navigate(`../${application?.applicationFormType}/credit-papers/${creditPaper.id}/edit`),
          onError: () =>
            addNotification({
              title: 'Failed to create credit paper',
              severity: 'error',
            }),
        }
      ),
    [applicationGuid, application, addNotification, createCreditPaper, navigate]
  );

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageContent spacing={2} marginY={2}>
        <PageContentActions>
          <Button variant="contained" color="primary" startIcon={<Add />} onClick={handleCreateCreditPaper}>
            Credit Paper
          </Button>
        </PageContentActions>

        <CreditPapersTable />
      </PageContent>
    </PageContainer>
  );
};

export default CreditPapers;
