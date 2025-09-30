import Add from '@mui/icons-material/Add';
import { Button } from '@mui/material';
import { useCallback } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { CreditPapersTable, PageContainer, PageContent, PageContentActions } from '../../../../components';
import { useApplication, useCreateCreditPaper } from '../../../../hooks';
import { useNotifications } from '../../../../providers';

export const CreditPapers = () => {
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
    <PageContainer>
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
