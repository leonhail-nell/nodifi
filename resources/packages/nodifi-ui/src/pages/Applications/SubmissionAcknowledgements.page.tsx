import { zodResolver } from '@hookform/resolvers/zod';
import {
  Alert,
  AlertTitle,
  Button,
  FormControlLabel,
  List,
  ListItem,
  ListItemText,
  Stack,
  Typography,
} from '@mui/material';
import { ReactElement, useCallback, useMemo } from 'react';
import { FormProvider, useFieldArray, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { CheckboxField, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '../../components';
import { LendersWithoutFlow } from '../../constants';
import { useApplication, useCreateSubmissionAcknowledgements, useSubmitToLender } from '../../hooks';
import { useNotifications } from '../../providers';
import { SubmissionAcknowledgementSchemaType, submissionAcknowledgementSchema } from '../../schemas';

type SubmissionAcknowledgementsProps = {
  submissionAcknowledgements?: App.Enablement.Data.TermData[];
  submissionErrors?: {
    credentials?: string[];
    submissions?: string[];
  };
};

export const SubmissionAcknowledgements = ({
  submissionAcknowledgements,
  submissionErrors,
}: SubmissionAcknowledgementsProps): ReactElement => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const { mutate: createSubmissionAcknowledgements } = useCreateSubmissionAcknowledgements();
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { mutate: submitToLender, isLoading: isSubmittingToLender } = useSubmitToLender();

  const methods = useForm<SubmissionAcknowledgementSchemaType>({
    resolver: zodResolver(submissionAcknowledgementSchema),
    defaultValues: {
      acknowledgements: submissionAcknowledgements
        ? submissionAcknowledgements.map((acknowledgement: App.Enablement.Data.TermData) => ({
            id: acknowledgement.id,
            content: acknowledgement.content,
            slug: acknowledgement.slug,
            checked: false,
          }))
        : [],
    },
    mode: 'onBlur',
  });

  const { handleSubmit, watch, control } = methods;

  const { fields: acknowledgements } = useFieldArray({
    control,
    name: 'acknowledgements',
  });

  const submissionAcknowledgementsValues = watch('acknowledgements');

  const shouldNotRedirectToLenderFlow = useMemo(() => {
    return LendersWithoutFlow.includes(applicationData?.loan?.lender?.slug ?? '');
  }, [applicationData?.loan?.lender?.slug]);

  const handleSave = useCallback(
    (data: SubmissionAcknowledgementSchemaType) => {
      if (!application) {
        addNotification({
          severity: 'error',
          title: 'Failed to submit application.',
        });
        return;
      }

      createSubmissionAcknowledgements(
        {
          application,
          terms: data.acknowledgements.map((acknowledgement) => acknowledgement.id),
        },
        {
          onSuccess: () => {
            if (shouldNotRedirectToLenderFlow) {
              submitToLender(
                {
                  application,
                },
                {
                  onSuccess: () => {
                    addNotification({
                      title: 'Details submitted to lender successfully!',
                      severity: 'success',
                    });
                    navigate(`/v2/applications/${application}/loan-details`);
                  },
                  onError: () => {
                    addNotification({
                      title: 'Failed to submit details to lender.',
                      severity: 'error',
                    });
                    navigate(`/v2/applications/${application}/loan-details`);
                  },
                }
              );
            } else {
              addNotification({
                severity: 'success',
                title: 'Redirecting to submission.',
              });

              navigate(`/v2/applications/${application}/submit-via-api`);
            }
          },
          onError: () => {
            addNotification({
              severity: 'error',
              title: 'Failed to submit application.',
            });
          },
        }
      );
    },
    [
      createSubmissionAcknowledgements,
      shouldNotRedirectToLenderFlow,
      submitToLender,
      application,
      addNotification,
      navigate,
    ]
  );
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Application Summary"
          buttonProps={{ onClick: () => navigate(`/v2/applications/${application}/loan-details`) }}
        />
        <PageTitle title={'Submit to Lender via API'} />
      </PageHeader>

      <PageContent height={'100%'}>
        {submissionErrors ? (
          <Alert severity="warning" sx={{ width: '100%' }}>
            <AlertTitle sx={{ fontSize: 16 }} color={'inherit'}>
              The following items are preventing submission via API
            </AlertTitle>
            <List sx={{ pl: 3, py: 0 }}>
              {submissionErrors?.credentials &&
                submissionErrors?.credentials.map((error, index) => (
                  <ListItem key={index} sx={{ display: 'list-item', listStyleType: 'disc', p: 0 }}>
                    <ListItemText>
                      <Typography>{error}</Typography>
                    </ListItemText>
                  </ListItem>
                ))}
              {submissionErrors?.submissions &&
                submissionErrors?.submissions.map((error, index) => (
                  <ListItem key={index} sx={{ display: 'list-item', listStyleType: 'disc', p: 0 }}>
                    <ListItemText>
                      <Typography>{error}</Typography>
                    </ListItemText>
                  </ListItem>
                ))}
            </List>
          </Alert>
        ) : (
          <Stack>
            <Typography variant="h4">Submission Acknowledgements</Typography>
            <FormProvider {...methods}>
              <Stack p={2}>
                {acknowledgements.map((acknowledgement, index) => (
                  <FormControlLabel
                    key={acknowledgement.id}
                    label={acknowledgement.content}
                    control={<CheckboxField control={control} name={`acknowledgements.${index}.checked`} />}
                  />
                ))}
              </Stack>
            </FormProvider>
            <Stack spacing={2} direction={'row'} justifyContent="flex-end">
              <Button
                variant="contained"
                disabled={
                  !submissionAcknowledgementsValues.every((acknowledgement) => acknowledgement.checked) ||
                  isSubmittingToLender
                }
                onClick={() => handleSubmit(handleSave, (errors) => console.error('Form errors: ', errors))()}
              >
                Submit Application
              </Button>
            </Stack>
          </Stack>
        )}
      </PageContent>
    </PageContainer>
  );
};
