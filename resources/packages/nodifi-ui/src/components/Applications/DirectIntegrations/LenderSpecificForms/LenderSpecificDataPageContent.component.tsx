import ExpandMoreIcon from '@mui/icons-material/ExpandMore';
import { Accordion, AccordionDetails, AccordionSummary, Alert, Divider, Stack, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  EnablementDirectIntegrationsEnumsLenderSpecificForm,
  TypeOfEnablementDirectIntegrationsEnumsLenderSpecificForm,
} from '@nodifi/types';
import { ComponentType, useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  useGetDirectIntegration,
  useGetLenderSpecificData,
  useUpdateLenderSpecificData,
  useValidatedParams,
} from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { LenderSpecificFormProvider } from '../../../../providers/LenderSpecificFormProvider';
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
  const { application } = useValidatedParams(['application']);

  const { addNotification } = useNotifications();

  const navigate = useNavigate();

  const [hasRefetchedData, setHasRefetchedData] = useState(false);

  const [isNavigating, setIsNavigating] = useState(false);

  const { data: directIntegrationData, isSuccess: isDirectIntegrationSuccess } = useGetDirectIntegration(application);

  const {
    data: lenderSpecificData,
    isSuccess: isLenderSpecificDataSuccess,
    refetch: refetchLenderSpecificData,
  } = useGetLenderSpecificData(application);

  const { mutate, isPending: isSavingChanges } = useUpdateLenderSpecificData();

  const [handleSubmit, setHandleSubmit] = useState<LenderSpecificFormHandleSubmit>();

  const setSubmissionHandler = useCallback(
    (handleSubmit: LenderSpecificFormHandleSubmit) => setHandleSubmit(() => handleSubmit),
    [setHandleSubmit]
  );

  const displayValidation = useMemo(
    () => isLenderSpecificDataSuccess && hasRefetchedData && !!lenderSpecificData.validation.length,
    [isLenderSpecificDataSuccess, hasRefetchedData, lenderSpecificData]
  );

  const handleSaveChanges = useCallback(
    (onSuccess?: () => void) => {
      if (!handleSubmit) {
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
              onSuccess: () => {
                refetchLenderSpecificData().then(() => {
                  setHasRefetchedData(true);
                });

                addNotification({
                  description: 'Lender-specific data saved.',
                  severity: 'success',
                });

                onSuccess?.();
              },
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
    },
    [application, mutate, handleSubmit, addNotification, refetchLenderSpecificData]
  );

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

        {displayValidation && (
          <Alert
            severity="warning"
            sx={{
              '& .MuiAlert-icon': {
                mt: 1.5,
              },
              '& .MuiAlert-message': {
                width: '100%',
                overflow: 'hidden',
              },
            }}
          >
            <Accordion defaultExpanded disableGutters elevation={0} sx={{ backgroundColor: 'transparent' }}>
              <AccordionSummary expandIcon={<ExpandMoreIcon />} sx={{ p: 0 }}>
                <Typography variant="body2">
                  {lenderSpecificData?.validation.length && lenderSpecificData?.validation.length > 1
                    ? `Please note there are ${lenderSpecificData.validation.length} invalid fields which are required prior to submission.`
                    : 'Please note there is an invalid field which is required prior to submission.'}
                </Typography>
              </AccordionSummary>
              <AccordionDetails sx={{ p: 0, paddingBottom: 2, width: '100%' }}>
                {lenderSpecificData?.validation?.map((message, index) => (
                  <Typography key={index}>{message.message}</Typography>
                ))}
              </AccordionDetails>
            </Accordion>
          </Alert>
        )}

        <Divider />

        <LenderSpecificFormProvider displayValidation={displayValidation}>
          {LenderForm && <LenderForm setHandleSubmit={setSubmissionHandler} />}
        </LenderSpecificFormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          buttonProps: {
            loading: isSavingChanges || isNavigating,
          },
          onClick: () => {
            setIsNavigating(true);
            handleSaveChanges(() =>
              navigate(paths.applications.application.directIntegrations.lenderSubmission.href(application))
            );
          },
        }}
        tertiaryAction={{
          text: 'Back',
          buttonProps: {
            loading: isSavingChanges || isNavigating,
          },
          onClick: () => {
            setIsNavigating(true);
            handleSaveChanges(() =>
              navigate(paths.applications.application.directIntegrations.validation.href(application))
            );
          },
        }}
        secondaryAction={{
          text: 'Save Changes',
          onClick: () => handleSaveChanges(),
          buttonProps: {
            color: 'secondary',
            variant: 'light',
            loading: isSavingChanges || isNavigating,
          },
        }}
        bottomContent={
          <>
            {displayValidation && (
              <Alert severity="info">
                <Stack spacing={1}>
                  <Typography variant="body2">Your changes have been saved.</Typography>
                  <Typography>
                    {lenderSpecificData?.validation.length && lenderSpecificData?.validation.length > 1
                      ? `Please note there are ${lenderSpecificData.validation.length} invalid fields which are required prior to submission.`
                      : 'Please note there is an invalid field which is required prior to submission.'}
                  </Typography>
                </Stack>
              </Alert>
            )}
          </>
        }
      />
    </PageContainer>
  );
};
