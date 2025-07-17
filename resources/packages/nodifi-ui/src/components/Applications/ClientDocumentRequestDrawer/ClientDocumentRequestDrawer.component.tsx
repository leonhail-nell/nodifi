import { zodResolver } from '@hookform/resolvers/zod';
import TabContext from '@mui/lab/TabContext';
import TabList from '@mui/lab/TabList';
import { Alert, AlertTitle, Divider, Stack, Typography } from '@mui/material';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { BaseDrawerSizes, Modal } from '../../../constants';
import { useBusinesses, useGetClientDocumentRequests, useModal, usePeople } from '../../../hooks';
import { clientDocumentRequestFormSchema, ClientDocumentRequestFormSchemaType } from '../../../schemas';
import { ClientDocumentRequestSendToOptionsType } from '../../../types';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { ClientDocumentRequestExistingRequests } from './ClientDocumentRequestExistingRequests.component';
import { ClientDocumentRequestRecipientField } from './ClientDocumentRequestRecipientField.component';
import { ClientDocumentRequestTabPanels } from './ClientDocumentRequestTabPanels.component';
import { ClientDocumentRequestTabs } from './ClientDocumentRequestTabs.component';

export const ClientDocumentRequestDrawer = () => {
  const { application } = useParams();
  const [, close, isOpen] = useModal(Modal.ClientDocumentRequestDrawer);
  const { data: recipientData } = useGetClientDocumentRequests(application, !!application && isOpen);
  const { data: entitiesData, isSuccess: isSuccessEntitiesData } = useBusinesses(application, {
    useErrorBoundary: true,
    enabled: !!application && isOpen,
  });
  const { data: individualsData, isSuccess: isSuccessIndividualsData } = usePeople(application, {
    useErrorBoundary: true,
    enabled: !!application && isOpen,
  });

  const [tabValue, setCurrentTab] = useState('');
  const [selectedExistingRequest, setSelectedExistingRequest] =
    useState<App.DocumentCollection.Data.Responses.ExistingRequestData | null>(null);

  const methods = useForm<ClientDocumentRequestFormSchemaType>({
    defaultValues: {
      recipient: '',
      subjects: [],
    },
    resolver: zodResolver(clientDocumentRequestFormSchema),
    mode: 'onBlur',
    ...(isSuccessEntitiesData &&
      isSuccessIndividualsData && {
        values: {
          recipient: '',
          isExternal: false,
          sendToPhone: false,
          subjects: [...individualsData, ...(entitiesData.length ? entitiesData : [])].map((subject) => ({
            id: subject.id,
            name: subject.name,
            requestedDocuments: [],
          })),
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
    name: ['recipient', 'isExternal', 'subjects', 'sendToPhone'],
  });

  const sendToOptions = useMemo(
    () =>
      recipientData?.reduce<ClientDocumentRequestSendToOptionsType[]>((acc, person) => {
        if (person.id === person.name) {
          acc.push({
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

  const hasRequestedDocuments = useCallback(
    (id: string) => (subjectsValue.find((subject) => subject.id === id)?.requestedDocuments.length ?? 0) > 0,
    [subjectsValue]
  );

  const handleClose = useCallback(() => {
    close();
    reset();
  }, [reset, close]);

  const filterSubmitData = useCallback(
    (data: ClientDocumentRequestFormSchemaType) => ({
      recipient: data.recipient,
      isExternal: data.isExternal,
      sendToPhone: data.sendToPhone,
      subjects: data.subjects.filter((subject) => subject.requestedDocuments.length > 0),
    }),
    []
  );

  const handleSendRequest = useCallback(() => {
    handleSubmit(
      (data) => {
        console.log('Form data: ', filterSubmitData(data));
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, filterSubmitData]);

  const handleResendRequest = useCallback(() => {
    handleSubmit(
      (data) => {
        console.log('handleResendRequest: ', filterSubmitData(data));
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, filterSubmitData]);

  const handleSaveConfiguration = useCallback(() => {
    handleSubmit(
      (data) => {
        console.log('handleSaveConfiguration: ', filterSubmitData(data));
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, filterSubmitData]);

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
        onClick: !!selectedExistingRequest ? handleResendRequest : handleSendRequest,
        buttonProps: {
          disabled: !isValid || !recipientValue || !isConfigurationFilled,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
      }}
      {...(!!selectedExistingRequest && {
        tertiaryAction: {
          text: 'Save Configuration',
          onClick: handleSaveConfiguration,
          buttonProps: {
            disabled: !selectedRecipient,
          },
        },
      })}
      size={{ xs: '100%', md: '80%', xl: BaseDrawerSizes.xl }}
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
              <ClientDocumentRequestRecipientField
                onChange={() => {
                  handleResetConfiguration();
                  setSelectedExistingRequest(null);
                }}
                options={sendToOptions ?? []}
              />
            </Stack>
            <Stack flex={1} spacing={2}>
              {selectedRecipient && selectedRecipient.existingRequests.length > 0 && (
                <ClientDocumentRequestExistingRequests
                  value={selectedExistingRequest?.id ?? ''}
                  options={selectedRecipient.existingRequests}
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
                    sx={{ borderRight: 1, borderColor: 'divider', width: 220, flexShrink: 0 }}
                    orientation="vertical"
                  >
                    <ClientDocumentRequestTabs isHeading label="Individuals" />
                    {individualsData.map((person) => (
                      <ClientDocumentRequestTabs
                        key={person.id}
                        label={person.name}
                        value={person.id}
                        isChecked={hasRequestedDocuments(person.id)}
                      />
                    ))}
                    {entitiesData.length > 0 && <ClientDocumentRequestTabs isHeading label="Entities" />}
                    {entitiesData.map((entity) => (
                      <ClientDocumentRequestTabs
                        key={entity.id}
                        label={entity.name}
                        value={entity.id}
                        isChecked={hasRequestedDocuments(entity.id)}
                      />
                    ))}
                  </TabList>
                  {subjects.map((subject, index) => (
                    <ClientDocumentRequestTabPanels
                      title={subject.name}
                      index={index}
                      isBusiness={!!entitiesData.find((entity) => entity.id === subject.id)}
                      value={subject.id}
                      key={subject.id}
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
