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
  Typography,
} from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  BankStatementRequestForm,
  CheckButton,
  CheckButtonField,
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
  useClientPortalConfiguration,
  useClientPortalPeople,
  useNotifications,
  useRevokeApplicationAccess,
  useSendClientPortalInvite,
  useUpdateClientPortalConfiguration,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const ClientPortalConfiguration = () => {
  const { application } = useParams();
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
  const { data: configurationData } = useClientPortalConfiguration(application, recipient?.id);

  const {
    control,
    handleSubmit,
    reset,
    formState: { isDirty },
  } = useForm<ClientPortalConfigurationSchemaType>({
    mode: 'onBlur',
    defaultValues: {
      factFindEnabled: [],
      bankStatementRequests: [],
    },
    values: {
      factFindEnabled: configurationData?.factFindEnabled ? ['enabled'] : [],
      bankStatementRequests: configurationData?.existingRequests ?? [],
    },
  });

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

  const handleSendInvite = useCallback(() => {
    if (!application || !recipient) {
      return console.error('Application ID and recipient are required to send an invite.', application, recipient);
    }

    handleSubmit((data) => {
      mutate(
        {
          application,
          person: recipient.id,
          factFindEnabled: data.factFindEnabled.includes('enabled'),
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
    })();
  }, [addNotification, application, handleSubmit, mutate, navigate, recipient]);

  const handleUpdateConfiguration = useCallback(() => {
    if (!application || !recipient) {
      return console.error(
        'Application ID and recipient are required to update configuration.',
        application,
        recipient
      );
    }

    handleSubmit((data) => {
      updateConfiguration(
        {
          application,
          person: recipient.id,
          factFindEnabled: data.factFindEnabled.includes('enabled'),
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

  const handleRevokeAccess = useCallback(() => {
    if (!application || !recipient?.id) {
      return console.error('Application and recipient ID are required to revoke access.', application, recipient);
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

  if (!application) {
    console.error('Application is required.');

    return;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          to={paths.applications.application.loanDetails.href(application)}
          label={'Application Summary'}
        />

        <PageTitle title={'Configure Client Portal Access'} />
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
              disabled: !isDirty || !recipient?.clientPortalAccessSent,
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
            text: recipient?.clientPortalAccessSent ? 'Resend Invite' : 'Send Invite',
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
