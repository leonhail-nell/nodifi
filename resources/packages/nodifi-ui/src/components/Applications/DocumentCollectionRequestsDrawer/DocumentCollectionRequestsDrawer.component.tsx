import { zodResolver } from '@hookform/resolvers/zod';
import TabContext from '@mui/lab/TabContext';
import TabList from '@mui/lab/TabList';
import { Alert, AlertTitle, Divider, Stack, Typography, useTheme } from '@mui/material';
import { EnumsApplicationsRoleType, NodifiEnumKindsBusiness } from '@nodifi/types';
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
import { DocumentCollectionRequestsExistingRequests } from './DocumentCollectionRequestsExistingRequests.component';
import { DocumentCollectionRequestsRecipientField } from './DocumentCollectionRequestsRecipientField.component';
import { DocumentCollectionRequestsTabPanels } from './DocumentCollectionRequestsTabPanels.component';
import { DocumentCollectionRequestsTabs } from './DocumentCollectionRequestsTabs.component';

export const DocumentCollectionRequestsDrawer = () => {
  const { application } = useParams();
  const theme = useTheme();
  const [, close, isOpen] = useModal(Modal.DocumentCollectionRequestsDrawer);
  const { data: recipientData } = useGetDocumentCollectionRequests(application, !!application && isOpen);
  const { data: entitiesData, isSuccess: isSuccessEntitiesData } = useBusinesses(application, {
    useErrorBoundary: true,
    enabled: !!application && isOpen,
  });
  const { data: individualsData, isSuccess: isSuccessIndividualsData } = usePeople(application, {
    useErrorBoundary: true,
    enabled: !!application && isOpen,
  });
  const {
    mutate: createDocumentCollectionRequests,
    isLoading: isLoadingCreateDocumentCollectionRequests,
    error: createDocumentCollectionRequestsError,
    reset: resetCreateDocumentCollectionRequests,
  } = useCreateDocumentCollectionRequests();
  const {
    mutate: updateDocumentCollectionRequests,
    isLoading: isLoadingUpdateDocumentCollectionRequests,
    error: updateDocumentCollectionRequestsError,
    reset: resetUpdateDocumentCollectionRequests,
  } = useUpdateDocumentCollectionRequests();
  const [tabValue, setCurrentTab] = useState('');
  const [selectedExistingRequest, setSelectedExistingRequest] =
    useState<App.DocumentCollection.Data.Responses.ExistingRequestData | null>(null);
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

  const [recipientValue, isExternalValue, subjectsValue, sendToPhoneValue] = useWatch({
    control,
    name: ['recipient', 'isExternal', 'subjects', 'sendToPhone'],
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

  const subjects = useMemo(
    () => (isSuccessEntitiesData && isSuccessIndividualsData ? [...individualsData, ...entitiesData] : []),
    [individualsData, entitiesData, isSuccessEntitiesData, isSuccessIndividualsData]
  );

  const isConfigurationFilled = useMemo(
    () => subjectsValue.some((subject) => subject.requestedDocuments.length > 0),
    [subjectsValue]
  );

  const isOperationLoading = useMemo(
    () => isLoadingUpdateDocumentCollectionRequests || isLoadingCreateDocumentCollectionRequests,
    [isLoadingUpdateDocumentCollectionRequests, isLoadingCreateDocumentCollectionRequests]
  );

  const existingRequests = useMemo(
    () => selectedRecipient?.existingRequests.filter((request) => request.viaPhone === sendToPhoneValue) ?? [],
    [selectedRecipient, sendToPhoneValue]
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
      if (!application || !selectedExistingRequest) {
        return addNotification({
          title: 'Failed to update document request.',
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
        text: !!selectedExistingRequest ? 'Re-Send Request' : 'Send Request',
        onClick: () => (!!selectedExistingRequest ? handleUpdateRequest(true) : handleSendRequest()),
        buttonProps: {
          disabled: !isValid || !recipientValue || !isConfigurationFilled || isOperationLoading,
          loading: isOperationLoading,
          'data-dd-action-name': !!selectedExistingRequest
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
              <DocumentCollectionRequestsRecipientField
                onChange={() => {
                  setSelectedExistingRequest(null);
                }}
                options={sendToOptions ?? []}
              />
            </Stack>
            <Stack flex={1} spacing={2}>
              {!!existingRequests.length && (
                <DocumentCollectionRequestsExistingRequests
                  value={selectedExistingRequest?.id ?? ''}
                  options={existingRequests}
                  onReset={handleResetConfiguration}
                  onChangeRequest={setSelectedExistingRequest}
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
            <Stack spacing={1}>
              <TabContext value={tabValue}>
                <Stack spacing={1} direction={'row'}>
                  <TabList
                    onChange={(_, value) => setCurrentTab(value)}
                    sx={{
                      borderRight: 1,
                      borderColor: 'divider',
                      width: 220,
                      flexShrink: 0,
                      '& .MuiTab-root.Mui-selected': { color: theme.palette.primary.main },
                    }}
                    orientation="vertical"
                    slotProps={{
                      indicator: {
                        sx: {
                          bgcolor: theme.palette.primary.main,
                        },
                      },
                    }}
                  >
                    <DocumentCollectionRequestsTabs isHeading label="Individuals" />
                    {individualsData.map((person) => (
                      <DocumentCollectionRequestsTabs
                        key={person.id}
                        label={person.name}
                        value={person.id}
                        isChecked={hasRequestedDocuments(person.id)}
                      />
                    ))}
                    {entitiesData.length > 0 && <DocumentCollectionRequestsTabs isHeading label="Entities" />}
                    {entitiesData.map((entity) => (
                      <DocumentCollectionRequestsTabs
                        key={entity.id}
                        label={entity.name}
                        value={entity.id}
                        isChecked={hasRequestedDocuments(entity.id)}
                      />
                    ))}
                  </TabList>
                  {subjects.map((subject, index) => (
                    <DocumentCollectionRequestsTabPanels
                      title={subject.name}
                      index={index}
                      isBusiness={!!entitiesData.find((entity) => entity.id === subject.id)}
                      value={subject.id}
                      key={subject.id}
                      showIdentificationDocuments={
                        'entityType' in subject ? subject.entityType?.id === NodifiEnumKindsBusiness.Trust : true
                      }
                    />
                  ))}
                </Stack>
              </TabContext>
            </Stack>
          )}
        </FormProvider>
      </Stack>
    </BaseDrawer>
  );
};
