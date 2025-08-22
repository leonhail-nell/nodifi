import { paths } from '@/routes/paths';
import Delete from '@mui/icons-material/Delete';
import Link from '@mui/icons-material/Link';
import MailOutline from '@mui/icons-material/MailOutline';
import Send from '@mui/icons-material/Send';
import {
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
import {
  CheckButton,
  CheckButtonField,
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
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const ClientPortalConfiguration = () => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { mutate, isPending } = useSendClientPortalInvite();
  const { mutate: revokeAccess } = useRevokeApplicationAccess();
  const [recipient, setRecipient] = useState<App.ClientPortal.Data.Responses.ClientPortalPeopleData | null>(null);
  const { data: peopleData } = useClientPortalPeople(application);
  const { addNotification } = useNotifications();
  const { data: configurationData } = useClientPortalConfiguration(application, recipient?.id);

  const { control, handleSubmit } = useForm<{
    factFindEnabled: string[];
  }>({
    defaultValues: {
      factFindEnabled: [],
    },
    values: {
      factFindEnabled: configurationData?.factFindEnabled ? ['enabled'] : [],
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
          personId: recipient.id,
          factFindEnabled: data.factFindEnabled.includes('enabled'),
        },
        {
          onSuccess: () =>
            addNotification({
              severity: 'success',
              title: 'Client portal invite sent successfully.',
            }),
        }
      );
    })();
  }, [addNotification, application, handleSubmit, mutate, recipient]);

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

  if (!application || !recipient) {
    console.error('Application and recipient are required.');

    return;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to={'..'} label={'Application Summary'} />

        <PageTitle title={'Configure Client Portal Access'} />
      </PageHeader>

      <PageContent spacing={2}>
        <FieldWrapper
          fieldId={'recipient'}
          label={'Send To'}
          renderField={(error, id) => (
            <Autocomplete
              id={id}
              groupBy={(option) => option.name}
              getOptionLabel={(option) => `${option.name} - ${option.email}`}
              onChange={(_, data) => {
                setRecipient(data || null);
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
          <Stack spacing={2}>
            <Typography variant={'h3'}>Bank Statements</Typography>

            <Typography color={'textSecondary'}>
              Setup multiple bank statement collection requests for an application
            </Typography>

            <Typography color={'textSecondary'}>
              Each request can contain up to 2 individuals or a single business entity.
            </Typography>
          </Stack>

          <LayoutGridItem breakPoints={{ xs: 9 }}>
            <></>
          </LayoutGridItem>
        </LayoutGrid>
      </PageContent>

      <PageActions
        {...(recipient?.clientPortalAccessSent && {
          primaryAction: {
            text: 'Save Changes',
            onClick: () => console.log('Save Changes clicked'),
            buttonProps: {
              variant: 'light',
            },
          },
        })}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(paths.applications.application.loanDetails.href(application)),
          buttonProps: {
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
          text: 'Send Invite',
          onClick: handleSendInvite,
          buttonProps: {
            disabled: !recipient,
            startIcon: <Send />,
            loading: isPending,
          },
        }}
      />
    </PageContainer>
  );
};

export default ClientPortalConfiguration;
