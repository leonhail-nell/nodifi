import { Alert, Divider, Stack, Typography } from '@mui/material';
import {
  EnablementDirectIntegrationsEnumsLenderSpecificForm,
  TypeOfEnablementDirectIntegrationsEnumsLenderSpecificForm,
} from '@nodifi/types';
import { ComponentType, useCallback, useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';
import { useGetDirectIntegration, useGetLenderSpecificData, useUpdateLenderSpecificData } from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { LenderSpecificFormHandleSubmit, LenderSpecificFormProps } from '../../../../types';
import { PageActions } from '../../../common/Page/PageActions.component';
import { PageContainer } from '../../../common/Page/PageContainer.component';
import { PageContent } from '../../../common/Page/PageContent.component';
import { PageHeader } from '../../../common/Page/PageHeader.component';
import { PageTitle } from '../../../common/Page/PageTitle.component';
import { SubmissionSummary } from '../SubmissionSummary.component';
import { PepperConsumerForm } from './PepperConsumerForm/PepperConsumerForm.component';

const LenderSpecificDataFormComponents: Record<
  TypeOfEnablementDirectIntegrationsEnumsLenderSpecificForm,
  ComponentType<LenderSpecificFormProps> | undefined
> = {
  [EnablementDirectIntegrationsEnumsLenderSpecificForm.PepperConsumer]: PepperConsumerForm,
} as const;

export const LenderSpecificDataPageContent = () => {
  const { application } = useParams();

  const { addNotification } = useNotifications();

  const { data: directIntegrationData, isSuccess: isDirectIntegrationSuccess } = useGetDirectIntegration(application);

  const { data: lenderSpecificData, isSuccess: isLenderSpecificDataSuccess } = useGetLenderSpecificData(application);

  const { mutate, isPending: isSavingChanges } = useUpdateLenderSpecificData();

  const [handleSubmit, setHandleSubmit] = useState<LenderSpecificFormHandleSubmit>();

  const setSubmissionHandler = useCallback(
    (handleSubmit: LenderSpecificFormHandleSubmit) => setHandleSubmit(() => handleSubmit),
    [setHandleSubmit]
  );

  const handleSaveChanges = useCallback(() => {
    if (!application || !handleSubmit) {
      console.error('The page cannot save changes as it is missing callback dependencies.');
      return;
    }

    handleSubmit(
      (data) => {
        mutate(
          {
            application,
            data,
          },
          {
            onSuccess: () =>
              addNotification({
                description: 'Lender-specific data saved.',
                severity: 'success',
              }),
            onError: () =>
              addNotification({
                description: 'Failed to save lender-specific data.',
                severity: 'error',
              }),
          }
        );
      },
      (errors) => console.error(errors)
    )();
  }, [application, mutate, handleSubmit, addNotification]);

  const LenderForm = useMemo(() => {
    return (
      directIntegrationData?.lenderSpecificForm &&
      LenderSpecificDataFormComponents[directIntegrationData?.lenderSpecificForm]
    );
  }, [directIntegrationData]);

  return (
    <PageContainer>
      <PageHeader mt={0}>
        <PageTitle title={'Lender Specific Data'} />
      </PageHeader>

      <PageContent
        spacing={3}
        flexGrow={1}
        isLoading={!isDirectIntegrationSuccess || !isLenderSpecificDataSuccess || !LenderForm}
      >
        <SubmissionSummary />
        <Divider />

        {LenderForm && <LenderForm setHandleSubmit={setSubmissionHandler} />}
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save Changes',
          onClick: handleSaveChanges,
          buttonProps: {
            variant: 'light',
            loading: isSavingChanges,
          },
        }}
        bottomContent={
          <>
            {isLenderSpecificDataSuccess && !!lenderSpecificData.validation.length && (
              <Alert severity="info">
                <Stack spacing={2}>
                  <Typography variant="body2">
                    Please note there are invalid fields which are required prior to submission:
                  </Typography>

                  <Stack>
                    {lenderSpecificData.validation.map((message, index) => (
                      <Typography key={index}>{message.message}</Typography>
                    ))}
                  </Stack>
                </Stack>
              </Alert>
            )}
          </>
        }
      />
    </PageContainer>
  );
};
