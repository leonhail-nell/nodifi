import { zodResolver } from '@hookform/resolvers/zod';
import ContentCopyIcon from '@mui/icons-material/ContentCopy';
import Delete from '@mui/icons-material/Delete';
import Link from '@mui/icons-material/Link';
import MailOutline from '@mui/icons-material/MailOutline';
import Send from '@mui/icons-material/Send';
import {
  Alert,
  Autocomplete,
  Box,
  createFilterOptions,
  Divider,
  ListItem,
  ListItemIcon,
  ListItemText,
  ListSubheader,
  Stack,
  TextField,
  Tooltip,
  Typography,
} from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { EnumsApplicationsRoleType } from '@nodifi/types';
import {
  BankStatementPeriodValues,
  BankStatementRequestForm,
  CheckButton,
  CheckButtonField,
  clientPortalConfigurationSchema,
  ClientPortalConfigurationSchemaType,
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useBusinesses,
  useClientPortalConfiguration,
  useClientPortalPeople,
  useNotifications,
  usePeople,
  useRevokeApplicationAccess,
  useSendClientPortalInvite,
  useUpdateClientPortalConfiguration,
  useValidatedParams,
} from '@nodifi/ui';
import { DocumentCollectionRequestConfiguration } from '@nodifi/ui/src/components/Applications/DocumentCollectionRequestsDrawer/DocumentCollectionRequestConfiguration.component';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router';

const ClientPortalConfiguration = () => {
  const { application } = useValidatedParams('application');
  const [tabValue, setCurrentTab] = useState('');
  const navigate = useNavigate();
  const { mutate, isPending, isError: isInviteError, error: inviteError } = useSendClientPortalInvite();
  const {
    mutate: updateConfiguration,
    isError: isUpdateError,
    error: updateError,
  } = useUpdateClientPortalConfiguration();
  const { mutate: revokeAccess } = useRevokeApplicationAccess();
  const [recipient, setRecipient] = useState<App.ClientPortal.Data.Responses.ClientPortalPeopleData | null>(null);
  const { data: peopleData } = useClientPortalPeople(application);
  const { addNotification } = useNotifications();
  const [copiedValue, setCopiedValue] = useState<string>();
  const { data: configurationData } = useClientPortalConfiguration(application, recipient?.id);

  const { data: entitiesData, isSuccess: isSuccessEntitiesData } = useBusinesses(application, {
    throwOnError: true,
  });
  const { data: individualsData, isSuccess: isSuccessIndividualsData } = usePeople(application, {
    throwOnError: true,
  });

  const methods = useForm<ClientPortalConfigurationSchemaType>({
    resolver: zodResolver(clientPortalConfigurationSchema),
    mode: 'onBlur',
    defaultValues: {
      factFindEnabled: [],
      documentCollectionEnabled: [],
      subjects: [],
      bankStatementRequests: [],
    },
    ...(isSuccessEntitiesData &&
      isSuccessIndividualsData && {
        values: {
          factFindEnabled: configurationData?.factFindEnabled ? ['enabled'] : [],
          documentCollectionEnabled: configurationData?.documentCollectionEnabled ? ['enabled'] : [],
          subjects: [
            ...individualsData.map((subject) => ({
              id: subject.id,
              name: subject.name,
              type: EnumsApplicationsRoleType.Person,
              requestedDocuments:
                configurationData?.existingDocumentCollectionRequest?.subjects.find((s) => s.id === subject.id)
                  ?.requestedDocuments || [],
            })),
            ...(entitiesData.length ? entitiesData : []).map((subject) => ({
              id: subject.id,
              name: subject.name,
              type: EnumsApplicationsRoleType.Business,
              requestedDocuments:
                configurationData?.existingDocumentCollectionRequest?.subjects.find((s) => s.id === subject.id)
                  ?.requestedDocuments || [],
            })),
          ],
          bankStatementRequests: (configurationData?.existingRequests ?? []).map((request) => ({
            ...request,
            statementPeriod: BankStatementPeriodValues[request.statementPeriod],
          })),
        },
      }),
  });

  const {
    control,
    handleSubmit,
    reset,
    formState: { isDirty, errors },
  } = methods;

  const filterOptions = useMemo(
    () =>
      createFilterOptions({
        matchFrom: 'any',
        stringify: (option: App.ClientPortal.Data.Responses.ClientPortalPeopleData) =>
          `${option.name} ${option.email || ''}`,
      }),
    []
  );

  const revokeDisabled = useMemo(
    () => !recipient || !recipient?.clientPortalAccessSent || !recipient?.factFindEnabled,
    [recipient]
  );

  const showAccountSetupUrl = useMemo(
    () =>
      recipient && recipient.clientPortalAccessSent && !recipient.hasSetupAccount && recipient.accountSetupUrl !== '',
    [recipient]
  );

  const handleSendInvite = useCallback(() => {
    if (!recipient) {
      return console.error('Recipient is required to send an invite.', application, recipient);
    }

    handleSubmit(
      (data) => {
        mutate(
          {
            application,
            person: recipient.id,
            factFindEnabled: data.factFindEnabled.includes('enabled'),
            documentCollectionEnabled: data.documentCollectionEnabled.includes('enabled'),
            individuals: data.subjects.filter(
              (subject) => subject.type === EnumsApplicationsRoleType.Person && subject.requestedDocuments.length > 0
            ),
            entities: data.subjects.filter(
              (subject) => subject.type === EnumsApplicationsRoleType.Business && subject.requestedDocuments.length > 0
            ),
            bankStatementRequests: data.bankStatementRequests,
          },
          {
            onSuccess: () => {
              addNotification({
                severity: 'success',
                title: 'Client portal invite sent successfully.',
              });
              navigate(paths.applications.application.loanDetails.href(application));
            },
          }
        );
      },
      (errors) => console.error(errors)
    )();
  }, [addNotification, application, handleSubmit, mutate, navigate, recipient]);

  const handleUpdateConfiguration = useCallback(() => {
    if (!recipient) {
      return console.error('Recipient is required to update configuration.', application, recipient);
    }

    handleSubmit((data) => {
      updateConfiguration(
        {
          application,
          person: recipient.id,
          factFindEnabled: data.factFindEnabled.includes('enabled'),
          documentCollectionEnabled: data.documentCollectionEnabled.includes('enabled'),
          individuals: data.subjects.filter(
            (subject) => subject.type === EnumsApplicationsRoleType.Person && subject.requestedDocuments.length > 0
          ),
          entities: data.subjects.filter(
            (subject) => subject.type === EnumsApplicationsRoleType.Business && subject.requestedDocuments.length > 0
          ),
          bankStatementRequests: data.bankStatementRequests,
        },
        {
          onSuccess: () => {
            addNotification({
              severity: 'success',
              title: 'Client portal configuration updated successfully.',
            });
            navigate(paths.applications.application.loanDetails.href(application));
          },
        }
      );
    })();
  }, [addNotification, application, handleSubmit, navigate, recipient, updateConfiguration]);

  const handleCopyAccountSetupUrl = useCallback((url: string) => {
    navigator.clipboard.writeText(url);
    setCopiedValue(url);
    setTimeout(() => setCopiedValue(undefined), 1500);
  }, []);

  const handleRevokeAccess = useCallback(() => {
    if (!recipient?.id) {
      return console.error('Recipient ID is required to revoke access.', application, recipient);
    }

    revokeAccess(
      {
        application,
        personId: recipient.id,
      },
      {
        onSuccess: () => {
          addNotification({
            severity: 'success',
            title: 'User portal access revoked successfully.',
          });
          navigate(paths.applications.application.loanDetails.href(application));
        },
        onError: () =>
          addNotification({
            severity: 'error',
            title: 'Failed to revoke user portal access.',
          }),
      }
    );
  }, [addNotification, application, navigate, recipient, revokeAccess]);

  const [enableDocumentCollection, subjectsValue] = useWatch({
    control,
    name: ['documentCollectionEnabled', 'subjects'],
  });

  const hasRequestedDocuments = useCallback(
    (id: string) => (subjectsValue.find((subject) => subject.id === id)?.requestedDocuments.length ?? 0) > 0,
    [subjectsValue]
  );

  useEffect(() => {
    if (!tabValue) {
      setCurrentTab(subjectsValue?.at(0)?.id ?? '');
    }
  }, [tabValue, subjectsValue]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack
              to={paths.applications.application.loanDetails.href(application)}
              label={'Application Summary'}
            />
          }
          title={'Configure Client Portal Access'}
        />
      </PageHeader>

      <PageContent spacing={4}>
        <Typography variant={'body2'}>
          To manage portal access, please select an individual on the application.
        </Typography>

        <FieldWrapper
          fieldId={'recipient'}
          renderField={(error, id) => (
            <Autocomplete
              id={id}
              groupBy={(option) => option.name}
              getOptionLabel={(option) => `${option.name} - ${option.email}`}
              onChange={(_, data) => {
                setRecipient(data || null);
                reset();
              }}
              value={recipient ?? null}
              options={peopleData ?? []}
              filterOptions={filterOptions}
              getOptionDisabled={(option) => !option.email}
              renderInput={(params) => <TextField {...params} error={error} />}
              renderOption={({ key, ...optionProps }, { email, clientPortalAccessSent, factFindEnabled }) => (
                <ListItem key={key} {...optionProps}>
                  <ListItemIcon sx={{ minWidth: 'unset', mr: 1 }}>
                    <MailOutline />
                  </ListItemIcon>
                  <ListItemText primary={email ? email : 'No email address entered.'} />
                  {clientPortalAccessSent && factFindEnabled && <Link color="primary" />}
                </ListItem>
              )}
              renderGroup={(params) => (
                <Box component={'li'} key={params.key}>
                  <ListSubheader>{params.group}</ListSubheader>
                  <ListItem sx={{ paddingLeft: 0 }}>{params.children}</ListItem>
                </Box>
              )}
            />
          )}
        />

        {recipient && showAccountSetupUrl && (
          <Box p={2} bgcolor={(theme) => theme.palette.grey[50]} borderRadius={1}>
            {recipient.isTokenExpired ? (
              <Alert severity="warning">
                The account setup link has expired. Please send a new invite to generate a fresh link.
              </Alert>
            ) : (
              <Stack spacing={1}>
                <Typography variant="body2" color="text.secondary">
                  Account Setup Link
                </Typography>
                <Tooltip placement="top" open={copiedValue === recipient.accountSetupUrl} title="Copied to clipboard">
                  <Stack
                    direction="row"
                    spacing={1}
                    alignItems="center"
                    onClick={() => handleCopyAccountSetupUrl(recipient.accountSetupUrl!)}
                    sx={{ cursor: 'pointer' }}
                  >
                    <ContentCopyIcon color="info" fontSize="small" />
                    <Typography color="info.main" variant="body2" sx={{ wordBreak: 'break-all' }}>
                      {recipient.accountSetupUrl}
                    </Typography>
                  </Stack>
                </Tooltip>
              </Stack>
            )}
          </Box>
        )}

        <Divider />

        {recipient && (
          <Stack spacing={4}>
            <LayoutGrid breakPoints={{ xs: 3 }} columnSpacing={2} sx={{ width: '100%' }}>
              <Stack spacing={2}>
                <Typography variant={'h3'}>Fact Find</Typography>

                <Typography color={'textSecondary'}>User can access the fact find portion of the portal.</Typography>
              </Stack>

              <LayoutGridItem breakPoints={{ xs: 9 }}>
                <CheckButtonField control={control} name={'factFindEnabled'}>
                  <CheckButton fullWidth title={'Enabled'} value={'enabled'} disabled={!recipient} />
                </CheckButtonField>
              </LayoutGridItem>
            </LayoutGrid>

            <Divider />

            <LayoutGrid breakPoints={{ xs: 3 }} columnSpacing={2} sx={{ width: '100%' }}>
              <Typography variant={'h3'}>Document Collection</Typography>

              <LayoutGridItem breakPoints={{ xs: 9 }}>
                <Stack spacing={2}>
                  <FieldWrapper
                    fieldId="documentCollectionEnabled"
                    error={!!errors.documentCollectionEnabled?.[0]}
                    errorMessage={errors.documentCollectionEnabled?.[0]?.message}
                    renderField={() => (
                      <CheckButtonField control={control} name={'documentCollectionEnabled'}>
                        <CheckButton fullWidth title={'Enabled'} value={'enabled'} disabled={!recipient} />
                      </CheckButtonField>
                    )}
                  />

                  <FormProvider {...methods}>
                    {enableDocumentCollection.includes('enabled') && (
                      <DocumentCollectionRequestConfiguration
                        tabValue={tabValue}
                        setCurrentTab={setCurrentTab}
                        hasRequestedDocuments={hasRequestedDocuments}
                        individualsData={individualsData || []}
                        entitiesData={entitiesData || []}
                      />
                    )}
                  </FormProvider>
                </Stack>
              </LayoutGridItem>
            </LayoutGrid>

            <Divider />

            <BankStatementRequestForm
              control={control}
              entities={configurationData?.entities ?? []}
              recipient={recipient}
            />
          </Stack>
        )}
      </PageContent>

      <Stack spacing={2}>
        {(isUpdateError || isInviteError) && (
          <Alert severity={'error'}>
            <Typography variant={'body2'} fontWeight={400}>
              {updateError?.message || inviteError?.message}
            </Typography>
          </Alert>
        )}

        <PageActions
          primaryAction={{
            text: 'Save Changes',
            onClick: handleUpdateConfiguration,
            buttonProps: {
              variant: 'light',
              disabled: !isDirty || !recipient?.clientPortalAccessSent || !recipient?.factFindEnabled,
            },
          }}
          secondaryAction={{
            text: 'Cancel',
            onClick: () => navigate(paths.applications.application.loanDetails.href(application)),
            buttonProps: {
              disabled: !recipient,
              variant: 'light',
              color: 'secondary',
            },
          }}
          tertiaryAction={{
            text: 'Revoke Access',
            onClick: handleRevokeAccess,
            buttonProps: {
              disabled: revokeDisabled,
              variant: 'text',
              color: 'error',
              startIcon: <Delete />,
            },
          }}
          quaternaryAction={{
            text: recipient?.clientPortalAccessSent && recipient?.factFindEnabled ? 'Resend Invite' : 'Send Invite',
            onClick: handleSendInvite,
            buttonProps: {
              disabled: !recipient || !isDirty,
              startIcon: <Send />,
              loading: isPending,
            },
          }}
        />
      </Stack>
    </PageContainer>
  );
};

export default ClientPortalConfiguration;
