import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, AlertTitle, Divider, Stack, Typography } from '@mui/material';
import { EnumsApplicationsRoleType } from '@nodifi/types';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { BaseDrawerSizes, Modal } from '../../../constants';
import {
  useBusinesses,
  useCreateDocumentCollectionRequests,
  useGetDocumentCollectionRequests,
  useModal,
  usePeople,
  useUpdateDocumentCollectionRequests,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { documentCollectionRequestsFormSchema, DocumentCollectionRequestsFormSchemaType } from '../../../schemas';
import { DocumentCollectionSendToOptionsType } from '../../../types';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { DocumentCollectionRequestConfiguration } from './DocumentCollectionRequestConfiguration.component';
import { DocumentCollectionRequestsExistingRequests } from './DocumentCollectionRequestsExistingRequests.component';
import { DocumentCollectionRequestsRecipientField } from './DocumentCollectionRequestsRecipientField.component';

export const DocumentCollectionRequestsDrawer = () => {
  const { application } = useParams();
  const [, close, isOpen] = useModal(Modal.DocumentCollectionRequestsDrawer);
  const { data: recipientData } = useGetDocumentCollectionRequests(application, isOpen);
  const { data: entitiesData, isSuccess: isSuccessEntitiesData } = useBusinesses(application, {
    throwOnError: true,
    enabled: isOpen,
  });
  const { data: individualsData, isSuccess: isSuccessIndividualsData } = usePeople(application, {
    throwOnError: true,
    enabled: isOpen,
  });
  const {
    mutate: createDocumentCollectionRequests,
    isPending: isLoadingCreateDocumentCollectionRequests,
    error: createDocumentCollectionRequestsError,
    reset: resetCreateDocumentCollectionRequests,
  } = useCreateDocumentCollectionRequests();
  const {
    mutate: updateDocumentCollectionRequests,
    isPending: isLoadingUpdateDocumentCollectionRequests,
    error: updateDocumentCollectionRequestsError,
    reset: resetUpdateDocumentCollectionRequests,
  } = useUpdateDocumentCollectionRequests();
  const [tabValue, setCurrentTab] = useState('');
  const { addNotification } = useNotifications();

  const methods = useForm<DocumentCollectionRequestsFormSchemaType>({
    defaultValues: {
      recipient: '',
      subjects: [],
    },
    resolver: zodResolver(documentCollectionRequestsFormSchema),
    mode: 'onBlur',
    ...(isSuccessEntitiesData &&
      isSuccessIndividualsData && {
        values: {
          recipient: '',
          isExternal: false,
          sendToPhone: false,
          subjects: [
            ...individualsData.map((subject) => ({
              id: subject.id,
              name: subject.name,
              type: EnumsApplicationsRoleType.Person,
              requestedDocuments: [],
            })),
            ...(entitiesData.length ? entitiesData : []).map((subject) => ({
              id: subject.id,
              name: subject.name,
              type: EnumsApplicationsRoleType.Business,
              requestedDocuments: [],
            })),
          ],
        },
      }),
  });

  const {
    handleSubmit,
    control,
    setValue,
    reset,
    formState: { isValid },
  } = methods;

  const [recipientValue, isExternalValue, subjectsValue] = useWatch({
    control,
    name: ['recipient', 'isExternal', 'subjects'],
  });

  const sendToOptions = useMemo(
    () =>
      recipientData?.reduce<DocumentCollectionSendToOptionsType[]>((acc, person) => {
        if (!person.phone && !person.email) {
          acc.push(person);
          return acc;
        }
        if (person.id === person.name) {
          acc.push({
            ...person,
            id: person.id,
            name: 'Other',
            email: person.email,
            phone: person.phone,
          });
          return acc;
        }
        if (person.email) {
          acc.push({
            ...person,
            name: person.name,
            email: person.email,
            phone: undefined,
          });
        }
        if (person.phone) {
          acc.push({
            ...person,
            name: person.name,
            phone: person.phone,
            email: undefined,
          });
        }

        return acc;
      }, []),
    [recipientData]
  );

  const selectedRecipient = useMemo(
    () => (recipientValue ? (recipientData?.find((recipient) => recipient.id === recipientValue) ?? null) : null),
    [recipientValue, recipientData]
  );

  const selectedExistingRequest = useMemo(() => selectedRecipient?.existingRequest ?? null, [selectedRecipient]);

  const isConfigurationFilled = useMemo(
    () => subjectsValue.some((subject) => subject.requestedDocuments.length > 0),
    [subjectsValue]
  );

  const isOperationLoading = useMemo(
    () => isLoadingUpdateDocumentCollectionRequests || isLoadingCreateDocumentCollectionRequests,
    [isLoadingUpdateDocumentCollectionRequests, isLoadingCreateDocumentCollectionRequests]
  );

  const hasRequestedDocuments = useCallback(
    (id: string) => (subjectsValue.find((subject) => subject.id === id)?.requestedDocuments.length ?? 0) > 0,
    [subjectsValue]
  );

  const handleClose = useCallback(() => {
    close();
    reset();
    resetCreateDocumentCollectionRequests();
    resetUpdateDocumentCollectionRequests();
  }, [reset, close, resetCreateDocumentCollectionRequests, resetUpdateDocumentCollectionRequests]);

  const handleSendRequest = useCallback(() => {
    handleSubmit(
      (data) => {
        createDocumentCollectionRequests(
          {
            application,
            data,
          },
          {
            onSuccess: () => {
              addNotification({
                severity: 'success',
                title: `Client document request sent.`,
              });
              handleClose();
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, application, addNotification, handleClose, createDocumentCollectionRequests]);

  const handleUpdateRequest = useCallback(
    (notifyRecipient: boolean = false) => {
      if (!selectedExistingRequest) {
        return addNotification({
          title: 'Failed to update document request.',
          severity: 'error',
        });
      }

      if (!application) {
        return addNotification({
          title: 'Failed to update document request. Application not found.',
          severity: 'error',
        });
      }

      handleSubmit(
        (data) => {
          updateDocumentCollectionRequests(
            {
              application,
              documentCollectionRequest: `${selectedExistingRequest.id}`,
              data: {
                ...data,
                notifyRecipient,
              },
            },
            {
              onSuccess: () => {
                addNotification({
                  severity: 'success',
                  title: notifyRecipient ? 'Client document request re-sent.' : 'Client document request saved.',
                });
                handleClose();
              },
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [handleSubmit, application, handleClose, selectedExistingRequest, addNotification, updateDocumentCollectionRequests]
  );

  const handleResetConfiguration = useCallback(() => {
    subjectsValue.forEach((_, index) => {
      setValue(`subjects.${index}.requestedDocuments`, []);
    });
  }, [setValue, subjectsValue]);

  useEffect(() => {
    if (!tabValue) {
      setCurrentTab(recipientData?.at(0)?.id ?? '');
    }
  }, [tabValue, setCurrentTab, recipientData]);

  return (
    <BaseDrawer
      title={'Client Document Request'}
      open={isOpen}
      onClose={handleClose}
      primaryAction={{
        text: selectedExistingRequest ? 'Re-Send Request' : 'Send Request',
        onClick: () => (selectedExistingRequest ? handleUpdateRequest(true) : handleSendRequest()),
        buttonProps: {
          disabled: !isValid || !recipientValue || !isConfigurationFilled || isOperationLoading,
          loading: isOperationLoading,
          'data-dd-action-name': selectedExistingRequest
            ? 'Re-Send Document Collection Request'
            : 'Send Document Collection Request',
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
      }}
      {...(!!selectedExistingRequest && {
        tertiaryAction: {
          text: 'Save Configuration',
          onClick: () => handleUpdateRequest(false),
          buttonProps: {
            disabled: !selectedRecipient || isOperationLoading,
            loading: isOperationLoading || isLoadingUpdateDocumentCollectionRequests,
            'data-dd-action-name': 'Save Document Collection Configuration',
          },
        },
      })}
      size={{ xs: '100%', md: '80%', xl: BaseDrawerSizes.xl }}
      {...(selectedRecipient &&
        (createDocumentCollectionRequestsError || updateDocumentCollectionRequestsError) && {
          alertProps: {
            children:
              createDocumentCollectionRequestsError?.response?.data?.message ||
              updateDocumentCollectionRequestsError?.response?.data?.message,
            severity: 'error',
          },
        })}
    >
      <Stack spacing={2} paddingY={1}>
        <FormProvider {...methods}>
          <Stack spacing={2} direction="row">
            <Stack flex={1}>
              <Typography color="text.secondary">
                Select an existing applicant or enter a custom email address to send the invite to edit.
              </Typography>
            </Stack>
            <Stack flex={1}></Stack>
          </Stack>

          <Stack spacing={2} direction={'row'}>
            <Stack flex={1}>
              <DocumentCollectionRequestsRecipientField options={sendToOptions ?? []} />
            </Stack>
            <Stack flex={1} spacing={2}>
              {selectedRecipient?.existingRequest && (
                <DocumentCollectionRequestsExistingRequests
                  existingRequest={selectedRecipient.existingRequest}
                  onReset={handleResetConfiguration}
                />
              )}
              {isExternalValue && recipientValue && (
                <Stack spacing={1}>
                  <Alert severity="warning">
                    <AlertTitle>Email/mobile not found on application</AlertTitle>
                    <Typography>
                      The email/mobile address does not match any person on this application. Please ensure this email
                      address is correct.
                    </Typography>
                  </Alert>
                </Stack>
              )}
            </Stack>
          </Stack>

          <Divider />

          <Stack spacing={1}>
            <Typography variant="h5">Configuration</Typography>
          </Stack>

          {isSuccessEntitiesData && isSuccessIndividualsData && (
            <DocumentCollectionRequestConfiguration
              tabValue={tabValue}
              setCurrentTab={setCurrentTab}
              hasRequestedDocuments={hasRequestedDocuments}
              individualsData={individualsData}
              entitiesData={entitiesData}
            />
          )}
        </FormProvider>
      </Stack>
    </BaseDrawer>
  );
};
